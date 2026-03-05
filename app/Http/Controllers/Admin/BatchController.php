<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Batch, Lesson};
use Illuminate\Http\Request;

class BatchController extends Controller
{
    public function index()
    {
        $batches = Batch::withCount(['students', 'lessons'])->latest()->get();
        return view('admin.batches.index', compact('batches'));
    }

    public function create()
    {
        return view('admin.batches.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100',
            'grade'       => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        Batch::create($validated);

        return redirect()->route('admin.batches.index')->with('success', 'تم إضافة الدفعة بنجاح');
    }

    public function show(Batch $batch)
    {
        $batch->load('students.profile');
        return view('admin.batches.show', compact('batch'));
    }

    public function edit(Batch $batch)
    {
        return view('admin.batches.edit', compact('batch'));
    }

    public function update(Request $request, Batch $batch)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100',
            'grade'       => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $batch->update($validated);

        return redirect()->route('admin.batches.show', $batch)->with('success', 'تم التحديث');
    }

    public function destroy(Batch $batch)
    {
        $batch->delete();
        return redirect()->route('admin.batches.index')->with('success', 'تم الحذف');
    }
}
