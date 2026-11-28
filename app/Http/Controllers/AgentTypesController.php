<?php

namespace App\Http\Controllers;

use App\Models\AgentType;
use Illuminate\Http\Request;

class AgentTypesController extends Controller
{
    public function __construct()
    {
        $this->middleware(['role:admin']);
    }
    
    public function store(Request $request)
    {
        $input = new AgentType();
        $input['agent_type'] = $request->agent_type;
        $input->save();

        return back()->with('success', 'Agent Type added.');
    }

    public function update(Request $request, $id)
    {
        $input = $request->all();
        AgentType::find($id)->update($input);
        return back()->with('success', 'Agent Typey updated.');
    }

    public function destroy($id)
    {
        AgentType::find($id)->delete();
        return back()->with('error', 'Agent Type deleted.');
    }
}
