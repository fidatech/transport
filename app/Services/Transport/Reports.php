<?php

namespace App\Services\Transport;

use App\Models\Account;
use App\Models\AccountCategory;
use App\Models\Agent;
use App\Models\Container;
use App\Models\ContainerExpense;
use App\Models\Customer;
use App\Models\Expense;
use App\Models\Grn;
use App\Support\Num;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/** The reports of a transport company, all in USD. */
class Reports
{
    /**
     * Profit and loss of every container: what its customers were charged, what it cost
     * (customs, transport, agent allowance ...), and what is left.
     */
    public static function containerPl(array $branchIds, ?string $from, ?string $to, ?string $status = null, ?string $origin = null): array
    {
        $containers = Container::query()
            ->whereIn('branch_id', $branchIds)
            ->when($from, fn ($q) => $q->whereDate(DB::raw('COALESCE(loading_date, created_at)'), '>=', $from))
            ->when($to, fn ($q) => $q->whereDate(DB::raw('COALESCE(loading_date, created_at)'), '<=', $to))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($origin, fn ($q) => $q->where('origin_country', $origin))
            ->withCount('items')->withSum('items as income', 'base_total')->withSum('items as cbm_total', 'cbm')->withSum('items as weight_total', 'weight')
            ->withSum(['expenses as cost' => fn ($q) => $q->whereNull('cancelled_at')], 'base_amount')
            ->orderByDesc('id')->limit(2000)->get();

        // the costs of the containers, kind by kind
        $byKind = ContainerExpense::whereIn('container_id', $containers->pluck('id'))->whereNull('cancelled_at')
            ->selectRaw('container_id, account_category_id, SUM(base_amount) as total')->groupBy('container_id', 'account_category_id')->get()
            ->groupBy('container_id')->map(fn ($set) => $set->pluck('total', 'account_category_id'));
        $kinds = AccountCategory::containerCosts()->get();

        $rows = $containers->map(function (Container $c) use ($byKind) {
            $income = Num::money($c->income ?? 0);
            $cost = Num::money($c->cost ?? 0);
            $profit = Num::money(Num::sub($income, $cost));

            return [
                'container' => $c, 'income' => $income, 'cost' => $cost, 'profit' => $profit,
                'margin' => Num::isPositive($income) ? round((float) Num::div($profit, $income) * 100, 1) : null,
                'kinds' => $byKind[$c->id] ?? collect(),
            ];
        });

        return [
            'rows' => $rows,
            'kinds' => $kinds->filter(fn ($k) => $byKind->contains(fn ($set) => isset($set[$k->id])))->values(),
            'income' => Num::money(Num::sum($rows->pluck('income'))),
            'cost' => Num::money(Num::sum($rows->pluck('cost'))),
            'profit' => Num::money(Num::sum($rows->pluck('profit'))),
        ];
    }

    /** Debits minus credits in USD of every account of the books, up to a day. */
    private static function accountBalances(array $branchIds, ?string $from, string $to, array $natures): Collection
    {
        return DB::table('journal_lines as l')
            ->join('accounts as a', 'a.id', '=', 'l.account_id')
            ->join('account_categories as c', 'c.id', '=', 'a.account_category_id')
            ->join('journal_entries as e', 'e.id', '=', 'l.journal_entry_id')
            ->whereIn('l.branch_id', $branchIds)->where('l.is_void', false)->whereIn('c.nature', $natures)
            ->when($from, fn ($q) => $q->whereDate('l.date', '>=', $from))
            ->whereDate('l.date', '<=', $to)
            ->groupBy('a.id', 'c.id', 'c.key', 'c.nature')
            ->selectRaw('a.id as account_id, c.id as category_id, c.key as category, c.nature as nature, COALESCE(SUM(l.base_debit),0) - COALESCE(SUM(l.base_credit),0) as amount')
            ->get();
    }

    /**
     * Balance sheet on a day. Customer and agent accounts are split by their sign: a customer who
     * owes is a receivable, a customer who paid in advance is owed goods or money (a liability);
     * an agent the company owes is a payable, an agent paid in advance is an asset.
     *
     * @return array{assets: array, liabilities: array, equity: array, total_assets: string, total_liabilities: string, total_equity: string, profit: string}
     */
    public static function balanceSheet(array $branchIds, string $to): array
    {
        $rows = self::accountBalances($branchIds, null, $to, ['asset', 'liability', 'equity', 'income', 'expense']);
        $categories = AccountCategory::orderBy('sort')->get()->keyBy('id');
        $sections = ['asset' => [], 'liability' => [], 'equity' => []];
        $add = function (string $section, string $label, string $amount, int $sort) use (&$sections) {
            $sections[$section][$label] ??= ['label' => $label, 'amount' => '0', 'sort' => $sort];
            $sections[$section][$label]['amount'] = Num::money(Num::add($sections[$section][$label]['amount'], $amount));
        };

        $profit = '0';
        foreach ($rows as $row) {
            $amount = Num::money($row->amount);
            if (Num::isZero($amount)) {
                continue;
            }
            $category = $categories[$row->category_id];
            if (in_array($row->nature, ['income', 'expense'], true)) {
                $profit = Num::sub($profit, $amount);

                continue;
            }
            if ($row->category === 'customer_account') {
                Num::isNegative($amount) ? $add('liability', __('Customer advances'), Num::neg($amount), 5) : $add('asset', $category->label(), $amount, $category->sort);
            } elseif ($row->category === 'agent_account') {
                Num::isPositive($amount) ? $add('asset', __('Advances to agents'), $amount, 45) : $add('liability', $category->label(), Num::neg($amount), $category->sort);
            } elseif ($row->nature === 'asset') {
                $add('asset', $category->label(), $amount, $category->sort);
            } else {
                $add($row->nature, $category->label(), Num::neg($amount), $category->sort);
            }
        }
        $profit = Num::money($profit);
        if (! Num::isZero($profit)) {
            $add('equity', __('Profit or loss of this period'), $profit, 9999);
        }

        $sort = fn (array $list) => collect($list)->sortBy('sort')->values()->all();
        $total = fn (array $list) => Num::money(Num::sum(array_column($list, 'amount')));

        return [
            'assets' => $sort($sections['asset']), 'liabilities' => $sort($sections['liability']), 'equity' => $sort($sections['equity']),
            'total_assets' => $total($sections['asset']), 'total_liabilities' => $total($sections['liability']), 'total_equity' => $total($sections['equity']),
            'profit' => $profit,
        ];
    }

    /**
     * Income statement for a period: freight and other income, the costs of containers, the
     * office expenses, and the net profit.
     */
    public static function incomeStatement(array $branchIds, string $from, string $to): array
    {
        $rows = self::accountBalances($branchIds, $from, $to, ['income', 'expense']);
        $categories = AccountCategory::orderBy('sort')->get()->keyBy('id');
        $byCategory = $rows->groupBy('category_id')->map(fn ($set) => Num::money(Num::sum($set->pluck('amount'))));

        $income = [];
        $container = [];
        $office = [];
        foreach ($byCategory as $id => $amount) {
            $category = $categories[$id];
            if ($category->nature === 'income') {
                $income[] = ['label' => $category->label(), 'amount' => Num::neg($amount), 'sort' => $category->sort];
            } elseif ($category->is_container_cost) {
                $container[] = ['label' => $category->label(), 'amount' => $amount, 'sort' => $category->sort];
            } else {
                $office[] = ['label' => $category->label(), 'amount' => $amount, 'sort' => $category->sort];
            }
        }
        $sum = fn (array $list) => Num::money(Num::sum(array_column($list, 'amount')));
        $sort = fn (array $list) => collect($list)->sortBy('sort')->values()->all();
        $totalIncome = $sum($income);
        $totalContainer = $sum($container);
        $totalOffice = $sum($office);
        $gross = Num::money(Num::sub($totalIncome, $totalContainer));

        return [
            'income' => $sort($income), 'container' => $sort($container), 'office' => $sort($office),
            'total_income' => $totalIncome, 'total_container' => $totalContainer, 'gross' => $gross,
            'total_office' => $totalOffice, 'net' => Num::money(Num::sub($gross, $totalOffice)),
        ];
    }

    /**
     * Balances of every customer or agent: currency by currency and in USD.
     * $which: debtors (owe the company), creditors (the company owes them), all.
     */
    public static function balances(string $type, array $branchIds, string $which = 'all'): array
    {
        $category = $type === 'customer' ? 'customer_account' : 'agent_account';
        $accounts = Account::with(['currency', 'total'])->whereIn('branch_id', $branchIds)
            ->where('account_category_id', AccountCategory::byKey($category)->id)->where('system_key', 'like', $type.'.%')->get();

        $parties = ($type === 'customer' ? Customer::query() : Agent::query())->whereIn('id', $accounts->map(fn ($a) => (int) substr($a->system_key, strlen($type) + 1))->unique())->get()->keyBy('id');
        $rows = [];
        foreach ($accounts as $account) {
            $id = (int) substr($account->system_key, strlen($type) + 1);
            $own = Num::money($account->total?->balance ?? 0);
            $base = Num::money($account->total?->base_balance ?? 0);
            if (Num::isZero($own) && Num::isZero($base)) {
                continue;
            }
            $rows[$id] ??= ['party' => $parties[$id] ?? null, 'currencies' => [], 'base' => '0'];
            $code = $account->currency->code;
            $rows[$id]['currencies'][$code] = Num::money(Num::add($rows[$id]['currencies'][$code] ?? '0', $own));
            $rows[$id]['base'] = Num::money(Num::add($rows[$id]['base'], $base));
        }
        $rows = collect($rows)->filter(fn ($r) => $r['party'] !== null)
            ->filter(fn ($r) => match ($which) {
                'debtors' => Num::isPositive($r['base']),
                'creditors' => Num::isNegative($r['base']),
                default => ! Num::isZero($r['base']) || collect($r['currencies'])->contains(fn ($v) => ! Num::isZero($v)),
            })
            ->sortByDesc(fn ($r) => abs((float) $r['base']))->values();

        return [
            'rows' => $rows,
            'debit' => Num::money(Num::sum($rows->pluck('base')->filter(fn ($v) => Num::isPositive($v)))),
            'credit' => Num::money(Num::abs(Num::sum($rows->pluck('base')->filter(fn ($v) => Num::isNegative($v))))),
        ];
    }

    /** Office expenses and container costs of a period, category by category. */
    public static function expenses(array $branchIds, string $from, string $to): array
    {
        $office = Expense::with('category')->whereIn('branch_id', $branchIds)->whereNull('cancelled_at')
            ->whereDate('date', '>=', $from)->whereDate('date', '<=', $to)->get()
            ->groupBy('account_category_id')->map(fn ($set) => ['label' => $set->first()->category->label(), 'count' => $set->count(), 'amount' => Num::money(Num::sum($set->pluck('base_amount')))])->sortByDesc('amount')->values();
        $container = ContainerExpense::with('category')->whereIn('branch_id', $branchIds)->whereNull('cancelled_at')
            ->whereDate('date', '>=', $from)->whereDate('date', '<=', $to)->get()
            ->groupBy('account_category_id')->map(fn ($set) => ['label' => $set->first()->category->label(), 'count' => $set->count(), 'amount' => Num::money(Num::sum($set->pluck('base_amount'))),
                'by_agent' => Num::money(Num::sum($set->where('paid_by', 'agent')->pluck('base_amount')))])->sortByDesc('amount')->values();

        return [
            'office' => $office, 'container' => $container,
            'total_office' => Num::money(Num::sum($office->pluck('amount'))), 'total_container' => Num::money(Num::sum($container->pluck('amount'))),
        ];
    }

    /** GRNs of a period with their rent and what was handed over. */
    public static function grns(array $branchIds, string $from, string $to): Collection
    {
        return Grn::with(['customer', 'warehouse', 'lines', 'rentCurrency'])->whereIn('branch_id', $branchIds)
            ->whereDate('date', '>=', $from)->whereDate('date', '<=', $to)->orderByDesc('id')->limit(2000)->get();
    }
}
