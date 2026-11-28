<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\Container;
use App\Models\Currency;
use App\Models\Customer;
use App\Models\Route;
use App\Models\TransportExpense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransportExpenseController extends Controller
{
    public function __construct()
    {
        $this->middleware(['role:admin']);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($id)
    {
        $auth_role = auth()->user()->role;
        $currencies = Currency::all();

        $agents = Customer::where('type', 'agent')->get();
        $routes = Route::all();
        $expenses = TransportExpense::select('transport_expense.*')
        ->where('transport_expense.container_id', $id)
        ->get();

        $total_expense = TransportExpense::select("amount", DB::raw('SUM(amount) as total'))
        ->groupBy("container_id")
        ->having('total', '>', 0)
        ->where('container_id', $id)
        ->first();

        $getContainerNumber = Container::find($id);
        $container = $getContainerNumber;

        if($container == null)
        {
            return view('containers.404', compact('container'));
        }else {
            return view('container_expense.transport', compact('agents', 'routes', 'container', 'expenses', 'total_expense', 'currencies'));
        }
    }

    public function store(Request $request)
    {
        $input = $request->all();
        TransportExpense::create($input);
        return back()->with('success', 'Transport Expense added.');
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        TransportExpense::find($id)->delete();
        return back()->with('error', 'Transport Expense deleted.');
    }
}
