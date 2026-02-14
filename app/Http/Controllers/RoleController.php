<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    
    public function create()
    {
        $permissions = Permission::all(); 
        return view('role-permission.role.create', compact('permissions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,id',
        ]);
    
        $role = Role::create(['name' => $request->name]);
    
        if ($request->permissions) {
            $role->permissions()->sync($request->permissions);
        }
    
        return redirect()->route('roles.index')->with('success', 'Role created successfully.');
    }
    
    public function edit($id)
{
    $role = Role::findOrFail($id); // Retrieve the role by ID
    $permissions = Permission::all(); // Retrieve all permissions
    $rolePermissions = $role->permissions->pluck('id')->toArray(); // Get the IDs of the role's permissions

    return view('role-permission.role.edit', compact('role', 'permissions', 'rolePermissions'));
}

public function update(Request $request, $id)
{
    // Validate the incoming request data
    // $request->validate([
    //     'name' => 'required|string|max:255',
    //     'permissions' => 'array',
    //     'permissions.*' => 'exists:permissions,id',
    // ]);

    // Find the role by ID
    $role = Role::findOrFail($id);

    // Update the role's name
    $role->name = $request->name;
    $role->save();

    // Sync the permissions
    if ($request->permissions) {
        $role->permissions()->sync($request->permissions);
    } else {
        $role->permissions()->sync([]); 
    }

    return redirect()->route('roles.index')->with('success', 'Role updated successfully.');
}

public function index(Request $request)
{
    $search = $request->input('search');

    $roles = Role::query()
        ->when($search, function ($query) use ($search) {
            $query->where('name', 'like', "%{$search}%");
        })
        ->with('permissions')
        ->get();

    return view('role-permission.role.index', compact('roles', 'search'));
}

    public function destroy($id)
    {
        $role = Role::findOrFail($id);
        $role->delete();

        return redirect()->route('permissions.index')->with('success', 'Role deleted successfully.');
    }

}
