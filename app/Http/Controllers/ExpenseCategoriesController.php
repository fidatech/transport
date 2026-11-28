<?php

namespace App\Http\Controllers;

use App\Models\ExpenseCategory;
use Illuminate\Http\Request;

class ExpenseCategoriesController extends Controller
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
    public function index()
    {
        $categories = ExpenseCategory::all();
        return view('expense-categories', compact('categories'));
    }

    public function store(Request $request)
    {
        $input = new ExpenseCategory();
        $input['description'] = $request->description;
        $input['name'] = $request->name;
        $input->save();

        return back()->with('success', 'Expense Category added.');
    }

    public function update(Request $request, $id)
    {
        $input = $request->all();
        ExpenseCategory::find($id)->update($input);
        return back()->with('success', 'Expense Category updated.');
    }

    public function destroy($id)
    {
        ExpenseCategory::find($id)->delete();
        return back()->with('error', 'Expense Category deleted.');
    }
}
