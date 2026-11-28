<?php

namespace App\Http\Controllers\Transport;

use App\Http\Controllers\PaperController;
use App\Models\Agent;
use App\Models\Currency;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\OpeningBalance;
use App\Models\Voucher;
use App\Services\Transport\Money;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** What customers, agents and employees owed or were owed in the old books. */
class OpeningBalanceController extends PaperController
{
    protected string $route = 'opening-balances';

    protected string $permission = 'vouchers';

    protected string $title = 'Opening Balances';

    protected string $singular = 'Opening balance';

    protected string $icon = 'scale-balanced';

    protected ?string $hint = 'Balances brought from the old books, once, when the company starts with the system.';

    protected function rows(Request $request): LengthAwarePaginator
    {
        return OpeningBalance::with(['currency', 'creator'])->where('branch_id', viewed_branch()?->id)->orderByDesc('id')->paginate(per_page(25))->withQueryString();
    }

    protected function columns(): array
    {
        return [
            'No.' => fn (OpeningBalance $o) => $o->number,
            'Date' => fn (OpeningBalance $o) => fmt_date($o->date),
            'Account of' => fn (OpeningBalance $o) => $o->partyLabel(),
            'Balance' => fn (OpeningBalance $o) => __(OpeningBalance::SIDES[$o->side]),
            'Amount' => fn (OpeningBalance $o) => money($o->amount, $o->currency->code),
            'Value in USD' => fn (OpeningBalance $o) => money($o->base_amount, 'USD'),
            'Details' => fn (OpeningBalance $o) => $o->description,
        ];
    }

    protected function fields(): array
    {
        $pick = fn ($rows) => $rows->mapWithKeys(fn ($p) => [$p->id => trim(($p->code ?? '').' '.$p->name)])->all();
        $currencies = Currency::active()->orderBy('sort')->pluck('code', 'id')->all();

        return [
            ['name' => 'party_type', 'label' => 'Account of', 'type' => 'select', 'col' => 4, 'default' => 'customer', 'options' => array_map(fn (string $t) => __($t), Voucher::PARTIES), 'rules' => ['required', Rule::in(array_keys(Voucher::PARTIES))]],
            ['name' => 'customer_id', 'label' => 'Customer', 'type' => 'select', 'col' => 8, 'search' => true, 'options' => ['' => '—'] + $pick(Customer::active()->orderBy('name')->get()), 'rules' => ['nullable', 'required_if:party_type,customer', Rule::exists('customers', 'id')], 'when' => 'party_type=customer'],
            ['name' => 'agent_id', 'label' => 'Agent', 'type' => 'select', 'col' => 8, 'search' => true, 'options' => ['' => '—'] + $pick(Agent::active()->orderBy('name')->get()), 'rules' => ['nullable', 'required_if:party_type,agent', Rule::exists('agents', 'id')], 'when' => 'party_type=agent'],
            ['name' => 'employee_id', 'label' => 'Employee', 'type' => 'select', 'col' => 8, 'search' => true, 'options' => ['' => '—'] + $pick(Employee::where('is_active', true)->orderBy('name')->get()), 'rules' => ['nullable', 'required_if:party_type,employee', Rule::exists('employees', 'id')], 'when' => 'party_type=employee'],
            ['name' => 'side', 'label' => 'Balance', 'type' => 'select', 'col' => 4, 'default' => 'owes_us', 'options' => array_map(fn (string $t) => __($t), OpeningBalance::SIDES), 'rules' => ['required', Rule::in(array_keys(OpeningBalance::SIDES))]],
            ['name' => 'currency_id', 'label' => 'Currency', 'type' => 'select', 'col' => 2, 'default' => Currency::base()->id, 'options' => $currencies, 'rules' => ['required', Rule::in(array_keys($currencies))]],
            ['name' => 'amount', 'label' => 'Amount', 'type' => 'decimal', 'col' => 3, 'rules' => ['required', 'numeric', 'gt:0']],
            ['name' => 'exchange_rate', 'label' => 'Rate (1 USD =)', 'type' => 'decimal', 'col' => 3, 'rules' => ['nullable', 'numeric', 'gt:0'], 'help' => 'Empty: the rate of the Exchange Rates page'],
            ['name' => 'date', 'label' => 'Date', 'type' => 'date', 'col' => 4, 'default' => today_iso(), 'rules' => ['required', 'date']],
            ['name' => 'description', 'label' => 'Details', 'col' => 8, 'rules' => ['nullable', 'string', 'max:500']],
        ];
    }

    protected function record(array $data, Request $request): string
    {
        $opening = Money::opening($data['party_type'], (int) $data[$data['party_type'].'_id'], $data['side'], Currency::findOrFail($data['currency_id']), $data['amount'], $data['exchange_rate'] ?? null, $data['date'], $data['description'] ?? null);

        return __(':name saved.', ['name' => __($this->singular)]).' '.$opening->number;
    }

    protected function find(int $id): Model
    {
        return OpeningBalance::where('branch_id', viewed_branch()?->id)->findOrFail($id);
    }

    protected function cancel(Model $paper, ?string $reason): void
    {
        Money::cancelOpening($paper, $reason);
    }
}
