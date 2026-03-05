<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = User::where('role', 'teacher')->latest()->paginate(20);
        return view('admin.teachers.index', compact('teachers'));
    }

    public function create()
    {
        return view('admin.teachers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:100',
            'phone'    => 'required|string|unique:users,phone',
            'email'    => 'nullable|email|unique:users,email',
            'password' => 'required|min:8',
        ]);

        User::create([
            'name'     => $validated['name'],
            'phone'    => $validated['phone'],
            'email'    => $validated['email'],
            'password' => \Hash::make($validated['password']),
            'role'     => 'teacher',
        ]);

        return redirect()->route('admin.teachers.index')->with('success', 'تم إضافة المدرس بنجاح');
    }

    public function show(User $teacher)
    {
        return view('admin.teachers.show', compact('teacher'));
    }

    public function edit(User $teacher)
    {
        return view('admin.teachers.edit', compact('teacher'));
    }

    public function update(Request $request, User $teacher)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:100',
            'phone' => 'required|string|unique:users,phone,'.$teacher->id,
            'email' => 'nullable|email|unique:users,email,'.$teacher->id,
        ]);

        $teacher->update($validated);

        return redirect()->route('admin.teachers.show', $teacher)->with('success', 'تم التحديث');
    }

    public function destroy(User $teacher)
    {
        $teacher->delete();
        return redirect()->route('admin.teachers.index')->with('success', 'تم الحذف');
    }
}
