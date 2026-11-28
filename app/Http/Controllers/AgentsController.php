<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Agent;
use App\Models\AgentType;
use App\Models\ContainerExpense;
use App\Models\Currency;
use App\Models\Customer;
use App\Models\TransportExpense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AgentsController extends Controller
{
    public function __construct()
    {
        $this->middleware(['role:admin']);
    }

    public function index()
    {
        $agents = Customer::where('type', 'agent')->get();
        $currencies = Currency::all();
        $agent_types = AgentType::all();
        return view('agents', compact('agents', 'currencies', 'agent_types'));
    }

    public function store(Request $request)
    {
        $customer = new Customer();
        $customer['agent_type'] = $request->agent_type;
        $customer['name'] = $request->name;
        $customer['address'] = $request->address;
        $customer['whatsapp'] = $request->whatsapp;
        $customer['type'] = 'agent';
        $customer->save();
        return back()->with('success', 'Agent added.');
    }

    public function view($id)
    {
        $agent = Customer::find($id);
        $result = DB::table('currencies')
            ->leftJoin(DB::raw('(SELECT currency_id, SUM(frieght) AS custom_expense_frieght FROM custom_expense WHERE agent = '.$id.' GROUP BY currency_id) AS custom_expense'), 'currencies.id', '=', 'custom_expense.currency_id')
            ->leftJoin(DB::raw('(SELECT currency_id, SUM(frieght) AS transport_expense_frieght FROM transport_expense WHERE agent = '.$id.' GROUP BY currency_id) AS transport_expense'), 'currencies.id', '=', 'transport_expense.currency_id')
            ->leftJoin('container_expenses', 'currencies.id', '=', 'container_expenses.currency_id')
            ->select(
                'currencies.id',
                'currencies.name',
                DB::raw('SUM(COALESCE(container_expenses.expense_amount, 0) + COALESCE(custom_expense.custom_expense_frieght, 0) + COALESCE(transport_expense.transport_expense_frieght, 0)) AS total_amount')
            )
            ->groupBy('currencies.id', 'currencies.name')
            ->get();
        $balances = Currency::leftJoin(DB::raw('(SELECT currency_id, SUM(debit) AS total_debit FROM accounts WHERE customer_id = ' . $id . ' GROUP BY currency_id) AS subquery'), 'currencies.id', '=', 'subquery.currency_id')
            ->leftJoin(DB::raw('(SELECT currency_id, SUM(frieght) AS custom_expense_frieght FROM custom_expense WHERE agent = ' . $id . ' GROUP BY currency_id) AS custom_expense'), 'currencies.id', '=', 'custom_expense.currency_id')
            ->leftJoin(DB::raw('(SELECT currency_id, SUM(frieght) AS transport_expense_frieght FROM transport_expense WHERE agent = ' . $id . ' GROUP BY currency_id) AS transport_expense'), 'currencies.id', '=', 'transport_expense.currency_id')
            ->leftJoin('container_expenses', 'currencies.id', '=', 'container_expenses.currency_id')
            ->select('currencies.id', 'currencies.name')
            ->selectRaw('COALESCE(subquery.total_debit, 0) - SUM(COALESCE(container_expenses.expense_amount, 0) + COALESCE(custom_expense.custom_expense_frieght, 0) + COALESCE(transport_expense.transport_expense_frieght, 0)) AS total_amount')
            ->groupBy('currencies.id', 'currencies.name', 'subquery.total_debit')
            ->get();

        $container_expenses = ContainerExpense::where('customer_id',$id)->sum('exchange_amount');
        $custom_expenses = TransportExpense::where('agent',$id)->sum('amount');
        $debits = DB::table('currencies')
            ->leftJoin('accounts', function ($join) use ($id) {
                $join->on('currencies.id', '=', 'accounts.currency_id')
                    ->where('accounts.customer_id', '=', $id);
            })
            ->select(
                'currencies.id',
                'currencies.name',
                DB::raw('SUM(accounts.debit) AS total_amount')
            )
            ->groupBy('currencies.id', 'currencies.name')
            ->get();
        $accounts = Account::where('customer_id', $id)->get();
        return view('view-agent', compact('agent','result', 'accounts','balances','container_expenses','custom_expenses','debits'));
    }

    public function update(Request $request, $id)
    {
        $customer['agent_type'] = $request->agent_type;
        $customer['name'] = $request->name;
        $customer['city'] = $request->location;
        $customer['whatsapp'] = $request->whatsapp;
        $customer['customer_code'] = $request->customer_code;
        Customer::find($id)->update($customer);
        return back()->with('success', 'Agent updated.');
    }

    public function destroy($id)
    {
        Customer::find($id)->delete();
        return back()->with('error', 'Agent deleted.');
    }
}
