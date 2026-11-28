<?php

namespace App\Http\Controllers\Transport;

use App\Http\Controllers\CrudController;
use App\Models\Branch;
use App\Models\ContainerItem;
use App\Models\Customer;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WarehouseController extends CrudController
{
    protected string $model = Warehouse::class;

    protected string $route = 'warehouses';

    protected string $permission = 'warehouse';

    protected string $title = 'Warehouses';

    protected string $singular = 'Warehouse';

    protected string $icon = 'warehouse';

    protected array $search = ['name', 'location'];

    protected array $with = ['manager', 'branch'];

    protected function query(Request $request): Builder
    {
        return Warehouse::query()->visibleTo($request->user());
    }

    protected function fields(?Model $record): array
    {
        $branches = Branch::withBooks()->orderBy('id')->pluck('name', 'id')->all();
        $users = User::where('is_active', true)->orderBy('name')->pluck('name', 'id')->all();

        return [
            ['name' => 'name', 'label' => 'Warehouse name', 'rules' => ['required', 'string', 'max:120']],
            ['name' => 'branch_id', 'label' => 'Branch', 'type' => 'select', 'default' => current_branch()?->id, 'options' => $branches, 'rules' => ['required', Rule::in(array_keys($branches))]],
            ['name' => 'location', 'label' => 'Location', 'col' => 8, 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'phone', 'label' => 'Phone', 'col' => 4, 'rules' => ['nullable', 'string', 'max:50']],
            ['name' => 'manager_id', 'label' => 'Warehouse manager', 'type' => 'select', 'search' => true, 'options' => ['' => '—'] + $users, 'rules' => ['nullable', Rule::in(array_keys($users))],
                'help' => 'The user who hands goods over against a GRN. Give him the role "Warehouse Manager".'],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox', 'default' => true],
            ['name' => 'rent_heading', 'label' => 'Warehouse rent', 'type' => 'heading', 'readonly' => true, 'help' => 'Offered on a GRN; the office can change it there.'],
            ['name' => 'rent_basis', 'label' => 'Rent is counted on', 'type' => 'select', 'col' => 4, 'default' => 'carton', 'options' => array_map(fn (string $t) => __($t), Warehouse::BASES), 'rules' => ['required', Rule::in(array_keys(Warehouse::BASES))]],
            ['name' => 'rent_rate', 'label' => 'Rent of one day (USD)', 'type' => 'decimal', 'col' => 4, 'default' => '0', 'rules' => ['nullable', 'numeric', 'min:0']],
            ['name' => 'free_days', 'label' => 'Free days', 'type' => 'number', 'col' => 4, 'default' => '0', 'rules' => ['nullable', 'integer', 'min:0', 'max:365']],
        ];
    }

    protected function beforeSave(array $data, ?Model $record, Request $request): array
    {
        $data['rent_rate'] = $data['rent_rate'] ?? 0;
        $data['free_days'] = $data['free_days'] ?? 0;
        $data['manager_id'] = $data['manager_id'] ?: null;

        return $data;
    }

    protected function columns(): array
    {
        return [
            'Warehouse name' => fn (Warehouse $w) => $w->name,
            'Branch' => fn (Warehouse $w) => $w->branch?->name,
            'Location' => fn (Warehouse $w) => $w->location,
            'Warehouse manager' => fn (Warehouse $w) => $w->manager?->name,
            'Cartons in stock' => fn (Warehouse $w) => number_format((int) ContainerItem::where('warehouse_id', $w->id)->selectRaw('COALESCE(SUM(cartons - cartons_delivered),0) as c')->value('c')),
            'Rent' => fn (Warehouse $w) => (float) $w->rent_rate ? money($w->rent_rate, 'USD').' / '.__(Warehouse::BASES[$w->rent_basis] ?? '').' / '.__('day') : '—',
        ];
    }

    protected function rowLinks(Model $record): array
    {
        return [['label' => __('Stock'), 'url' => route('stock.index', ['warehouse' => $record->id]), 'icon' => 'boxes-stacked']];
    }

    protected function deleteProblem(Model $record): ?string
    {
        return ContainerItem::where('warehouse_id', $record->id)->exists() ? __('Goods were kept in this warehouse. Switch it off instead.') : null;
    }

    /** What is in the warehouses now, customer by customer and line by line. */
    public function stock(Request $request): View
    {
        Gate::authorize('warehouse.view');
        $warehouses = Warehouse::visibleTo($request->user())->orderBy('name')->get();
        $filters = $request->validate(['warehouse' => ['nullable', 'integer'], 'customer' => ['nullable', 'integer'], 'q' => ['nullable', 'string', 'max:100']]);

        $items = ContainerItem::with(['customer', 'container', 'warehouse'])
            ->whereIn('warehouse_id', $warehouses->pluck('id'))
            ->whereColumn('cartons', '>', 'cartons_delivered')
            ->when($filters['warehouse'] ?? null, fn ($q, $id) => $q->where('warehouse_id', $id))
            ->when($filters['customer'] ?? null, fn ($q, $id) => $q->where('customer_id', $id))
            ->when($filters['q'] ?? null, fn ($q, $term) => $q->where(fn ($w) => $w->where('description', 'like', "%$term%")->orWhere('mark', 'like', "%$term%")))
            ->orderBy('warehouse_id')->orderBy('customer_id')->orderBy('id')
            ->limit(2000)->get();

        return view('transport.stock', [
            'items' => $items,
            'warehouses' => $warehouses,
            'customers' => Customer::whereIn('id', ContainerItem::whereIn('warehouse_id', $warehouses->pluck('id'))->whereColumn('cartons', '>', 'cartons_delivered')->select('customer_id'))->orderBy('name')->get(),
            'filters' => $filters,
        ]);
    }
}
