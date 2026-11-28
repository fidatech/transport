<?php

namespace App\Http\Controllers;

use App\Models\Consignee;
use Illuminate\Http\Request;

class ConsigneeController extends Controller
{
    public function __construct()
    {
        $this->middleware(['role:admin']);
    }

    public function index()
    {
        $consignees = Consignee::all();
        return view('consignee', compact('consignees'));
    }

    public function store(Request $request)
    {
        $consignee = new Consignee();
        $consignee['name'] = $request->name;
        $consignee['address'] = $request->address;
        $consignee['phone'] = $request->phone;
        $consignee['postal_code'] = $request->postal_code;
        $consignee['fax'] = $request->fax;
        $consignee['ntn'] = $request->ntn;
        $consignee['national_id'] = $request->national_id;
        $consignee->save();
        return back()->with('success', 'Consignee added.');
    }

    public function view($id)
    {
        //
    }

    public function update(Request $request, $id)
    {
        $consignee['name'] = $request->name;
        $consignee['address'] = $request->address;
        $consignee['phone'] = $request->phone;
        $consignee['postal_code'] = $request->postal_code;
        $consignee['fax'] = $request->fax;
        $consignee['ntn'] = $request->ntn;
        $consignee['national_id'] = $request->national_id;
        Consignee::find($id)->update($consignee);
        return back()->with('success', 'Consignee updated.');
    }

    public function destroy($id)
    {
        Consignee::find($id)->delete();
        return back()->with('error', 'Consignee deleted.');
    }
}
