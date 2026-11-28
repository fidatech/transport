<?php

namespace App\Http\Controllers;

use App\Exceptions\UserError;
use App\Models\Branch;
use App\Models\BranchFunding;
use App\Models\Currency;
use App\Services\FundingService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * The money a dependent branch works with. People of the main branch record a loan to a
 * branch; the branch itself records its representative's own money.
 */
class BranchFundingController extends PaperController
{
    protected string $route = 'funding';

    protected string $permission = 'capital';

    protected string $title = 'Branch Funding';

    protected string $singular = 'Funding entry';

    protected string $icon = 'code-branch';

    protected ?string $hint = 'A loan is in the books of both branches. The representative\'s own money is in the books of the branch only.';

    protected function rows(Request $request): LengthAwarePaginator
    {
        $own = current_branch();

        return BranchFunding::with(['branch', 'currency'])
            // the main branch sees every branch; a branch sees itself
            ->when(! $own?->isMain(), fn ($q) => $q->where('branch_id', $own?->id))
            ->orderByDesc('date')->orderByDesc('id')->paginate(per_page(25))->withQueryString();
    }

    protected function columns(): array
    {
        return [
            'Date' => fn (BranchFunding $f) => fmt_date($f->date),
            'Branch' => fn (BranchFunding $f) => $f->branch->name,
            'Kind' => fn (BranchFunding $f) => __(BranchFunding::KINDS[$f->kind] ?? $f->kind),
            'Direction' => fn (BranchFunding $f) => __(BranchFunding::DIRECTIONS[$f->direction] ?? $f->direction),
            'Amount' => fn (BranchFunding $f) => money($f->amount, $f->currency->code),
            'Notes' => fn (BranchFunding $f) => $f->notes,
        ];
    }

    protected function fields(): array
    {
        $own = current_branch();
        $branches = $own?->isMain()
            ? Branch::where('type', Branch::DEPENDENT)->where('is_active', true)->orderBy('id')->pluck('name', 'id')->all()
            : ($own?->type === Branch::DEPENDENT ? [$own->id => $own->name] : []);
        $kinds = $own?->isMain() ? ['loan' => BranchFunding::KINDS['loan']] : ['own' => BranchFunding::KINDS['own']];

        return [
            ['name' => 'branch_id', 'label' => 'Branch', 'type' => 'select', 'options' => $branches, 'rules' => ['required', Rule::in(array_keys($branches))]],
            ['name' => 'kind', 'label' => 'Kind', 'type' => 'select', 'default' => array_key_first($kinds),
                'options' => array_map(fn (string $text) => __($text), $kinds), 'rules' => ['required', Rule::in(array_keys($kinds))]],
            ['name' => 'direction', 'label' => 'Direction', 'type' => 'select', 'default' => 'increase',
                'options' => array_map(fn (string $text) => __($text), BranchFunding::DIRECTIONS), 'rules' => ['required', Rule::in(array_keys(BranchFunding::DIRECTIONS))]],
            ['name' => 'currency_id', 'label' => 'Currency', 'type' => 'select', 'default' => Currency::base()->id,
                'options' => Currency::active()->orderBy('sort')->pluck('code', 'id')->all(), 'rules' => ['required', Rule::exists('currencies', 'id')->where('is_active', true)]],
            ['name' => 'amount', 'label' => 'Amount', 'type' => 'decimal', 'rules' => ['required', 'numeric', 'gt:0']],
            ['name' => 'notes', 'label' => 'Notes', 'col' => 12, 'rules' => ['nullable', 'string', 'max:500']],
        ];
    }

    protected function record(array $data, Request $request): string
    {
        FundingService::record(Branch::findOrFail($data['branch_id']), $data['kind'], $data['direction'], Currency::findOrFail($data['currency_id']), $data['amount'], today_iso(), $data['notes'] ?? null);

        return __(':name saved.', ['name' => __($this->singular)]);
    }

    protected function find(int $id): Model
    {
        $own = current_branch();
        $funding = BranchFunding::findOrFail($id);

        // a loan is cancelled by the main branch that gave it; own money by the branch that recorded it
        $allowed = $funding->kind === 'loan' ? $own?->isMain() : (int) $funding->branch_id === (int) $own?->id;
        if (! $allowed) {
            throw new UserError(__('This entry was recorded by another branch. Only that branch can cancel it.'));
        }

        return $funding;
    }

    protected function cancel(Model $paper, ?string $reason): void
    {
        FundingService::cancel($paper, $reason);
    }
}
