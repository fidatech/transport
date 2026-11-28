<?php

namespace App\Http\Controllers;

use App\Models\Custom;
use Illuminate\Http\Request;

class CustomsController extends Controller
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
        $customs = Custom::all();
        return view('configuration.customs', compact('customs'));
    }

    public function store(Request $request)
    {
        $input = $request->all();
        $input['custom_en'] = $request->input('custom_en');
        $input['custom_pa'] = $request->input('custom_pa') ?? $request->input('custom_en');
        $input['custom_da'] = $request->input('custom_da') ?? $request->input('custom_en');
        Custom::create($input);
        return back()->with('success', 'Custom added');
    }

    public function update(Request $request, $id)
    {
        $input = $request->all();
        Custom::find($id)->update($input);
        return back()->with('info', 'Custom updated.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Custom::find($id)->delete();
        return back()->with('error', 'Custom deleted.');
    }
}
