<?php

namespace App\Http\Controllers\Admin\Academic;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\ParentProfile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ParentController extends Controller
{
    public function index()
    {
        $parents = ParentProfile::with('user')->paginate(10);
        return view('panel.academic.parents.index', compact('parents'));
    }

    public function create()
    {
        return view('panel.academic.parents.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'relationship' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($request) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            $user->assignRole('Apoderado');

            ParentProfile::create([
                'user_id' => $user->id,
                'phone' => $request->phone,
                'address' => $request->address,
                'relationship' => $request->relationship,
            ]);
        });

        return redirect()->route('admin.academic.parents.index')->with('success', 'Apoderado creado con éxito');
    }

    public function edit(ParentProfile $parent)
    {
        return view('panel.academic.parents.edit', compact('parent'));
    }

    public function update(Request $request, ParentProfile $parent)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $parent->user_id,
            'phone' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'relationship' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($request, $parent) {
            $parent->user->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);

            if ($request->filled('password')) {
                $parent->user->update(['password' => Hash::make($request->password)]);
            }

            $parent->update([
                'phone' => $request->phone,
                'address' => $request->address,
                'relationship' => $request->relationship,
            ]);
        });

        return redirect()->route('admin.academic.parents.index')->with('success', 'Apoderado actualizado con éxito');
    }

    public function destroy(ParentProfile $parent)
    {
        DB::transaction(function () use ($parent) {
            $user = $parent->user;
            $parent->delete();
            $user->delete();
        });

        return redirect()->route('admin.academic.parents.index')->with('success', 'Apoderado eliminado con éxito');
    }
}
