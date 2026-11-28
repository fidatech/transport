<?php

namespace App\Http\Controllers;

use App\Models\Route;
use Illuminate\Http\Request;

class RoutesController extends Controller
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
        $routes = Route::all();

        return view('routes', compact('routes'));
    }

    public function store(Request $request)
    {
        $input = new Route();
        $input['route_from'] = $request->route_from;
        $input['route_to'] = $request->route_to;
        $input->save();
        return back()->with('success', 'Route added.');
    }

    public function update(Request $request, $id)
    {
        $input = $request->all();
        Route::find($id)->update($input);
        return back()->with('success', 'Route updated.');
    }

    public function destroy($id)
    {
        Route::find($id)->delete();
        return back()->with('error', 'Route deleted.');
    }
}
