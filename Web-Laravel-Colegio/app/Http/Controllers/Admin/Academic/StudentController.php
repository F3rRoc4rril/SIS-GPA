<?php

namespace App\Http\Controllers\Admin\Academic;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Student;
use App\Models\ParentProfile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with(['user', 'parentProfile.user'])->paginate(10);
        return view('panel.academic.students.index', compact('students'));
    }

    public function create()
    {
        $parents = ParentProfile::with('user')->get();
        return view('panel.academic.students.create', compact('parents'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'enrollment_code' => 'required|string|unique:students',
            'birth_date' => 'nullable|date',
            'parent_profile_id' => 'nullable|exists:parent_profiles,id',
            'status' => 'required|in:active,transferred,graduated,suspended',
        ]);

        DB::transaction(function () use ($request) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            $user->assignRole('Alumno');

            Student::create([
                'user_id' => $user->id,
                'parent_profile_id' => $request->parent_profile_id,
                'enrollment_code' => $request->enrollment_code,
                'birth_date' => $request->birth_date,
                'status' => $request->status,
            ]);
        });

        return redirect()->route('admin.academic.students.index')->with('success', 'Alumno creado con éxito');
    }

    public function edit(Student $student)
    {
        $parents = ParentProfile::with('user')->get();
        return view('panel.academic.students.edit', compact('student', 'parents'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $student->user_id,
            'enrollment_code' => 'required|string|unique:students,enrollment_code,' . $student->id,
            'birth_date' => 'nullable|date',
            'parent_profile_id' => 'nullable|exists:parent_profiles,id',
            'status' => 'required|in:active,transferred,graduated,suspended',
        ]);

        DB::transaction(function () use ($request, $student) {
            $student->user->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);

            if ($request->filled('password')) {
                $student->user->update(['password' => Hash::make($request->password)]);
            }

            $student->update([
                'parent_profile_id' => $request->parent_profile_id,
                'enrollment_code' => $request->enrollment_code,
                'birth_date' => $request->birth_date,
                'status' => $request->status,
            ]);
        });

        return redirect()->route('admin.academic.students.index')->with('success', 'Alumno actualizado con éxito');
    }

    public function destroy(Student $student)
    {
        DB::transaction(function () use ($student) {
            $user = $student->user;
            $student->delete();
            $user->delete();
        });

        return redirect()->route('admin.academic.students.index')->with('success', 'Alumno eliminado con éxito');
    }
}
