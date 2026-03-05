<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Homework, Lesson, Batch};
use Illuminate\Http\Request;

class HomeworkController extends Controller
{
    public function index()
    {
        $homeworks = Homework::with('lesson.batch')->withCount('submissions')->latest()->paginate(20);
        return view('admin.homeworks.index', compact('homeworks'));
    }

    public function create()
    {
        $lessons = Lesson::where('is_published', true)->get();
        return view('admin.homeworks.create', compact('lessons'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'lesson_id'   => 'required|exists:lessons,id',
            'title'       => 'required|string|max:200',
            'description' => 'nullable|string',
            'due_at'      => 'required|date',
        ]);

        Homework::create(array_merge($validated, ['teacher_id' => auth()->id()]));

        return redirect()->route('admin.homeworks.index')->with('success', 'تم إضافة الواجب');
    }

    public function show(Homework $homework)
    {
        $homework->load('submissions.student', 'lesson.batch');
        return view('admin.homeworks.show', compact('homework'));
    }

    public function edit(Homework $homework)
    {
        $lessons = Lesson::where('is_published', true)->get();
        return view('admin.homeworks.edit', compact('homework', 'lessons'));
    }

    public function update(Request $request, Homework $homework)
    {
        $validated = $request->validate([
            'lesson_id'   => 'required|exists:lessons,id',
            'title'       => 'required|string|max:200',
            'description' => 'nullable|string',
            'due_at'      => 'required|date',
        ]);

        $homework->update($validated);

        return redirect()->route('admin.homeworks.show', $homework)->with('success', 'تم التحديث');
    }

    public function destroy(Homework $homework)
    {
        $homework->delete();
        return redirect()->route('admin.homeworks.index')->with('success', 'تم الحذف');
    }

    public function submissions(Homework $homework)
    {
        $submissions = $homework->submissions()->with('student')->get();
        return view('admin.homeworks.submissions', compact('homework', 'submissions'));
    }
}
