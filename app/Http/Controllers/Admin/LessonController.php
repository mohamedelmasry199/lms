<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Lesson, Batch};
use Illuminate\Http\Request;

class LessonController extends Controller
{
    public function index()
    {
        $lessons = Lesson::with('batch')->latest()->paginate(20);
        $batches = Batch::all();
        return view('admin.lessons.index', compact('lessons', 'batches'));
    }

    public function create()
    {
        $batches = Batch::all();
        return view('admin.lessons.create', compact('batches'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:200',
            'description' => 'nullable|string',
            'batch_id'    => 'required|exists:batches,id',
            'video_url'   => 'nullable|url',
            'duration'    => 'nullable|integer',
            'order'       => 'nullable|integer',
        ]);

        $lesson = Lesson::create(array_merge($validated, [
            'teacher_id' => auth()->id(),
            'is_published' => $request->input('action') === 'publish',
        ]));

        return redirect()->route('admin.lessons.index')->with('success', 'تم إضافة الدرس بنجاح');
    }

    public function show(Lesson $lesson)
    {
        return view('admin.lessons.show', compact('lesson'));
    }

    public function edit(Lesson $lesson)
    {
        $batches = Batch::all();
        return view('admin.lessons.edit', compact('lesson', 'batches'));
    }

    public function update(Request $request, Lesson $lesson)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:200',
            'description' => 'nullable|string',
            'batch_id'    => 'required|exists:batches,id',
            'video_url'   => 'nullable|url',
            'duration'    => 'nullable|integer',
            'order'       => 'nullable|integer',
        ]);

        $lesson->update($validated);

        return redirect()->route('admin.lessons.show', $lesson)->with('success', 'تم التحديث');
    }

    public function destroy(Lesson $lesson)
    {
        $lesson->delete();
        return redirect()->route('admin.lessons.index')->with('success', 'تم الحذف');
    }

    public function publish(Lesson $lesson)
    {
        $lesson->update(['is_published' => !$lesson->is_published]);
        return back()->with('success', 'تم تحديث حالة النشر');
    }
}
