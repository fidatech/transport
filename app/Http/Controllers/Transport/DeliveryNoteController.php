<?php

namespace App\Http\Controllers\Transport;

use App\Http\Controllers\Controller;
use App\Models\GrnDelivery;
use App\Models\Warehouse;
use App\Services\Transport\Releases;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** DNs (delivery notes): the goods that left a warehouse, one paper for each hand-over against a GRN. */
class DeliveryNoteController extends Controller
{
    private function allowed(Request $request): bool
    {
        return $request->user()->can('grn.view') || $request->user()->can('warehouse.view');
    }

    public function index(Request $request): View
    {
        abort_unless($this->allowed($request), 403);
        $f = $request->validate(['warehouse' => ['nullable', 'integer'], 'q' => ['nullable', 'string', 'max:60'], 'from' => ['nullable', 'date'], 'to' => ['nullable', 'date']]);
        $warehouses = Warehouse::visibleTo($request->user())->orderBy('name')->get();

        $rows = GrnDelivery::with(['grn.customer', 'grn.warehouse', 'lines', 'deliverer'])
            ->whereHas('grn', fn ($g) => $g->whereIn('warehouse_id', $warehouses->pluck('id'))->when($f['warehouse'] ?? null, fn ($q, $id) => $q->where('warehouse_id', $id)))
            ->when($f['from'] ?? null, fn ($q, $d) => $q->whereDate('date', '>=', $d))
            ->when($f['to'] ?? null, fn ($q, $d) => $q->whereDate('date', '<=', $d))
            ->when($f['q'] ?? null, fn ($q, $t) => $q->where(fn ($w) => $w->where('number', 'like', "%$t%")->orWhere('received_by', 'like', "%$t%")->orWhere('vehicle', 'like', "%$t%")
                ->orWhereHas('grn', fn ($g) => $g->where('number', 'like', "%$t%")->orWhereHas('customer', fn ($c) => $c->where('name', 'like', "%$t%")->orWhere('code', 'like', "%$t%")))))
            ->orderByDesc('id')->paginate(per_page(25))->withQueryString();

        return view('transport.grns.dns', ['rows' => $rows, 'f' => $f, 'warehouses' => $warehouses]);
    }

    public function show(Request $request): View
    {
        abort_unless($this->allowed($request), 403);

        $dn = $this->find($request);
        // what was left on the GRN right after this DN, not today
        $out = \App\Models\GrnDeliveryLine::whereIn('grn_delivery_id', GrnDelivery::where('grn_id', $dn->grn_id)->whereNull('cancelled_at')->where('id', '<=', $dn->id)->select('id'))
            ->selectRaw('grn_line_id, sum(cartons) as cartons')->groupBy('grn_line_id')->pluck('cartons', 'grn_line_id');
        $left = $dn->grn->lines->mapWithKeys(fn ($l) => [$l->id => max(0, (int) $l->cartons - (int) ($out[$l->id] ?? 0))])->all();

        return view('transport.grns.dn', ['dn' => $dn, 'left' => $left]);
    }

    public function destroy(Request $request): RedirectResponse
    {
        abort_unless($this->allowed($request), 403);
        $data = $request->validate(['reason' => ['nullable', 'string', 'max:255']]);
        $dn = $this->find($request);
        Releases::cancelDelivery($dn, $data['reason'] ?? null);

        return redirect()->route('grns.show', ['id' => $dn->grn_id])->with('success', __(':name cancelled. Its cartons are back on the GRN.', ['name' => $dn->number]));
    }

    private function find(Request $request): GrnDelivery
    {
        return GrnDelivery::with(['grn.customer', 'grn.warehouse.manager', 'grn.branch', 'grn.lines', 'lines.line.item.container', 'deliverer'])
            ->whereHas('grn', fn ($g) => $g->whereIn('warehouse_id', Warehouse::visibleTo($request->user())->pluck('id')))
            ->findOrFail($request->route('id'));
    }
}
