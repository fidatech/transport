<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Agent;
use App\Models\Container;
use App\Models\ContainerExpense;
use App\Models\Customer;
use App\Models\Grn;
use App\Models\Notice;
use App\Models\Voucher;
use App\Models\Warehouse;
use App\Services\Transport\Reports;
use App\Support\Num;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $branch = current_branch();
        $ids = [$branch->id];

        // cash, bank and sarafi, currency by currency
        $accounts = Account::with(['currency', 'category', 'total'])->where('branch_id', $branch->id)->whereHas('category', fn ($q) => $q->whereIn('key', ['cash', 'bank', 'sarafi']))->get();
        $money = $accounts->groupBy(fn (Account $a) => $a->currency->code)
            ->map(fn ($set) => Num::money(Num::sum($set->map(fn (Account $a) => $a->total?->balance ?? '0'))))->filter(fn (string $v) => ! Num::isZero($v))->sortKeys();

        $containers = Container::where('branch_id', $branch->id);
        $status = (clone $containers)->selectRaw('status, COUNT(*) as n')->groupBy('status')->pluck('n', 'status');
        $warning = (int) setting('eta_warning_days', '3');
        $late = (clone $containers)->whereNotNull('eta')->whereNotIn('status', ['arrived', 'unloaded', 'completed'])->whereDate('eta', '<', now()->subDays($warning)->toDateString())->orderBy('eta')->limit(8)->get();
        $moving = (clone $containers)->with(['entryPort'])->whereNotIn('status', ['completed'])->latest('updated_at')->limit(8)->get();

        $monthStart = now()->startOfMonth()->toDateString();
        $pl = Reports::containerPl($ids, $monthStart, today_iso());
        $customers = Reports::balances('customer', $ids, 'debtors');
        $agents = Reports::balances('agent', $ids, 'creditors');

        $alerts = [];
        $add = function (int $count, string $text, string $url, string $tone = 'warning') use (&$alerts) {
            if ($count > 0) {
                $alerts[] = compact('count', 'text', 'url', 'tone');
            }
        };
        $add(Notice::where('user_id', $user->id)->whereNull('read_at')->count(), 'Messages you have not read', route('notices.index'), 'info');
        if ($user->can('grn.view') || $user->can('warehouse.view')) {
            $add(Grn::whereIn('status', ['issued', 'partial'])->whereIn('warehouse_id', Warehouse::visibleTo($user)->pluck('id'))->count(), 'GRNs waiting for goods to be handed over', route('grns.index'), 'warning');
        }
        if ($user->can('containers.view')) {
            $add($late->count(), 'Containers late after their ETA', route('tracking.index'), 'danger');
            $add((clone $containers)->where('status', 'loading')->count(), 'Containers still loading', route('containers.index', ['status' => 'loading']), 'info');
        }

        return view('dashboard', [
            'branch' => $branch, 'money' => $money, 'status' => $status, 'late' => $late, 'moving' => $moving, 'alerts' => $alerts,
            'month' => $pl, 'customers' => $customers, 'agents' => $agents,
            'receivedMonth' => Num::money(Voucher::where('branch_id', $branch->id)->where('kind', 'receipt')->whereNull('cancelled_at')->whereDate('date', '>=', $monthStart)->sum('base_amount')),
            'paidMonth' => Num::money(Voucher::where('branch_id', $branch->id)->where('kind', 'payment')->whereNull('cancelled_at')->whereDate('date', '>=', $monthStart)->sum('base_amount')),
            'costMonth' => Num::money(ContainerExpense::where('branch_id', $branch->id)->whereNull('cancelled_at')->whereDate('date', '>=', $monthStart)->sum('base_amount')),
            'counts' => ['customers' => Customer::active()->count(), 'agents' => Agent::active()->count(), 'containers' => (clone $containers)->count(), 'stock' => (int) \App\Models\ContainerItem::whereNotNull('warehouse_id')->selectRaw('COALESCE(SUM(cartons - cartons_delivered),0) as c')->value('c')],
            'can' => fn (string $p) => $user->can($p),
        ]);
    }

    /** One search box for containers, customers, agents, GRNs and vouchers. */
    public function search(Request $request): JsonResponse
    {
        $term = trim((string) $request->query('q', ''));
        $out = [];
        if (mb_strlen($term) >= 2) {
            $user = $request->user();
            $like = '%'.$term.'%';
            if ($user->can('containers.view')) {
                foreach (Container::where(fn ($q) => $q->where('code', 'like', $like)->orWhere('number', 'like', $like)->orWhere('bl_number', 'like', $like))->limit(6)->get() as $c) {
                    $out[] = ['text' => $c->label(), 'note' => $c->statusLabel(), 'url' => route('containers.show', ['id' => $c->id]), 'icon' => 'truck'];
                }
            }
            if ($user->can('customers.view')) {
                foreach (Customer::where(fn ($q) => $q->where('name', 'like', $like)->orWhere('code', 'like', $like)->orWhere('mark', 'like', $like)->orWhere('phone', 'like', $like))->limit(6)->get() as $c) {
                    $out[] = ['text' => $c->label(), 'note' => $c->phone, 'url' => route('customers.show', ['id' => $c->id]), 'icon' => 'user'];
                }
            }
            if ($user->can('agents.view')) {
                foreach (Agent::where(fn ($q) => $q->where('name', 'like', $like)->orWhere('code', 'like', $like))->limit(4)->get() as $a) {
                    $out[] = ['text' => $a->label(), 'note' => __('Agent'), 'url' => route('agents.show', ['id' => $a->id]), 'icon' => 'handshake'];
                }
            }
            if ($user->can('grn.view') || $user->can('warehouse.view')) {
                foreach (Grn::with('customer')->where('number', 'like', $like)->whereIn('warehouse_id', Warehouse::visibleTo($user)->pluck('id'))->limit(4)->get() as $g) {
                    $out[] = ['text' => $g->number, 'note' => $g->customer->name, 'url' => route('grns.show', ['id' => $g->id]), 'icon' => 'file-export'];
                }
            }
            if ($user->can('vouchers.view')) {
                foreach (Voucher::where('number', 'like', $like)->limit(4)->get() as $v) {
                    $out[] = ['text' => $v->number, 'note' => $v->partyLabel(), 'url' => route('vouchers.show', ['kind' => $v->kind, 'id' => $v->id]), 'icon' => 'receipt'];
                }
            }
        }

        return response()->json(['results' => $out]);
    }
}
