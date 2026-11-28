<?php

namespace App\Http\Controllers\Transport;

use App\Http\Controllers\Controller;
use App\Models\ContainerItem;
use App\Models\Currency;
use App\Models\Customer;
use App\Models\Grn;
use App\Models\Warehouse;
use App\Services\Accounts;
use App\Services\Rates;
use App\Services\Transport\Money;
use App\Services\Transport\Releases;
use App\Support\Num;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** GRNs: the office releases goods; the warehouse manager hands them over. */
class GrnController extends Controller
{
    private function allowed(Request $request): bool
    {
        return $request->user()->can('grn.view') || $request->user()->can('warehouse.view');
    }

    public function index(Request $request): View
    {
        abort_unless($this->allowed($request), 403);
        $f = $request->validate(['status' => ['nullable', Rule::in(array_merge(array_keys(Grn::STATUSES), ['open', 'all']))], 'warehouse' => ['nullable', 'integer'], 'q' => ['nullable', 'string', 'max:60']]);
        $warehouses = Warehouse::visibleTo($request->user())->orderBy('name')->get();
        $status = $f['status'] ?? 'open';

        $rows = Grn::with(['customer', 'warehouse', 'lines', 'issuer'])->withCount('activeDeliveries')
            ->whereIn('warehouse_id', $warehouses->pluck('id'))
            ->when($status === 'open', fn ($q) => $q->whereIn('status', ['issued', 'partial']), fn ($q) => $q->when($status !== 'all', fn ($w) => $w->where('status', $status)))
            ->when($f['warehouse'] ?? null, fn ($q, $id) => $q->where('warehouse_id', $id))
            ->when($f['q'] ?? null, fn ($q, $t) => $q->where(fn ($w) => $w->where('number', 'like', "%$t%")->orWhere('receiver_name', 'like', "%$t%")->orWhereHas('customer', fn ($c) => $c->where('name', 'like', "%$t%")->orWhere('code', 'like', "%$t%"))))
            ->orderByDesc('id')->paginate(per_page(25))->withQueryString();

        return view('transport.grns.index', ['rows' => $rows, 'f' => $f + ['status' => $status], 'warehouses' => $warehouses, 'canIssue' => $request->user()->can('grn.manage')]);
    }

    public function create(Request $request): View
    {
        Gate::authorize('grn.manage');
        $branch = current_branch();
        $customer = $request->query('customer') ? Customer::find($request->integer('customer')) : null;
        $warehouse = $request->query('warehouse') ? Warehouse::find($request->integer('warehouse')) : null;

        $items = collect();
        $owes = null;
        if ($customer) {
            $items = ContainerItem::with(['container', 'warehouse'])->where('customer_id', $customer->id)->whereNotNull('warehouse_id')
                ->when($warehouse, fn ($q) => $q->where('warehouse_id', $warehouse->id))
                ->whereColumn('cartons', '>', 'cartons_delivered')->orderBy('warehouse_id')->orderBy('id')->get()
                ->map(function (ContainerItem $item) {
                    $item->setAttribute('free', $item->available());
                    $item->setAttribute('rent', Releases::suggestedRent($item, $item->available()));

                    return $item;
                })->filter(fn ($i) => $i->free > 0);
            $owes = Money::balance('customer', $customer->id);
        }

        return view('transport.grns.form', [
            'customers' => Customer::active()->whereIn('id', ContainerItem::whereNotNull('warehouse_id')->whereColumn('cartons', '>', 'cartons_delivered')->select('customer_id'))->orderBy('name')->get(),
            'warehouses' => Warehouse::where('is_active', true)->orderBy('name')->get(),
            'customer' => $customer, 'warehouse' => $warehouse, 'items' => $items, 'owes' => $owes,
            'accounts' => Accounts::money($branch),
            'currencies' => Currency::active()->orderBy('sort')->get(),
            'rates' => Rates::all($branch),
            'suggested' => Num::money(Num::sum($items->map(fn ($i) => $i->rent['amount']))),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('grn.manage');
        $data = $request->validate([
            'customer_id' => ['required', Rule::exists('customers', 'id')], 'warehouse_id' => ['required', Rule::exists('warehouses', 'id')],
            'date' => ['required', 'date'], 'lines' => ['required', 'array'], 'lines.*' => ['nullable', 'integer', 'min:0'],
            'receiver_name' => ['nullable', 'string', 'max:150'], 'receiver_phone' => ['nullable', 'string', 'max:50'], 'notes' => ['nullable', 'string', 'max:500'],
            'rent_amount' => ['nullable', 'numeric', 'min:0'], 'rent_paid' => ['required', Rule::in(['account', 'office'])],
            'rent_account_id' => ['nullable', 'required_if:rent_paid,office', Rule::exists('accounts', 'id')->where('branch_id', current_branch()->id)],
            'rent_currency_id' => ['nullable', Rule::exists('currencies', 'id')], 'rent_rate' => ['nullable', 'numeric', 'gt:0'],
        ]);
        $grn = Releases::issue(
            Customer::findOrFail($data['customer_id']), Warehouse::findOrFail($data['warehouse_id']), $data['lines'], $data['date'],
            ['amount' => $data['rent_amount'] ?? 0, 'account_id' => $data['rent_paid'] === 'office' ? $data['rent_account_id'] : null, 'currency_id' => $data['rent_currency_id'] ?? null, 'rate' => $data['rent_paid'] === 'office' ? ($data['rent_rate'] ?? null) : null],
            $data['receiver_name'] ?? null, $data['receiver_phone'] ?? null, $data['notes'] ?? null,
        );

        return redirect()->route('grns.show', ['id' => $grn->id])->with('success', __('GRN :number issued. Give it to the customer for the warehouse.', ['number' => $grn->number]));
    }

    public function show(Request $request): View
    {
        abort_unless($this->allowed($request), 403);
        $grn = $this->find($request);

        return view('transport.grns.show', [
            'grn' => $grn,
            'mayDeliver' => $grn->isOpen() && Releases::mayDeliver($request->user(), $grn->warehouse),
            'mayClose' => $request->user()->can('grn.manage') && in_array($grn->status, ['issued', 'partial', 'delivered'], true),
            'mayCancel' => $request->user()->can('grn.manage') && $grn->isOpen() && $grn->deliveries->every(fn ($d) => $d->isCancelled()),
            'mayCancelDn' => in_array($grn->status, ['partial', 'delivered'], true) && Releases::mayDeliver($request->user(), $grn->warehouse),
        ]);
    }

    public function print(Request $request): View
    {
        abort_unless($this->allowed($request), 403);

        return view('transport.grns.print', ['grn' => $this->find($request)]);
    }

    public function deliver(Request $request): RedirectResponse
    {
        abort_unless($this->allowed($request), 403);
        $data = $request->validate(['cartons' => ['required', 'array'], 'cartons.*' => ['nullable', 'integer', 'min:0'], 'date' => ['required', 'date'],
            'received_by' => ['nullable', 'string', 'max:150'], 'receiver_phone' => ['nullable', 'string', 'max:50'], 'vehicle' => ['nullable', 'string', 'max:60'],
            'driver_name' => ['nullable', 'string', 'max:120'], 'driver_phone' => ['nullable', 'string', 'max:50'], 'note' => ['nullable', 'string', 'max:500']]);
        $grn = $this->find($request);
        $dn = Releases::deliver($grn, $data['cartons'], $data['date'], $data['received_by'] ?? null, $data['vehicle'] ?? null, $data['note'] ?? null, $data);

        return redirect()->route('grns.show', ['id' => $grn->id])->with('success', __('Delivery note :number made. Print it for the receiver to sign.', ['number' => $dn->number]))->with('new_dn', $dn->id);
    }

    public function close(Request $request): RedirectResponse
    {
        Gate::authorize('grn.manage');
        $data = $request->validate(['note' => ['nullable', 'string', 'max:500']]);
        Releases::close($this->find($request), $data['note'] ?? null);

        return back()->with('success', __('GRN closed. Cartons not taken stay in the warehouse.'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Gate::authorize('grn.manage');
        $data = $request->validate(['reason' => ['nullable', 'string', 'max:255']]);
        Releases::cancel($this->find($request), $data['reason'] ?? null);

        return back()->with('success', __(':name cancelled.', ['name' => 'GRN']));
    }

    private function find(Request $request): Grn
    {
        return Grn::with(['customer', 'warehouse.manager', 'lines.item.container', 'deliveries.lines.line.item', 'deliveries.deliverer', 'issuer', 'closer', 'rentCurrency', 'rentAccount', 'branch'])
            ->whereIn('warehouse_id', Warehouse::visibleTo($request->user())->pluck('id'))->findOrFail($request->route('id'));
    }
}
