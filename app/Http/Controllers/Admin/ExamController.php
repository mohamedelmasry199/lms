<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Exam, Batch};
use Illuminate\Http\Request;

class ExamController extends Controller
{
    public function index()
    {
        $exams = Exam::with('batch', 'teacher')
            ->withCount('questions', 'attempts')
            ->latest()
            ->paginate(20);

        return view('admin.exams.index', compact('exams'));
    }

    public function create()
    {
        $batches = Batch::all();
        return view('admin.exams.create', compact('batches'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'            => 'required|string|max:200',
            'description'      => 'nullable|string',
            'batch_id'         => 'nullable|exists:batches,id',
            'type'             => 'required|in:weekly,monthly,placement,practice',
            'duration_minutes' => 'required|integer|min:1',
            'total_marks'      => 'required|integer|min:1',
            'pass_marks'       => 'required|integer|min:0',
            'starts_at'        => 'nullable|date',
            'ends_at'          => 'nullable|date|after:starts_at',
        ]);

        $exam = Exam::create(array_merge($validated, [
            'teacher_id' => auth()->id(),
        ]));

        return redirect()->route('admin.exams.show', $exam)->with('success', 'تم إنشاء الامتحان بنجاح');
    }

    public function show(Exam $exam)
    {
        $exam->load('questions.options', 'batch');
        return view('admin.exams.show', compact('exam'));
    }

    public function edit(Exam $exam)
    {
        $batches = Batch::all();
        return view('admin.exams.edit', compact('exam', 'batches'));
    }

    public function update(Request $request, Exam $exam)
    {
        $validated = $request->validate([
            'title'            => 'required|string|max:200',
            'description'      => 'nullable|string',
            'batch_id'         => 'nullable|exists:batches,id',
            'type'             => 'required|in:weekly,monthly,placement,practice',
            'duration_minutes' => 'required|integer|min:1',
            'total_marks'      => 'required|integer|min:1',
            'pass_marks'       => 'required|integer|min:0',
            'starts_at'        => 'nullable|date',
            'ends_at'          => 'nullable|date|after:starts_at',
        ]);

        $exam->update($validated);

        return redirect()->route('admin.exams.show', $exam)->with('success', 'تم التحديث');
    }

    public function destroy(Exam $exam)
    {
        $exam->delete();
        return redirect()->route('admin.exams.index')->with('success', 'تم الحذف');
    }

    public function publish(Exam $exam)
    {
        $exam->update(['is_published' => !$exam->is_published]);
        return back()->with('success', 'تم تحديث حالة النشر');
    }

    public function results(Exam $exam)
    {
        $attempts = $exam->attempts()->with('student.profile')->where('status', 'completed')->get();
        return view('admin.exams.results', compact('exam', 'attempts'));
    }
}
