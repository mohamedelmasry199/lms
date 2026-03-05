<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{PdfMaterial, Lesson, Batch};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MaterialController extends Controller
{
    public function index()
    {
        $materials = PdfMaterial::with('lesson.batch')->latest()->paginate(20);
        return view('admin.materials.index', compact('materials'));
    }

    public function create()
    {
        $lessons = Lesson::where('is_published', true)->get();
        return view('admin.materials.create', compact('lessons'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:200',
            'description' => 'nullable|string',
            'lesson_id'   => 'nullable|exists:lessons,id',
            'file'        => 'required|file|mimes:pdf|max:10240',
            'is_public'   => 'nullable|boolean',
        ]);

        $path = $request->file('file')->store('materials', 'public');

        PdfMaterial::create([
            'title'       => $validated['title'],
            'description' => $validated['description'] ?? null,
            'lesson_id'   => $validated['lesson_id'] ?? null,
            'teacher_id'  => auth()->id(),
            'file_path'   => $path,
            'is_public'   => $validated['is_public'] ?? false,
        ]);

        return redirect()->route('admin.materials.index')->with('success', 'تم رفع الملف');
    }

    public function show(PdfMaterial $material)
    {
        $material->load('lesson.batch');
        return view('admin.materials.show', compact('material'));
    }

    public function edit(PdfMaterial $material)
    {
        $lessons = Lesson::where('is_published', true)->get();
        return view('admin.materials.edit', compact('material', 'lessons'));
    }

    public function update(Request $request, PdfMaterial $material)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:200',
            'description' => 'nullable|string',
            'lesson_id'   => 'nullable|exists:lessons,id',
            'file'        => 'nullable|file|mimes:pdf|max:10240',
            'is_public'   => 'nullable|boolean',
        ]);

        // Handle file update if new file is uploaded
        if ($request->hasFile('file')) {
            // Delete old file
            if ($material->file_path) {
                Storage::disk('public')->delete($material->file_path);
            }
            // Store new file
            $validated['file_path'] = $request->file('file')->store('materials', 'public');
        }

        $material->update($validated);

        return redirect()->route('admin.materials.show', $material)->with('success', 'تم التحديث');
    }

    public function destroy(PdfMaterial $material)
    {
        \Storage::disk('public')->delete($material->file_path);
        $material->delete();
        return redirect()->route('admin.materials.index')->with('success', 'تم الحذف');
    }
}
