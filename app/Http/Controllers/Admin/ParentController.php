<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{User, ExamAttempt};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ParentController extends Controller
{
    public function index()
    {
        $parents = User::where('role', 'parent')->with('children')->latest()->paginate(20);
        return view('admin.parents.index', compact('parents'));
    }

    public function create()
    {
        $students = User::where('role', 'student')->get();
        return view('admin.parents.create', compact('students'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:100',
            'phone'    => 'required|string|unique:users,phone',
            'email'    => 'nullable|email|unique:users,email',
            'password' => 'required|min:8',
            'children' => 'nullable|array',
        ]);

        $parent = User::create([
            'name'     => $validated['name'],
            'phone'    => $validated['phone'],
            'email'    => $validated['email'],
            'password' => \Hash::make($validated['password']),
            'role'     => 'parent',
        ]);

        if (!empty($validated['children'])) {
            $parent->children()->attach($validated['children']);
        }

        return redirect()->route('admin.parents.index')->with('success', 'تم إضافة ولي الأمر بنجاح');
    }

    public function show(User $parent)
    {
        $parent->load('children.profile.batch', 'children.examAttempts');
        return view('admin.parents.show', compact('parent'));
    }

    public function edit(User $parent)
    {
        $students = User::where('role', 'student')->get();
        return view('admin.parents.edit', compact('parent', 'students'));
    }

    public function update(Request $request, User $parent)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:100',
            'phone'    => 'required|string|unique:users,phone,'.$parent->id,
            'email'    => 'nullable|email|unique:users,email,'.$parent->id,
            'children' => 'nullable|array',
        ]);

        $parent->update([
            'name'  => $validated['name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
        ]);

        if (isset($validated['children'])) {
            $parent->children()->sync($validated['children']);
        }

        return redirect()->route('admin.parents.show', $parent)->with('success', 'تم تحديث البيانات');
    }

    public function destroy(User $parent)
    {
        $parent->delete();
        return redirect()->route('admin.parents.index')->with('success', 'تم الحذف');
    }
}
