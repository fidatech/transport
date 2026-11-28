<?php

namespace App\Http\Controllers\Transport;

use App\Http\Controllers\Controller;
use App\Models\AccountCategory;
use App\Models\Agent;
use App\Models\Container;
use App\Models\ContainerDocument;
use App\Models\Currency;
use App\Models\Customer;
use App\Models\Party;
use App\Models\Port;
use App\Models\TransportRoute;
use App\Models\Warehouse;
use App\Services\Accounts;
use App\Services\Rates;
use App\Services\Transport\Cargo;
use App\Services\Vault;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class ContainerController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('containers.view');
        $f = $request->validate([
            'q' => ['nullable', 'string', 'max:100'], 'status' => ['nullable', Rule::in(array_keys(Container::STATUSES))],
            'origin' => ['nullable', 'string', 'max:60'], 'from' => ['nullable', 'date'], 'to' => ['nullable', 'date'], 'customer' => ['nullable', 'integer'],
        ]);

        $rows = Container::with(['agent', 'loadingPort', 'entryPort', 'warehouse'])
            ->withCount('items')->withSum('items as income', 'base_total')->withSum('items as cbm_total', 'cbm')
            ->withSum(['expenses as cost' => fn ($q) => $q->whereNull('cancelled_at')], 'base_amount')
            ->where('branch_id', viewed_branch()?->id)
            ->when($f['q'] ?? null, fn ($q, $t) => $q->where(fn ($w) => $w->where('code', 'like', "%$t%")->orWhere('number', 'like', "%$t%")->orWhere('bl_number', 'like', "%$t%")->orWhere('seal_number', 'like', "%$t%")))
            ->when($f['status'] ?? null, fn ($q, $s) => $q->where('status', $s))
            ->when($f['origin'] ?? null, fn ($q, $o) => $q->where('origin_country', $o))
            ->when($f['customer'] ?? null, fn ($q, $c) => $q->whereHas('items', fn ($i) => $i->where('customer_id', $c)))
            ->when($f['from'] ?? null, fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
            ->when($f['to'] ?? null, fn ($q, $d) => $q->whereDate('created_at', '<=', $d))
            ->orderByDesc('id')->paginate(per_page(25))->withQueryString();

        $counts = Container::where('branch_id', viewed_branch()?->id)->selectRaw('status, COUNT(*) as n')->groupBy('status')->pluck('n', 'status');

        return view('transport.containers.index', [
            'rows' => $rows, 'f' => $f, 'counts' => $counts,
            'canManage' => $request->user()->can('containers.manage'),
            'customers' => Customer::active()->orderBy('name')->get(['id', 'code', 'name', 'mark']),
        ]);
    }

    /** Every container on its way, by status: where it is and since when. */
    public function tracking(Request $request): View
    {
        Gate::authorize('containers.view');
        $containers = Container::with(['events' => fn ($q) => $q->limit(1), 'entryPort', 'warehouse'])->withCount('items')
            ->where('branch_id', viewed_branch()?->id)->where('status', '!=', 'completed')->orderBy('eta')->get();

        return view('transport.containers.tracking', ['groups' => $containers->groupBy('status'), 'canManage' => $request->user()->can('containers.manage')]);
    }

    private function options(): array
    {
        return [
            'agents' => Agent::active()->orderBy('name')->get(),
            'ports' => Port::orderBy('name')->get(),
            'routes' => TransportRoute::orderBy('from')->get(),
            'parties' => Party::orderBy('name')->get()->groupBy('kind'),
            'warehouses' => Warehouse::where('is_active', true)->orderBy('name')->get(),
        ];
    }

    private function rules(): array
    {
        return [
            'number' => ['nullable', 'string', 'max:30'],
            'type' => ['required', Rule::in(array_keys(Container::TYPES))],
            'size' => ['required', Rule::in(array_keys(Container::SIZES))],
            'origin_country' => ['nullable', 'string', 'max:60'],
            'origin_city' => ['nullable', 'string', 'max:80'],
            'loading_port_id' => ['nullable', Rule::exists('ports', 'id')],
            'entry_port_id' => ['nullable', Rule::exists('ports', 'id')],
            'route_id' => ['nullable', Rule::exists('routes', 'id')],
            'ship_line' => ['nullable', 'string', 'max:80'],
            'bl_number' => ['nullable', 'string', 'max:60'],
            'seal_number' => ['nullable', 'string', 'max:60'],
            'booking_number' => ['nullable', 'string', 'max:60'],
            'truck_number' => ['nullable', 'string', 'max:40'],
            'driver_name' => ['nullable', 'string', 'max:120'],
            'driver_phone' => ['nullable', 'string', 'max:50'],
            'agent_id' => ['nullable', Rule::exists('agents', 'id')],
            'consignee_id' => ['nullable', Rule::exists('parties', 'id')],
            'notify_party_id' => ['nullable', Rule::exists('parties', 'id')],
            'shipper_id' => ['nullable', Rule::exists('parties', 'id')],
            'warehouse_id' => ['nullable', Rule::exists('warehouses', 'id')],
            'capacity_cbm' => ['nullable', 'numeric', 'min:0'],
            'capacity_kg' => ['nullable', 'numeric', 'min:0'],
            'loading_date' => ['nullable', 'date'],
            'shipping_date' => ['nullable', 'date'],
            'eta' => ['nullable', 'date'],
            'free_days' => ['nullable', 'integer', 'min:0', 'max:365'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function create(): View
    {
        Gate::authorize('containers.manage');

        return view('transport.containers.form', $this->options() + ['container' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('containers.manage');
        $container = Cargo::create($request->validate($this->rules()));

        return redirect()->route('containers.show', ['id' => $container->id])->with('success', __('Container :code opened. Add the goods of the customers.', ['code' => $container->code]));
    }

    public function edit(Request $request): View
    {
        Gate::authorize('containers.manage');

        return view('transport.containers.form', $this->options() + ['container' => $this->find($request)]);
    }

    public function update(Request $request): RedirectResponse
    {
        Gate::authorize('containers.manage');
        $container = $this->find($request);
        $container->update($request->validate($this->rules()));

        return redirect()->route('containers.show', ['id' => $container->id])->with('success', __(':name saved.', ['name' => __('Container')]));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Gate::authorize('containers.manage');
        Cargo::delete($this->find($request));

        return redirect()->route('containers.index')->with('success', __(':name deleted.', ['name' => __('Container')]));
    }

    public function show(Request $request): View
    {
        Gate::authorize('containers.view');
        $container = $this->find($request)->load([
            'items' => fn ($q) => $q->with(['customer', 'currency', 'warehouse'])->orderBy('id'),
            'expenses' => fn ($q) => $q->with(['category', 'currency', 'agent', 'paidAccount', 'creator'])->orderByDesc('date')->orderByDesc('id'),
            'events.creator', 'documents.uploader', 'agent', 'loadingPort', 'entryPort', 'route', 'consignee', 'notifyParty', 'shipper', 'warehouse', 'creator',
        ]);
        $branch = $container->branch;

        // what each customer has in the container and owes for it
        $byCustomer = $container->items->groupBy('customer_id')->map(fn ($set) => [
            'customer' => $set->first()->customer,
            'cartons' => $set->sum('cartons'), 'cbm' => \App\Support\Num::round(\App\Support\Num::sum($set->pluck('cbm')), 3), 'weight' => \App\Support\Num::sum($set->pluck('weight')),
            'usd' => \App\Support\Num::money(\App\Support\Num::sum($set->pluck('base_total'))),
            'balance' => \App\Services\Transport\Money::balance('customer', $set->first()->customer_id)['base'],
        ])->values();

        $costs = $container->expenses->whereNull('cancelled_at')->groupBy(fn ($e) => $e->category->label())->map(fn ($set) => \App\Support\Num::money(\App\Support\Num::sum($set->pluck('base_amount'))));

        return view('transport.containers.show', [
            'container' => $container,
            'totals' => $container->totals(),
            'byCustomer' => $byCustomer,
            'costs' => $costs,
            'customers' => Customer::active()->orderBy('name')->get(),
            'currencies' => Currency::active()->orderBy('sort')->get(),
            'rates' => Rates::all($branch),
            'categories' => AccountCategory::containerCosts()->get(),
            'agents' => Agent::active()->orderBy('name')->get(),
            'accounts' => Accounts::money($branch),
            'warehouses' => Warehouse::where('is_active', true)->orderBy('name')->get(),
            'canManage' => $request->user()->can('containers.manage'),
            'canCost' => $request->user()->can('container_costs.manage'),
            'canChangeGoods' => $request->user()->can('containers.manage') && $container->status !== 'completed' && ($container->isOpen() || $request->user()->isAdmin()),
            'editItem' => $request->query('item') ? $container->items->firstWhere('id', (int) $request->query('item')) : null,
        ]);
    }

    public function status(Request $request): RedirectResponse
    {
        Gate::authorize('containers.manage');
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Container::STATUSES))], 'date' => ['required', 'date'],
            'location' => ['nullable', 'string', 'max:150'], 'note' => ['nullable', 'string', 'max:500'], 'warehouse_id' => ['nullable', Rule::exists('warehouses', 'id')],
        ]);
        $container = $this->find($request);
        Cargo::move($container, $data['status'], $data['date'], $data['location'] ?? null, $data['note'] ?? null, isset($data['warehouse_id']) ? (int) $data['warehouse_id'] : null);

        return back()->with('success', __(':code is now: :status', ['code' => $container->code, 'status' => __(Container::STATUSES[$data['status']])]));
    }

    /** The papers of a container for the printer: invoice, packing list, sample list, loading list. */
    public function paper(Request $request): View
    {
        Gate::authorize('containers.view');
        $container = $this->find($request)->load(['items' => fn ($q) => $q->with(['customer', 'currency'])->orderBy('customer_id')->orderBy('id'), 'consignee', 'notifyParty', 'shipper', 'agent', 'loadingPort', 'entryPort', 'route']);

        return view('transport.containers.paper', ['container' => $container, 'paper' => $request->route('paper'), 'totals' => $container->totals()]);
    }

    public function storeDocument(Request $request): RedirectResponse
    {
        Gate::authorize('containers.manage');
        $container = $this->find($request);
        $data = $request->validate(['kind' => ['required', Rule::in(array_keys(ContainerDocument::KINDS))], 'file' => ['required', 'file', 'mimes:pdf,png,jpg,jpeg,webp,xlsx,xls,docx', 'max:10240']]);
        $file = $data['file'];
        $container->documents()->create([
            'kind' => $data['kind'], 'path' => Vault::put($file, 'containers'), 'original_name' => mb_substr($file->getClientOriginalName(), 0, 200),
            'mime' => $file->getMimeType(), 'size' => $file->getSize(), 'uploaded_by' => auth()->id(),
        ]);

        return back()->with('success', __('The file is kept.'));
    }

    public function document(Request $request): Response
    {
        Gate::authorize('containers.view');
        $document = $this->find($request)->documents()->findOrFail($request->route('document'));

        return response(Vault::get($document->path), 200, [
            'Content-Type' => $document->mime ?: 'application/octet-stream',
            'Content-Disposition' => 'inline; filename="'.addcslashes($document->original_name, '"\\').'"',
        ]);
    }

    public function destroyDocument(Request $request): RedirectResponse
    {
        Gate::authorize('containers.manage');
        $document = $this->find($request)->documents()->findOrFail($request->route('document'));
        Vault::delete($document->path);
        $document->delete();

        return back()->with('success', __('The file is removed.'));
    }

    private function find(Request $request): Container
    {
        return Container::where('branch_id', viewed_branch()?->id)->findOrFail($request->route('id'));
    }
}
