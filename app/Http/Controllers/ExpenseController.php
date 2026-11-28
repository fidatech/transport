<?php

namespace App\Http\Controllers;

use App\Models\Currency;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Account;
class ExpenseController extends Controller
{
    public function __construct()
    {
        $this->middleware(['role:admin']);
    }

    public function index()
    {
        $expense_categories = ExpenseCategory::all();
        $expenses = Expense::select('expenses.*', 'expenses.id as expense_id', 'expense_categories.*'
            ,DB::raw('SUM(expenses.amount_usd) as total_amount'),DB::raw('SUM(expenses.amount_afn) as total_afn'))
            ->join('expense_categories', 'expense_categories.id', 'expenses.expense_category')
            ->groupBy('expenses.expense_category')
            ->get();

        $total_expense = Expense::select("amount_usd", DB::raw('SUM(amount_usd) as total'))
            ->first();

        $currencies = Currency::all();
        return view('expense.index', compact('expense_categories', 'expenses', 'total_expense', 'currencies'));
    }
    public function viewExpense($id)
    {
        $expense_categories = ExpenseCategory::all();
        $expenses = Expense::select('expenses.*', 'expenses.id as expense_id', 'expense_categories.*')
            ->join('expense_categories', 'expense_categories.id', 'expenses.expense_category')
            ->where('expenses.expense_category',$id)
            ->get();

        $total_expense = Expense::select("amount_usd", DB::raw('SUM(amount_usd) as total'))
            ->where('expenses.expense_category',$id)
            ->first();

        $currencies = Currency::all();
        return view('expense.view-expenses', compact('expense_categories', 'expenses', 'total_expense', 'currencies'));
    }


    public function store(Request $request)
    {
        $input = $request->all();
        $last_id = Expense::create($input);

        $id = $last_id->id;

        $date = Carbon::today();
        $amount = $request->amount_afn;
        $currency = $request->currency_id;
        $description = $request->description;

        $table_id = $id;
        $uniqueId = strtoupper(Str::random(10));

        //Credit

        $account = new Account();
        $account['date'] = $date;
        $account['debit'] = 0;
        $account['credit'] = $amount;
        $account['currency_id'] = $currency;
        $account['description'] = $description;
        $account['status'] = 'credit';
        $account['table_name'] = 'expense';
        $account['table_id'] = $table_id;
        $account['customer_id'] = 0;
        $account['code'] = $uniqueId;
        $account->save();
        return back()->with('success', 'Expense added.');
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        Expense::find($id)->delete();
        Account::where('table_id',$id)->where('table_name','expense')->delete();
        return back()->with('error', 'Expense deleted.');
    }
}
