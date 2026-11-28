<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\AccountCategory;
use App\Models\Branch;
use App\Models\Container;
use App\Services\Transport\Reports;
use App\Support\Num;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Every report of the company. One branch, or every branch together for those who oversee. */
class ReportController extends Controller
{
    /** report key => [title, icon, what it shows] */
    public const LIST = [
        'container-pl' => ['Container Profit & Loss', 'truck', 'Income, costs and profit of every container.'],
        'balance-sheet' => ['Balance Sheet', 'scale-balanced', 'What the company has, owes, and its capital, on a day.'],
        'income-statement' => ['Income Statement', 'chart-line', 'Income, container costs, office expenses and net profit of a period.'],
        'customers' => ['Customer Balances', 'users', 'What every customer owes or paid in advance.'],
        'agents' => ['Agent Balances', 'handshake', 'What the company owes every agent.'],
        'expenses' => ['Expenses Report', 'receipt', 'Office expenses and container costs by kind.'],
        'containers' => ['Container Status Report', 'route', 'Where every container is, its dates and delays.'],
        'grns' => ['GRN Report', 'file-export', 'Goods released from the warehouses and the rent taken.'],
    ];

    public function index(): View
    {
        Gate::authorize('reports.view');

        return view('reports.index', ['list' => self::LIST, 'more' => [
            ['Trial Balance', 'scale-balanced', 'reports.trial', [], 'reports.view'],
            ['Warehouse Stock', 'boxes-stacked', 'stock.index', [], 'warehouse.view'],
            ['Roznamcha', 'book', 'journal.index', [], 'journal.view'],
            ['Treasury', 'vault', 'treasury.index', [], 'accounts.view'],
            ['Payroll', 'money-check-dollar', 'payroll.index', [], 'hr.view'],
            ['Payslips', 'file-invoice-dollar', 'payslips.index', [], 'hr.view'],
        ]]);
    }

    /** Whose books: one branch, or every branch added together with ?branch=all. */
    private function scope(Request $request): array
    {
        if ($request->query('branch') === 'all' && can_oversee()) {
            return [Branch::withBooks()->pluck('id')->all(), __('All branches together'), 'all'];
        }
        $branch = viewed_branch();

        return [[$branch?->id], (string) $branch?->name, (string) $branch?->id];
    }

    public function show(Request $request): View
    {
        Gate::authorize('reports.view');
        $report = $request->route('report');
        abort_unless(isset(self::LIST[$report]), 404);
        $f = $request->validate([
            'from' => ['nullable', 'date'], 'to' => ['nullable', 'date'], 'status' => ['nullable', Rule::in(array_keys(Container::STATUSES))],
            'origin' => ['nullable', 'string', 'max:60'], 'which' => ['nullable', Rule::in(['all', 'debtors', 'creditors'])],
        ]);
        [$ids, $scopeLabel, $chosen] = $this->scope($request);
        $from = $f['from'] ?? now()->startOfYear()->toDateString();
        $to = $f['to'] ?? today_iso();
        $which = $f['which'] ?? ($report === 'customers' ? 'debtors' : ($report === 'agents' ? 'creditors' : 'all'));

        $data = match ($report) {
            'container-pl' => Reports::containerPl($ids, $f['from'] ?? null, $f['to'] ?? null, $f['status'] ?? null, $f['origin'] ?? null),
            'balance-sheet' => Reports::balanceSheet($ids, $to),
            'income-statement' => Reports::incomeStatement($ids, $from, $to),
            'customers' => Reports::balances('customer', $ids, $which),
            'agents' => Reports::balances('agent', $ids, $which),
            'expenses' => Reports::expenses($ids, $from, $to),
            'containers' => ['rows' => Container::with(['entryPort', 'loadingPort', 'warehouse', 'agent'])->withCount('items')->whereIn('branch_id', $ids)
                ->when($f['status'] ?? null, fn ($q, $s) => $q->where('status', $s), fn ($q) => $q->where('status', '!=', 'completed'))
                ->when($f['origin'] ?? null, fn ($q, $o) => $q->where('origin_country', $o))->orderBy('eta')->limit(2000)->get()],
            'grns' => ['rows' => Reports::grns($ids, $from, $to)],
        };

        return view('reports.'.$report, $data + [
            'report' => $report, 'title' => __(self::LIST[$report][0]), 'icon' => self::LIST[$report][1],
            'from' => $from, 'to' => $to, 'f' => $f, 'which' => $which, 'scopeLabel' => $scopeLabel, 'chosen' => $chosen,
            'branches' => can_oversee() ? ['all' => __('All branches together')] + Branch::withBooks()->orderBy('id')->pluck('name', 'id')->all() : [],
        ]);
    }

    public function trial(Request $request): View
    {
        Gate::authorize('reports.view');
        $branch = viewed_branch();

        $accounts = Account::with(['category', 'currency', 'total'])
            ->where('branch_id', $branch?->id)
            ->whereHas('total', fn ($q) => $q->where(fn ($i) => $i->where('balance', '!=', 0)->orWhere('base_balance', '!=', 0)))
            ->orderBy('account_category_id')->orderBy('name')
            ->get();

        $debit = '0';
        $credit = '0';
        $rows = [];
        foreach ($accounts as $account) {
            $base = $account->total->base_balance;
            $isDebit = ! Num::isNegative($base);
            $debit = Num::add($debit, $isDebit ? $base : '0');
            $credit = Num::add($credit, $isDebit ? '0' : Num::abs($base));
            $rows[] = ['account' => $account, 'debit' => $isDebit ? Num::money($base) : null, 'credit' => $isDebit ? null : Num::money(Num::abs($base))];
        }

        return view('reports.trial', [
            'branch' => $branch,
            'groups' => collect($rows)->groupBy(fn (array $row) => $row['account']->category->nature),
            'natures' => AccountCategory::NATURES,
            'debit' => Num::money($debit),
            'credit' => Num::money($credit),
            'branches' => can_oversee() ? Branch::withBooks()->orderBy('id')->pluck('name', 'id')->all() : [],
        ]);
    }
}
