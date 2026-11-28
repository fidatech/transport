<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\Container;
use App\Models\Currency;
use App\Models\Custom;
use App\Models\Customer;
use App\Models\CustomExpense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomExpenseController extends Controller
{
    public function __construct()
    {
        $this->middleware(['role:admin']);
    }

    public function index($id)
    {
        $auth_role = auth()->user()->role;
        $currencies = Currency::all();

        $agents = Customer::where('type', 'agent')->get();
        $customs = Custom::all();
        $expenses = CustomExpense::select('custom_expense.*')->where('custom_expense.container_id', $id)
        ->get();

        $total_expense = CustomExpense::select("amount", DB::raw('SUM(amount) as total'))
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
            return view('container_expense.custom', compact('agents', 'customs', 'container', 'expenses', 'total_expense', 'currencies'));
        }
    }

    public function store(Request $request)
    {
        $input = $request->all();
        CustomExpense::create($input);
        return back()->with('success', 'Custom Expense added.');
    }

    public function update(Request $request, $id)
    {
        $input = $request->all();
        CustomExpense::find($id)->update($input);
        return back()->with('success', 'Custom Expense Updated.');
    }

    public function destroy($id)
    {
        CustomExpense::find($id)->delete();
        return back()->with('error', 'Custom Expense deleted.');
    }
}
