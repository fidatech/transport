<?php

namespace App\Http\Controllers;

use App\Models\Currency;
use Illuminate\Http\Request;

class CurrenciesController extends Controller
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
        $currencies = Currency::all();
        return view('configuration.currencies', compact('currencies'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $input = new Currency();
        $input['name'] = $request->name;
        $input['rate'] = $request->rate;
        $input['symbol'] = $request->symbol;
        $input->save();

        return back()->with('success', 'Currency added.');
    }

    public function update(Request $request, $id)
    {
        $input = $request->all();
        Currency::find($id)->update($input);
        return back()->with('success', 'Currency updated.');
    }

    public function destroy($id)
    {
        Currency::find($id)->delete();
        return back()->with('error', 'Currency deleted.');
    }
}
