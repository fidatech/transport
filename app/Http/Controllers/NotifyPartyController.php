<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNotifyPartyRequest;
use App\Http\Requests\UpdateNotifyPartyRequest;
use App\Models\NotifyParty;
use Illuminate\Http\Request;

class NotifyPartyController extends Controller
{
    public function __construct()
    {
        $this->middleware(['role:admin']);
    }

    public function index()
    {
        $notify_parties = NotifyParty::all();
        return view('notify-parties', compact('notify_parties'));
    }

    public function store(Request $request)
    {
        $notify_party = new NotifyParty();
        $notify_party['name'] = $request->name;
        $notify_party['address'] = $request->address;
        $notify_party['phone'] = $request->phone;
        $notify_party['postal_code'] = $request->postal_code;
        $notify_party['fax'] = $request->fax;
        $notify_party['ntn'] = $request->ntn;
        $notify_party['national_id'] = $request->national_id;
        $notify_party->save();
        return back()->with('success', 'Consignee added.');
    }

    public function view($id)
    {
        //
    }

    public function update(Request $request, $id)
    {
        $notify_party['name'] = $request->name;
        $notify_party['address'] = $request->address;
        $notify_party['phone'] = $request->phone;
        $notify_party['postal_code'] = $request->postal_code;
        $notify_party['fax'] = $request->fax;
        $notify_party['ntn'] = $request->ntn;
        $notify_party['national_id'] = $request->national_id;
        NotifyParty::find($id)->update($notify_party);
        return back()->with('success', 'Consignee updated.');
    }

    public function destroy($id)
    {
        NotifyParty::find($id)->delete();
        return back()->with('error', 'Consignee deleted.');
    }
}
