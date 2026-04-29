<?php

namespace App\Http\Controllers\Admin\Security;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::with('permissions')->paginate(10);
        return view('panel.security.roles.index', compact('roles'));
    }

    public function create()
    {
        $permissions = Permission::all();
        return view('panel.security.roles.create', compact('permissions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:roles',
            'permissions' => 'array'
        ]);

        $role = Role::create(['name' => $request->name]);

        if ($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        }

        return redirect()->route('admin.security.roles.index')->with('success', 'Rol creado con éxito');
    }

    public function edit(Role $role)
    {
        $permissions = Permission::all();
        return view('panel.security.roles.edit', compact('role', 'permissions'));
    }

    public function update(Request $request, Role $role)
    {
        if ($role->name === 'Administrador' && $request->name !== 'Administrador') {
            return redirect()->route('admin.security.roles.index')->with('error', 'El rol de Administrador no puede ser modificado de nombre.');
        }

        $request->validate([
            'name' => 'required|string|unique:roles,name,' . $role->id,
            'permissions' => 'array'
        ]);

        $role->update(['name' => $request->name]);

        if ($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        } else {
            $role->syncPermissions([]);
        }

        return redirect()->route('admin.security.roles.index')->with('success', 'Rol actualizado con éxito');
    }

    public function destroy(Role $role)
    {
        if ($role->name === 'Administrador') {
            return redirect()->route('admin.security.roles.index')->with('error', 'El rol de Administrador no puede ser eliminado.');
        }

        $role->delete();
        return redirect()->route('admin.security.roles.index')->with('success', 'Rol eliminado con éxito');
    }
}
