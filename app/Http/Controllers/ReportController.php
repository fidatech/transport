<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\AccountCategory;
use App\Models\Branch;
use App\Models\Container;
use App\Services\Transport\Reports;
use App\Support\Num;
use App\Support\Periods;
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
        'expenses' => ['Expense Report', 'receipt', 'Office expenses and container costs by kind.'],
        'containers' => ['Container Status Report', 'route', 'Where every container is, its dates and delays.'],
        'grns' => ['GRN Report', 'file-export', 'Goods released from the warehouses and the rent taken.'],
    ];

    /** The reports page: the reports in four groups, each with the figure it is about today. */
    public function index(Request $request): View
    {
        Gate::authorize('reports.view');
        [$ids] = $this->scope($request);
        $yearFrom = Periods::yearStart();
        $today = today_iso();
        $usd = fn ($v) => money($v, 'USD');

        $pl = Reports::containerPl($ids, $yearFrom, $today);
        $is = Reports::incomeStatement($ids, $yearFrom, $today);
        $bs = Reports::balanceSheet($ids, $today);
        $customers = Reports::balances('customer', $ids, 'debtors');
        $agents = Reports::balances('agent', $ids, 'creditors');
        $month = Periods::presets()['this_month'];
        $spent = Reports::expenses($ids, $month['from'], $month['to']);
        $onWay = Container::whereIn('branch_id', $ids)->whereNotIn('status', ['unloaded', 'completed'])->get();
        $late = $onWay->filter(fn ($c) => $c->daysLate() > 0)->count();
        $openGrns = \App\Models\Grn::whereIn('branch_id', $ids)->whereIn('status', ['issued', 'partial', 'delivered'])->count();

        // key => [figure, what the figure is, tone]
        $figures = [
            'container-pl' => [$usd($pl['profit']), __('profit of the containers loaded this year'), Num::isNegative($pl['profit']) ? 'danger' : 'success'],
            'containers' => [(string) $onWay->count(), $late ? __('on the way, :late late', ['late' => $late]) : __('containers on the way'), $late ? 'danger' : 'primary'],
            'grns' => [(string) $openGrns, __('GRNs not closed yet'), $openGrns ? 'warning' : 'primary'],
            'customers' => [$usd($customers['debit']), __(':count customers owe the company', ['count' => $customers['rows']->count()]), 'warning'],
            'agents' => [$usd($agents['credit']), __('the company owes :count agents', ['count' => $agents['rows']->count()]), 'danger'],
            'expenses' => [$usd(Num::add($spent['total_container'], $spent['total_office'])), __('spent this month, containers and office'), 'primary'],
            'income-statement' => [$usd($is['net']), __('net profit this year'), Num::isNegative($is['net']) ? 'danger' : 'success'],
            'balance-sheet' => [$usd($bs['total_assets']), __('what the company has today'), 'primary'],
        ];

        $groups = [
            __('Containers and goods') => ['container-pl', 'containers', 'grns', ['Stock on Hand', 'boxes-stacked', 'stock.index', 'warehouse.view', 'Cartons in every warehouse, customer by customer.']],
            __('Customers, agents and expenses') => ['customers', 'agents', 'expenses'],
            __('Accounts') => ['income-statement', 'balance-sheet', ['Trial Balance', 'scale-balanced', 'reports.trial', 'reports.view', 'Every account with its debit or credit balance.'],
                ['Journal (Roznamcha)', 'book', 'journal.index', 'journal.view', 'Every entry of the books, day by day.'], ['Treasury Summary', 'vault', 'treasury.index', 'accounts.view', 'Cash, bank and sarafi accounts and their balances.']],
            __('Staff') => [['Payroll', 'money-check-dollar', 'payroll.index', 'hr.view', 'Salaries of every month.'], ['Payslips', 'file-invoice-dollar', 'payslips.index', 'hr.view', 'The payslip of every employee.']],
        ];

        return view('reports.index', ['list' => self::LIST, 'groups' => $groups, 'figures' => $figures]);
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
        $from = $f['from'] ?? Periods::yearStart();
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
            'from' => $from, 'to' => $to, 'f' => $f, 'presets' => Periods::presets(), 'which' => $which, 'scopeLabel' => $scopeLabel, 'chosen' => $chosen,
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
