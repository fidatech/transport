<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Agent;
use App\Models\AgentType;
use App\Models\ContainerExpense;
use App\Models\Currency;
use App\Models\Customer;
use App\Models\Transaction;
use App\Models\TransportExpense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SarafController extends Controller
{
    public function __construct()
    {
        $this->middleware(['role:admin']);
    }

    public function index()
    {
        $agents = Customer::where('type', 'saraf')->get();
        $currencies = Currency::all();
        $agent_types = AgentType::all();
        return view('saraf', compact('agents', 'currencies', 'agent_types'));
    }

    public function store(Request $request)
    {
        $customer = new Customer();
        $customer['category_id'] = '3';
        $customer['name'] = $request->name;
        $customer['city'] = $request->location;
        $customer['whatsapp'] = $request->whatsapp;
        $customer['phone'] = $request->phone;
        $customer['type'] = 'saraf';
        $customer->save();
        return back()->with('success', 'Saraf added.');
    }

    public function view($id)
    {
        $agent = Customer::find($id);
        $currencies = Currency::all();
        $currencyTotals = DB::table('currencies')
            ->select(
                'currencies.name as currency_name',
                'currencies.symbol as currency_symbol',
                DB::raw('COALESCE(SUM(accounts.debit), 0) as total_debit'),
                DB::raw('COALESCE(SUM(accounts.credit), 0) as total_credit')
            )
            ->leftJoin('accounts', function ($join) use ($id) {
                $join->on('currencies.id', '=', 'accounts.currency_id')
                    ->where('accounts.customer_id', '=', $id);
            })
            ->groupBy('currencies.id', 'currencies.name', 'currencies.symbol')
            ->get();
        $balanceTotals = DB::table('currencies')
            ->select(
                'currencies.name as currency_name',
                'currencies.symbol as currency_symbol',
                DB::raw('COALESCE(SUM(accounts.debit), 0) as total_debit'),
                DB::raw('COALESCE(SUM(accounts.credit), 0) as total_credit')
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
        $transactions = Account::where('customer_id',$id)->get();
        return view('view-saraf', compact('agent', 'transactions','currencies','id','currencyTotals','balanceTotals','currencyTotals'));
    }

    public function update(Request $request, $id)
    {
        $customer['name'] = $request->name;
        $customer['city'] = $request->location;
        $customer['whatsapp'] = $request->whatsapp;
        $customer['phone'] = $request->phone;
        Customer::find($id)->update($customer);
        return back()->with('success', 'Saraf updated.');
    }

    public function destroy($id)
    {
        Customer::find($id)->delete();
        return back()->with('error', 'Saraf deleted.');
    }
}
