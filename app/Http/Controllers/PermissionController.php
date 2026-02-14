<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    public function index(Request $request)
{
    $search = $request->input('search');

    $permissions = Permission::query()
        ->when($search, function ($query) use ($search) {
            $query->where('name', 'like', "%{$search}%");
        })
        ->get();

    $roles = Role::query()
        ->when($search, function ($query) use ($search) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhereHas('permissions', function ($query) use ($search) {
                      $query->where('name', 'like', "%{$search}%");
                  });
        })
        ->with('permissions') 
        ->get();

    return view('role-permission.permission.index', compact('permissions', 'roles', 'search'));
}


    // Show the form for creating a new permission
    public function create()
    {
        return view('role-permission.permission.create'); // No need to fetch permissions here
    }

    // Store a new permission
    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255|unique:permissions,name']);
        
        Permission::create(['name' => $request->name]);

        return redirect()->route('permissions.index')->with('success', 'Permission created successfully.');
    }

    // Show the form for editing a permission
    public function edit($id)
    {
        $permission = Permission::findOrFail($id);
        return view('role-permission.permission.edit', compact('permission'));
    }

    // Update a permission
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name,' . $id,
        ]);

        $permission = Permission::findOrFail($id);
        $permission->name = $request->name;
        $permission->save();

        return redirect()->route('permissions.index')->with('success', 'Permission updated successfully.');
    }

    // Delete a permission
    public function destroy($id)
    {
        $permission = Permission::findOrFail($id);
        $permission->delete();

        return redirect()->route('permissions.index')->with('success', 'Permission deleted successfully.');
    }

    // Display all roles with permissions
    public function rolesIndex()
    {
        $roles = Role::with('permissions')->get(); // Get roles with their permissions
        return view('role-permission.role.index', compact('roles'));
    }

    // Show the form for creating a new role
    public function rolesCreate()
    {
        $permissions = Permission::all(); // Retrieve all permissions
        return view('role-permission.role.create', compact('permissions'));
    }

    // Store a new role
    public function rolesStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
            'permissions' => 'array',
        ]);

        $role = Role::create(['name' => $request->name]);

        if ($request->permissions) {
            $role->givePermissionTo($request->permissions);
        }

        return redirect()->route('roles.index')->with('success', 'Role created successfully.');
    }
}
