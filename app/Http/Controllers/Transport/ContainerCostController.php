<?php

namespace App\Http\Controllers\Transport;

use App\Http\Controllers\PaperController;
use App\Models\Account;
use App\Models\AccountCategory;
use App\Models\Agent;
use App\Models\Container;
use App\Models\ContainerExpense;
use App\Models\Currency;
use App\Services\Accounts;
use App\Services\Rates;
use App\Services\Transport\Costs;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Expenses of containers: customs, transport, agent allowance ... paid by the company or by an agent. */
class ContainerCostController extends PaperController
{
    protected string $route = 'container-costs';

    protected string $permission = 'container_costs';

    protected string $title = 'Container Expenses';

    protected string $singular = 'Container expense';

    protected string $icon = 'receipt';

    protected ?string $hint = 'An expense an agent paid is owed to the agent until he is paid.';

    protected function rows(Request $request): LengthAwarePaginator
    {
        return ContainerExpense::with(['container', 'category', 'currency', 'agent', 'paidAccount', 'creator'])
            ->where('branch_id', viewed_branch()?->id)
            ->when($request->query('container'), fn ($q, $id) => $q->where('container_id', $id))
            ->orderByDesc('date')->orderByDesc('id')->paginate(per_page(25))->withQueryString();
    }

    protected function columns(): array
    {
        return [
            'No.' => fn (ContainerExpense $e) => $e->number,
            'Date' => fn (ContainerExpense $e) => fmt_date($e->date),
            'Container' => fn (ContainerExpense $e) => $e->container->label(),
            'Expense' => fn (ContainerExpense $e) => $e->category->label(),
            'Paid by' => fn (ContainerExpense $e) => $e->payerLabel(),
            'Amount' => fn (ContainerExpense $e) => money_tone($e->amount, $e->currency->code, 'out'),
            'Value in USD' => fn (ContainerExpense $e) => money_tone($e->base_amount, 'USD', 'out'),
            'Details' => fn (ContainerExpense $e) => $e->description,
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'container_id', 'label' => 'Container', 'rules' => ['required', Rule::exists('containers', 'id')->where('branch_id', current_branch()->id)]],
            ['name' => 'account_category_id', 'label' => 'Expense', 'rules' => ['required', Rule::exists('account_categories', 'id')->where('is_container_cost', true)]],
            ['name' => 'date', 'label' => 'Date', 'rules' => ['required', 'date']],
            ['name' => 'paid_by', 'label' => 'Paid by', 'rules' => ['required', Rule::in(array_keys(ContainerExpense::PAYERS))]],
            ['name' => 'paid_account_id', 'label' => 'Paid from', 'rules' => ['nullable', 'required_if:paid_by,account', Rule::exists('accounts', 'id')->where('branch_id', current_branch()->id)]],
            ['name' => 'agent_id', 'label' => 'Agent', 'rules' => ['nullable', 'required_if:paid_by,agent', Rule::exists('agents', 'id')]],
            ['name' => 'currency_id', 'label' => 'Currency', 'rules' => ['nullable', 'required_if:paid_by,agent', Rule::exists('currencies', 'id')]],
            ['name' => 'amount', 'label' => 'Amount', 'rules' => ['required', 'numeric', 'gt:0']],
            ['name' => 'exchange_rate', 'label' => 'Exchange rate', 'rules' => ['nullable', 'numeric', 'gt:0']],
            ['name' => 'account_rate', 'label' => 'Exchange rate', 'rules' => ['nullable', 'numeric', 'gt:0']],
            ['name' => 'description', 'label' => 'Details', 'rules' => ['nullable', 'string', 'max:500']],
        ];
    }

    public function create(): View
    {
        Gate::authorize($this->permission.'.manage');
        $branch = current_branch();

        return view('transport.costs.form', $this->shared() + [
            'containers' => Container::where('branch_id', $branch->id)->where('status', '!=', 'completed')->orderByDesc('id')->get(),
            'categories' => AccountCategory::containerCosts()->get(),
            'accounts' => Accounts::money($branch),
            'agents' => Agent::active()->orderBy('name')->get(),
            'currencies' => Currency::active()->orderBy('sort')->get(),
            'rates' => Rates::all($branch),
            'chosen' => request()->integer('container') ?: null,
            'back' => request()->integer('container') ? route('containers.show', ['id' => request()->integer('container')]) : route('container-costs.index'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $response = parent::store($request);

        return $request->input('back') && str_starts_with((string) $request->input('back'), url('/')) ? redirect()->to($request->input('back').'#costs')->with('success', session('success')) : $response;
    }

    protected function record(array $data, Request $request): string
    {
        $expense = Costs::record(
            Container::findOrFail($data['container_id']),
            AccountCategory::findOrFail($data['account_category_id']),
            $data['date'],
            $data['paid_by'],
            $data['paid_by'] === 'account' ? Account::with('currency')->findOrFail($data['paid_account_id']) : null,
            $data['paid_by'] === 'agent' ? Agent::findOrFail($data['agent_id']) : null,
            $data['paid_by'] === 'agent' ? Currency::findOrFail($data['currency_id']) : null,
            $data['amount'],
            $data['paid_by'] === 'account' ? ($data['account_rate'] ?? null) : ($data['exchange_rate'] ?? null),
            $data['description'] ?? null,
        );

        return __(':name saved.', ['name' => __($this->singular)]).' '.$expense->number;
    }

    protected function find(int $id): Model
    {
        return ContainerExpense::where('branch_id', viewed_branch()?->id)->findOrFail($id);
    }

    protected function cancel(Model $paper, ?string $reason): void
    {
        Costs::cancel($paper, $reason);
    }
}
