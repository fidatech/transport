<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\WarehouseUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Auth;

class UsersController extends Controller
{
    public function __construct()
    {
        $this->middleware(['role:admin|superadmin']);
    }

    public function index()
    {
        $auth_role = auth()->user()->role;
        $auth_company = auth()->user()->company_id;

        $users = User::select('*')
            ->where('role', '!=', 'customer')->get();

        $warehouses = Warehouse::all();
        $roles = Role::all();

        //Count Warehouses for Each Company
        $count_warehouse = User::selectRaw('count(id) as count')->where('role', 'warehouse')->first();
        $company_warehouse = $count_warehouse->count;

        return view('configuration.users', compact('users', 'warehouses', 'company_warehouse', 'roles'));
    }

    public function store(Request $request)
    {
        $data = new User();
        $data['name'] = $request->name;
        $data['code_number'] = $request->code_number;
        $data['email'] = $request->email;
        $data['password'] = Hash::make($request->password);
        $data['whatsapp'] = $request->whatsapp;
        $data['phone'] = $request->phone;
        $data['role'] = $request->role;
        $data['address'] = $request->address;
        $data['company_id'] = auth()->user()->company_id;
        $data->save();

        $warehouse = new WarehouseUser();
        $warehouse['warehouse_id'] = $request->warehouse_id;
        $warehouse['user_id'] = $data->id;
        $warehouse->save();

        $data->assignRole('warehouse');

        if ($data) {
            $data->assignRole('warehouse');
            return back()->with('success', 'Warehouse user added.');
        }
    }

    public function changePassword(Request $request)
    {
        // Validate the input
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|confirmed|different:current_password',
        ]);

        // Retrieve the authenticated user instance
        $user = User::find(auth()->user()->id);

        // Update the user's password
        $user->update([
            'password' => bcrypt($request->new_password)
        ]);

        // Return a success response
        return response()->json([
            'success' => true,
            'message' => 'Password changed successfully.',
        ]);
    }


    public function update(Request $request, $id)
    {
        $input = $request->all();
        User::find($id)->update($input);
        return back()->with('info', 'User updated');
    }

    public function destroy($id)
    {
        User::find($id)->delete();
        return back()->with('error', 'User deleted.');
    }
}
