<?php

namespace App\Http\Controllers;

use App\Models\Container;
use App\Models\Currency;
use App\Models\ExtraExpense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExtraExpenseController extends Controller
{
    public function __construct()
    {
        $this->middleware(['role:admin']);
}

public function index($id)
{
$auth_role = auth()->user()->role;
$currency_id = Container::select("*")->where('id',$id)->first();
if($auth_role == 'superadmin'){
$expenses = ExtraExpense::all();

$total_expense = ExtraExpense::select("amount", DB::raw('SUM(amount) as total'))
->groupBy("container_id")
->having('total', '>', 0)
->where('container_id', $id)
->first();

}else{
$expenses = ExtraExpense::select('*')
->where('container_id', $id)
->get();

$total_expense = ExtraExpense::select("amount", DB::raw('SUM(amount) as total'))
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
return view('container_expense.extra', compact('container', 'expenses', 'total_expense', 'currency_id'));
}
}

public function store(Request $request)
{
$input = $request->all();
ExtraExpense::create($input);
return back()->with('success', 'Other Expense added.');
}

public function update(Request $request, $id)
{
$input = $request->all();
ExtraExpense::find($id)->update($input);
return back()->with('success', 'Other Expense updated.');
}

public function destroy($id)
{
ExtraExpense::find($id)->delete();
return back()->with('error', 'Other Expense deleted.');
}
}
