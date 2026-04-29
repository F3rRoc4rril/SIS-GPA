<?php

namespace App\Http\Controllers\Admin\Academic;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Teacher;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::with('user')->paginate(10);
        return view('panel.academic.teachers.index', compact('teachers'));
    }

    public function create()
    {
        return view('panel.academic.teachers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'specialty' => 'nullable|string|max:255',
            'hire_date' => 'nullable|date',
        ]);

        DB::transaction(function () use ($request) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            $user->assignRole('Docente');

            Teacher::create([
                'user_id' => $user->id,
                'specialty' => $request->specialty,
                'hire_date' => $request->hire_date,
                'is_active' => $request->has('is_active'),
            ]);
        });

        return redirect()->route('admin.academic.teachers.index')->with('success', 'Docente creado con éxito');
    }

    public function edit(Teacher $teacher)
    {
        return view('panel.academic.teachers.edit', compact('teacher'));
    }

    public function update(Request $request, Teacher $teacher)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $teacher->user_id,
            'specialty' => 'nullable|string|max:255',
            'hire_date' => 'nullable|date',
        ]);

        DB::transaction(function () use ($request, $teacher) {
            $teacher->user->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);

            if ($request->filled('password')) {
                $teacher->user->update(['password' => Hash::make($request->password)]);
            }

            $teacher->update([
                'specialty' => $request->specialty,
                'hire_date' => $request->hire_date,
                'is_active' => $request->has('is_active'),
            ]);
        });

        return redirect()->route('admin.academic.teachers.index')->with('success', 'Docente actualizado con éxito');
    }

    public function destroy(Teacher $teacher)
    {
        DB::transaction(function () use ($teacher) {
            $user = $teacher->user;
            $teacher->delete();
            $user->delete();
        });

        return redirect()->route('admin.academic.teachers.index')->with('success', 'Docente eliminado con éxito');
    }
}
