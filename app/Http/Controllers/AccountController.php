<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\AccountCategory;
use App\Models\Branch;
use App\Models\Currency;
use App\Models\JournalLine;
use App\Services\Accounts;
use App\Services\Ledger;
use App\Support\Num;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** The accounts of one branch, each with its balance. */
class AccountController extends CrudController
{
    /** Groups a person may open an account in. The others are opened by the system. */
    private const OPEN_BY_HAND = ['cash', 'bank', 'sarafi', 'receivable', 'prepayment', 'other_asset', 'bills_payable', 'payable', 'tax_payable', 'other_liability'];

    protected string $model = Account::class;

    protected string $route = 'accounts';

    protected string $permission = 'accounts';

    protected string $title = 'Cash & Bank Accounts';

    protected string $singular = 'Account';

    protected string $icon = 'address-book';

    protected array $search = ['name', 'name_local', 'code'];

    protected array $with = ['category', 'currency', 'total'];

    protected string $orderBy = 'account_category_id';

    public function index(Request $request): View
    {
        Gate::authorize($this->permission.'.view');
        if ($branch = viewed_branch()) {
            Accounts::ensureCash($branch);
        }

        return parent::index($request);
    }

    protected function query(Request $request): Builder
    {
        return Account::query()
            ->where('branch_id', viewed_branch()?->id)
            // the page opens on the money of the company (cash, bank, sarafi); "All accounts" or a group shows the rest
            ->when(! $request->query('category'), fn ($q) => $q->whereIn('account_category_id', AccountCategory::whereIn('key', ['cash', 'bank', 'sarafi'])->pluck('id')))
            ->when(is_numeric($request->query('category')), fn ($q) => $q->where('account_category_id', $request->query('category')))
            ->when($request->query('currency'), fn ($q, $id) => $q->where('currency_id', $id));
    }

    protected function filters(Request $request): array
    {
        $filters = [
            ['name' => 'category', 'label' => __('Group'), 'value' => $request->query('category'),
                'options' => ['all' => __('All accounts')] + AccountCategory::orderBy('sort')->get()->mapWithKeys(fn (AccountCategory $c) => [$c->id => $c->label()])->all()],
            ['name' => 'currency', 'label' => __('Currency'), 'value' => $request->query('currency'),
                'options' => Currency::active()->orderBy('sort')->pluck('code', 'id')->all()],
        ];
        if (can_oversee()) {
            array_unshift($filters, ['name' => 'branch', 'label' => __('Your branch'), 'value' => $request->query('branch'),
                'options' => Branch::withBooks()->orderBy('id')->pluck('name', 'id')->all()]);
        }

        return $filters;
    }

    protected function fields(?Model $record): array
    {
        $fields = [
            ['name' => 'name', 'label' => 'Name', 'rules' => ['required', 'string', 'max:150']],
            ['name' => 'name_local', 'label' => 'Name in Dari or Pashto', 'rules' => ['nullable', 'string', 'max:150']],
        ];

        // the group and the currency are chosen once: amounts already recorded cannot change their meaning
        if (! $record) {
            $groups = AccountCategory::whereIn('key', self::OPEN_BY_HAND)->orderBy('sort')->get();
            $fields[] = ['name' => 'account_category_id', 'label' => 'Group', 'type' => 'select',
                'options' => $groups->mapWithKeys(fn (AccountCategory $c) => [$c->id => $c->label().' · '.__(AccountCategory::NATURES[$c->nature] ?? $c->nature)])->all(),
                'rules' => ['required', Rule::in($groups->pluck('id')->all())]];
            $fields[] = ['name' => 'currency_id', 'label' => 'Currency', 'type' => 'select', 'default' => Currency::base()->id,
                'options' => Currency::active()->orderBy('sort')->pluck('code', 'id')->all(),
                'rules' => ['required', Rule::exists('currencies', 'id')->where('is_active', true)]];
        }

        $fields[] = ['name' => 'code', 'label' => 'Code', 'rules' => ['nullable', 'string', 'max:30'], 'help' => 'For a bank account: the account number'];
        $fields[] = ['name' => 'notes', 'label' => 'Notes', 'type' => 'textarea', 'col' => 12, 'rules' => ['nullable', 'string', 'max:2000']];
        $fields[] = ['name' => 'is_active', 'label' => 'In use', 'type' => 'checkbox', 'default' => true];

        return $fields;
    }

    protected function columns(): array
    {
        return [
            'Name' => fn (Account $a) => $a->label().($a->code ? ' · '.$a->code : ''),
            'Group' => fn (Account $a) => $a->category->label(),
            'Currency' => fn (Account $a) => $a->currency->code,
            'Balance' => fn (Account $a) => money_tone($a->total?->balance ?? 0),
            'Value in USD' => fn (Account $a) => money_tone($a->total?->base_balance ?? 0),
            'In use' => fn (Account $a) => $a->is_active ? __('Yes') : __('No'),
        ];
    }

    protected function rowLinks(Model $record): array
    {
        return [['label' => __('Statement'), 'url' => route('accounts.statement', ['id' => $record->id] + array_filter(['branch' => request()->query('branch')]))]];
    }

    /** Accounts the system opened, and accounts of another branch, are not changed by hand. */
    protected function canEdit(Model $record): bool
    {
        return ! $record->isSystem() && (int) $record->branch_id === (int) current_branch()?->id;
    }

    protected function beforeSave(array $data, ?Model $record, Request $request): array
    {
        if (! $record) {
            $data['branch_id'] = current_branch()->id;
        }

        return $data;
    }

    protected function deleteProblem(Model $record): ?string
    {
        return JournalLine::where('account_id', $record->id)->exists() ? __('This account has entries. Switch it off instead.') : null;
    }

    /** Every line of one account between two dates, with the balance after each. */
    public function statement(Request $request): View
    {
        Gate::authorize('accounts.view');

        $account = Account::with(['category', 'currency', 'branch'])->where('branch_id', viewed_branch()?->id)->findOrFail($request->route('id'));
        $filters = $request->validate(['from' => ['nullable', 'date'], 'to' => ['nullable', 'date']]);
        $from = $filters['from'] ?? now()->startOfMonth()->toDateString();
        $to = $filters['to'] ?? today_iso();

        $opening = Ledger::balanceOn($account->id, $from, true);
        $lines = JournalLine::with('entry')
            ->where('account_id', $account->id)
            ->where('is_void', false)
            ->whereDate('date', '>=', $from)
            ->whereDate('date', '<=', $to)
            ->orderBy('date')->orderBy('id')
            ->limit(5000)
            ->get();

        $running = $opening;
        $rows = [];
        foreach ($lines as $line) {
            $running = Num::money(Num::add($running, Num::sub($line->debit, $line->credit)));
            $rows[] = ['line' => $line, 'balance' => $running];
        }

        return view('accounts.statement', ['account' => $account, 'from' => $from, 'to' => $to, 'opening' => $opening, 'rows' => $rows, 'closing' => $running]);
    }
}
