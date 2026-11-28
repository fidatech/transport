<?php

namespace App\Http\Controllers;

use App\Models\Container;
use App\Models\Currency;
use App\Models\Customer;
use App\Models\OtherExpense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OtherExpenseController extends Controller
{
    public function __construct()
    {
        $this->middleware(['role:admin']);
    }

    public function index($id)
    {
        $auth_role = auth()->user()->role;
        $currency_id = Container::select("*")->where('id',$id)->first();
        $agents = Customer::where('type', 'agent')->get();
        if($auth_role == 'superadmin'){
            $expenses = OtherExpense::all();

            $total_expense = OtherExpense::select("amount", DB::raw('SUM(amount) as total'))
            ->groupBy("container_id")
            ->having('total', '>', 0)
            ->where('container_id', $id)
            ->first();

        }else{
            $expenses = OtherExpense::select('*')
            ->where('container_id', $id)
            ->get();

            $total_expense = OtherExpense::select("amount", DB::raw('SUM(amount) as total'))
            ->groupBy("container_id")
            ->having('total', '>', 0)
            ->where('container_id', $id)
            ->first();
        }

        $currencies = Currency::all();
        $getContainerNumber = Container::find($id);
        $container = $getContainerNumber;

        if($container == null)
        {
            return view('containers.404', compact('container'));
        }else {
            return view('container_expense.other', compact('container', 'expenses', 'total_expense', 'currency_id', 'agents'));
        }
    }

    public function store(Request $request)
    {
        $input = $request->all();
        OtherExpense::create($input);
        return back()->with('success', 'Other Expense added.');
    }

    public function update(Request $request, $id)
    {
        $input = $request->all();
        OtherExpense::find($id)->update($input);
        return back()->with('success', 'Other Expense updated.');
    }

    public function destroy($id)
    {
        OtherExpense::find($id)->delete();
        return back()->with('error', 'Other Expense deleted.');
    }
}
