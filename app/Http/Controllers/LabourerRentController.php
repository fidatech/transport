<?php

namespace App\Http\Controllers;

use App\Models\LabourerRent;
use Illuminate\Http\Request;

class LabourerRentController extends Controller
{
    public function __construct()
    {
        $this->middleware(['role:admin|warehouse']);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    public function store(Request $request)
    {
        $input = $request->all();
        $input['company_id'] = auth()->user()->company_id;
        LabourerRent::create($input);

        return back()->with('success', 'Labourer Rent added.');
    }


    public function update(Request $request, $id)
    {
        $input = $request->all();
        LabourerRent::find($id)->update($input);
        return back()->with('success', 'Rent Payment updated.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        LabourerRent::find($id)->delete();
        return back()->with('error', 'Rent Payment deleted.');
    }
}
