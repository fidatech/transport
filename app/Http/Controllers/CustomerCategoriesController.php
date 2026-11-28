<?php

namespace App\Http\Controllers;

use App\Models\CustomerCategory;
use Illuminate\Http\Request;

class CustomerCategoriesController extends Controller
{
    public function __construct()
    {
        $this->middleware(['role:admin']);
    }

    public function index()
    {
        $customer_categories = CustomerCategory::all();
        return view('customer-categories', compact('customer_categories'));
    }

    public function store(Request $request)
    {
        $input = new CustomerCategory();
        $input['category_name'] = $request->category_name;
        $input['description'] = $request->description;
        $input->save();

        return back()->with('success', 'Customer Category added.');
    }


    public function update(Request $request, $id)
    {
        $input['category_name'] = $request->category_name;
        $input['description'] = $request->description;
        CustomerCategory::find($id)->update($input);
        return back()->with('success', 'Customer Category updated.');
    }

    public function destroy($id)
    {
        CustomerCategory::find($id)->delete();
        return back()->with('error', 'Customer Category deleted.');
    }
}
