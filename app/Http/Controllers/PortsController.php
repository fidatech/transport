<?php

namespace App\Http\Controllers;

use App\Models\Port;
use Illuminate\Http\Request;

class PortsController extends Controller
{
    public function __construct()
    {
        $this->middleware(['role:admin']);
    }

    public function store(Request $request)
    {
        $input = new Port();
        $input['port_name'] = $request->port_name;
        $input->save();

        return back()->with('success', 'Port added.');
    }


    public function update(Request $request, $id)
    {
        $input['port_name'] = $request->port_name;
        Port::find($id)->update($input);
        return back()->with('success', 'Port name updated.');
    }

    public function destroy($id)
    {
        Port::find($id)->delete();
        return back()->with('error', 'Port deleted.');
    }
}
