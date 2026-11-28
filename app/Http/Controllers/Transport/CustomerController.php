<?php

namespace App\Http\Controllers\Transport;

use App\Http\Controllers\CrudController;
use App\Models\Container;
use App\Models\ContainerItem;
use App\Models\Currency;
use App\Models\Customer;
use App\Models\Grn;
use App\Models\Voucher;
use App\Services\Sequence;
use App\Services\Transport\Money;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CustomerController extends CrudController
{
    protected string $model = Customer::class;

    protected string $route = 'customers';

    protected string $permission = 'customers';

    protected string $title = 'Customers';

    protected string $singular = 'Customer';

    protected string $icon = 'users';

    protected array $search = ['name', 'code', 'company', 'mark', 'phone', 'city'];

    protected string $orderBy = 'id';

    protected string $orderDirection = 'desc';

    protected function query(Request $request): Builder
    {
        return Customer::query()->with('currency')
            ->when($request->query('status') === 'inactive', fn ($q) => $q->where('is_active', false), fn ($q) => $q->when($request->query('status') !== 'all', fn ($q) => $q->where('is_active', true)));
    }

    protected function filters(Request $request): array
    {
        return [['name' => 'status', 'label' => 'Status', 'options' => ['' => __('Active'), 'inactive' => __('Inactive'), 'all' => __('All')], 'value' => $request->query('status', '')]];
    }

    protected function fields(?Model $record): array
    {
        $currencies = Currency::active()->orderBy('sort')->pluck('code', 'id')->all();

        return [
            ['name' => 'name', 'label' => 'Customer name', 'rules' => ['required', 'string', 'max:150']],
            ['name' => 'company', 'label' => 'Company / shop', 'rules' => ['nullable', 'string', 'max:150']],
            ['name' => 'mark', 'label' => 'Shipping mark', 'col' => 4, 'rules' => ['nullable', 'string', 'max:60'], 'help' => 'The mark written on his cartons, for example AK-KBL'],
            ['name' => 'phone', 'label' => 'Phone', 'col' => 4, 'rules' => ['nullable', 'string', 'max:50']],
            ['name' => 'whatsapp', 'label' => 'WhatsApp', 'col' => 4, 'rules' => ['nullable', 'string', 'max:50']],
            ['name' => 'country', 'label' => 'Country', 'col' => 4, 'default' => 'Afghanistan', 'rules' => ['nullable', 'string', 'max:80']],
            ['name' => 'city', 'label' => 'City', 'col' => 4, 'rules' => ['nullable', 'string', 'max:80']],
            ['name' => 'email', 'label' => 'Email address', 'type' => 'email', 'col' => 4, 'rules' => ['nullable', 'email', 'max:150']],
            ['name' => 'address', 'label' => 'Address', 'col' => 8, 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'id_number', 'label' => 'Identity card number', 'col' => 4, 'rules' => ['nullable', 'string', 'max:60']],
            ['name' => 'currency_id', 'label' => 'Usual currency', 'type' => 'select', 'col' => 4, 'default' => Currency::base()->id, 'options' => $currencies, 'rules' => ['required', Rule::in(array_keys($currencies))],
                'help' => 'Offered first on his goods and receipts'],
            ['name' => 'credit_limit', 'label' => 'Credit limit (USD)', 'type' => 'decimal', 'col' => 4, 'default' => '0', 'rules' => ['nullable', 'numeric', 'min:0'], 'help' => '0 means no limit. A GRN warns when he owes more.'],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox', 'col' => 4, 'default' => true],
            ['name' => 'notes', 'label' => 'Notes', 'type' => 'textarea', 'col' => 12, 'rules' => ['nullable', 'string', 'max:2000']],
        ];
    }

    protected function columns(): array
    {
        return [
            'Code' => fn (Customer $c) => $c->code,
            'Customer name' => fn (Customer $c) => $c->name.($c->company ? ' · '.$c->company : ''),
            'Shipping mark' => fn (Customer $c) => $c->mark,
            'Phone' => fn (Customer $c) => $c->phone,
            'City' => fn (Customer $c) => $c->city,
            'Balance (USD)' => function (Customer $c) {
                $b = Money::balance('customer', $c->id)['base'];

                return \App\Support\Num::isZero($b) ? '—' : money($b, 'USD').' '.(\App\Support\Num::isPositive($b) ? __('owes') : __('in advance'));
            },
        ];
    }

    protected function rowLinks(Model $record): array
    {
        return [['label' => __('View'), 'url' => route('customers.show', ['id' => $record->id]), 'icon' => 'eye']];
    }

    protected function beforeSave(array $data, ?Model $record, Request $request): array
    {
        $data['credit_limit'] = $data['credit_limit'] ?? 0;
        if (! $record) {
            $data += ['code' => Sequence::next('C'), 'branch_id' => current_branch()?->id, 'created_by' => auth()->id()];
        }

        return $data;
    }

    protected function deleteProblem(Model $record): ?string
    {
        return ContainerItem::where('customer_id', $record->id)->exists() || Voucher::where('party_type', 'customer')->where('party_id', $record->id)->exists()
            ? __('This customer already has goods or money. Switch him off instead.') : null;
    }

    public function show(Request $request): View
    {
        Gate::authorize('customers.view');
        $customer = Customer::with('currency')->findOrFail($request->route('id'));

        $items = ContainerItem::with(['container', 'currency', 'warehouse'])->where('customer_id', $customer->id)->latest('id')->limit(200)->get();

        return view('transport.customers.show', [
            'customer' => $customer,
            'balance' => Money::balance('customer', $customer->id),
            'items' => $items,
            'containers' => Container::whereIn('id', $items->pluck('container_id'))->count(),
            'vouchers' => Voucher::with(['moneyAccount', 'currency'])->where('party_type', 'customer')->where('party_id', $customer->id)->latest('id')->limit(50)->get(),
            'grns' => Grn::with('warehouse')->where('customer_id', $customer->id)->latest('id')->limit(50)->get(),
            'inStock' => $items->filter(fn (ContainerItem $i) => $i->warehouse_id && $i->inStock() > 0),
        ]);
    }
}
