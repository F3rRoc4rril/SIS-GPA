<?php

namespace App\Http\Controllers\Admin\Security;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('roles')->paginate(10);
        return view('panel.security.users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::all();
        return view('panel.security.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|exists:roles,name'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        $user->assignRole($request->role);

        return redirect()->route('admin.security.users.index')->with('success', 'Usuario creado con éxito');
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        return view('panel.security.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        // El administrador no puede cambiarse su propio rol para no perder acceso
        if ($user->id === \Illuminate\Support\Facades\Auth::id() && $request->role !== 'Administrador') {
            return redirect()->route('admin.security.users.index')->with('error', 'No puedes quitarte el rol de Administrador a ti mismo.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'role' => 'required|exists:roles,name'
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        if ($request->filled('password')) {
            $user->update(['password' => bcrypt($request->password)]);
        }

        $user->syncRoles([$request->role]);

        return redirect()->route('admin.security.users.index')->with('success', 'Usuario actualizado con éxito');
    }

    public function destroy(User $user)
    {
        if ($user->id === \Illuminate\Support\Facades\Auth::id()) {
            return redirect()->route('admin.security.users.index')->with('error', 'No puedes eliminarte a ti mismo.');
        }
        
        $user->delete();
        return redirect()->route('admin.security.users.index')->with('success', 'Usuario eliminado con éxito');
    }
}
