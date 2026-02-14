<?php

namespace App\Http\Controllers;

use App\Models\Tenant\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Auth;


class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
    
        $users = User::query()
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
            })
            ->get(); 
    
        return view('users.index', compact('users', 'search'));
    }
    

    public function create()
    {
        $roles = Role::all();
        $tenants=Tenant::all();
        return view('users.create', compact('roles','tenants'));
    }

    public function store(Request $request)
    {
        //   dd($request);
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'tenant_id'=>$request->tenant_id,
            'role'=>$request->role
        ]);
        $user->roles()->attach($request->input('role')); // Assuming you're using Spatie's roles package

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $roles = Role::all();
        $tenants=Tenant::all();
        return view('users.edit', compact('user', 'roles','tenants'));
    }

    public function update(Request $request, $id)
    {
        // Validate the updated data
        // $request->validate([
        //     'name' => 'required|string|max:255',
        //     'email' => 'required|string|email|max:255|unique:users,email,' . $id,
        //     'role' => 'required|exists:roles,name',
        // ]);
      

        $user = User::findOrFail($id);
        $user->name = $request->name;
        $user->email = $request->email;
        $request->tenant_id ? $user->tenant_id = $request->tenant_id  : '';
        // Update password if it's provided
        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }
       

        // dd($request);
         $user->roles()->sync($request->input('role'));
        $user->save();
        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }


}
