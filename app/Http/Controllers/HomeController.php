<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Container;
use App\Models\ContainerItem;
use App\Models\Customer;
use App\Models\Expense;
use App\Models\Route;
use App\Models\Setting;
use App\Models\Warehouse;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Calculation\MathTrig\Exp;
use Spatie\Permission\Models\Role;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware(['role:admin|warehouse']);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Role::create(['name' => 'admin']);
        // Role::create(['name' => 'warehouse']);
        // Role::create(['name' => 'customer']);
        // Role::create(['name' => 'vendor']);

        $shippedContainers = Container::select(
            DB::raw('DATE_FORMAT(shipping_date, "%Y-%m") AS month'),
            DB::raw('COUNT(*) AS count')
        )
            ->whereNotNull('shipping_date')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Prepare the data for the chart
        $months = $shippedContainers->pluck('month')->map(function ($month) {
            return Carbon::createFromFormat('Y-m', $month)->format('M Y');
        })->toArray();

        $containerCounts = $shippedContainers->pluck('count')->toArray();

        $total_customers = Customer::where('type', 'customer')->count();
        $containers = Container::count();
        $sealed_containers = Container::where('status', 'Sealed')->count();
        $loading_containers = Container::where('status', 'Loading')->count();
        $total_agents = Customer::where('type', 'agent')->count();
        $expenses = Expense::sum('amount_usd');
        $chartData = Warehouse::leftJoin('containers', 'warehouses.id', '=', 'containers.warehouse_id')
            ->select('warehouses.name as warehouse', DB::raw('COUNT(containers.id) as container_count'))
            ->groupBy('warehouses.id')
            ->get();

        $warehouses = $chartData->pluck('warehouse')->toArray();
        $containerCountsW = $chartData->pluck('container_count')->toArray();


        return view('index', compact('warehouses', 'containerCountsW', 'months', 'containerCounts', 'total_customers', 'total_agents', 'expenses', 'containers', 'sealed_containers', 'loading_containers'));
    }

    public function getSafe()
    {
        $currencyTotals = DB::table('currencies')
        ->select(
            'currencies.name as currency_name',
            'currencies.symbol as currency_symbol',
            DB::raw('COALESCE(SUM(accounts.debit), 0) as total_debit'),
            DB::raw('COALESCE(SUM(accounts.credit), 0) as total_credit'),
            DB::raw('COALESCE(SUM(accounts.credit) - COALESCE(SUM(accounts.debit), 0), 0) as balance'),
            DB::raw('(COALESCE((SELECT SUM(amount) FROM custom_expense WHERE currencies.id = custom_expense.currency_id), 0)) as total_custom_expense'),
            DB::raw('(COALESCE((SELECT SUM(amount) FROM other_expense WHERE currencies.id = other_expense.currency_id), 0)) as total_other_expense')
        )
        ->leftJoin('accounts', function ($join) {
            $join->on('currencies.id', '=', 'accounts.currency_id');
        })
        ->groupBy('currencies.id', 'currencies.name', 'currencies.symbol')
        ->get();

        $balanceTotals = DB::table('currencies')
            ->select(
                'currencies.name as currency_name',
                'currencies.symbol as currency_symbol',
                DB::raw('COALESCE(SUM(accounts.debit), 0) as total_debit'),
                DB::raw('COALESCE(SUM(accounts.credit), 0) as total_credit'),
                DB::raw('COALESCE(SUM(accounts.credit) - COALESCE(SUM(accounts.debit), 0), 0) as balance'),
                DB::raw('(COALESCE(SUM(accounts.credit), 0) - COALESCE(SUM(accounts.debit), 0)) - COALESCE(SUM(CASE WHEN currencies.name = "USD" THEN expenses.amount_usd ELSE 0 END), 0) as adjusted_total_credit')
            )
            ->leftJoin('accounts', function ($join) {
                $join->on('currencies.id', '=', 'accounts.currency_id')
                    ->where('accounts.customer_id', '=', '0');
            })
            ->leftJoin('expenses', function ($join) {
                $join->on('currencies.id', '=', 'expenses.currency_id');
            })
            ->groupBy('currencies.id', 'currencies.name', 'currencies.symbol')
            ->get();

        $totalExpenses = Expense::sum('amount_usd');
        $transactions = Account::where('customer_id', '0')->orderBy('id', 'desc')->get();
        return view('safe', compact('currencyTotals', 'balanceTotals', 'totalExpenses', 'transactions'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    //    Profit & Loss
    public function profitLoss()
    {
        $results = ContainerItem::select('currency_id', DB::raw('SUM(total_rent) as total_rent_sum'))
            ->groupBy('currency_id')
            ->get();
        $expenses = DB::table('currencies')
            ->leftJoin('other_expense', 'currencies.id', '=', 'other_expense.currency_id')
            ->leftJoin('custom_expense', 'currencies.id', '=', 'custom_expense.currency_id')
            ->leftJoin('transport_expense', 'currencies.id', '=', 'transport_expense.currency_id')
            ->leftJoin('accounts', function ($join) {
                $join->on('currencies.id', '=', 'accounts.currency_id')
                    ->where('accounts.customer_id', '=', 0);
            })
            ->select('currencies.id', 'currencies.name', 'currencies.symbol', DB::raw('COALESCE(SUM(other_expense.amount), 0) + COALESCE(SUM(custom_expense.amount), 0) + COALESCE(SUM(transport_expense.amount), 0) AS total_amount'), DB::raw('SUM(accounts.credit) as total_credit'))
            ->groupBy('currencies.id', 'currencies.name', 'currencies.symbol')
            ->get();
        $payments = DB::table('currencies')
            ->leftJoin('accounts', 'accounts.currency_id', '=', 'currencies.id')
            ->where('accounts.customer_id', 0)
            ->select(
                'currencies.name AS currency_name',
                'currencies.symbol AS currency_symbol',
                DB::raw('SUM(COALESCE(accounts.debit, 0)) AS total_debit')
            )
            ->groupBy('currencies.name', 'currencies.symbol')
            ->get();

        return view('pnl', compact('results', 'expenses', 'payments'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
