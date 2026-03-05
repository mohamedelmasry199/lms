<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{ExamAttempt, AttemptAnswer, Exam, Batch};
use Illuminate\Http\Request;

class ResultController extends Controller
{
    public function index()
    {
        $attempts = ExamAttempt::with('exam', 'student.profile')
            ->where('status', 'completed')
            ->latest('submitted_at')
            ->paginate(20);
        
        $exams = \App\Models\Exam::all();
        $batches = \App\Models\Batch::all();

        return view('admin.results.index', compact('attempts', 'exams', 'batches'));
    }

    public function show(ExamAttempt $attempt)
    {
        $attempt->load('answers.question.options', 'answers.selectedOption', 'exam', 'student');
        return view('admin.results.show', compact('attempt'));
    }

    public function gradeEssay(Request $request, AttemptAnswer $answer)
    {
        $validated = $request->validate([
            'marks_obtained'   => 'required|integer|min:0',
            'teacher_feedback' => 'nullable|string',
        ]);

        $answer->update([
            'marks_obtained'   => $validated['marks_obtained'],
            'teacher_feedback' => $validated['teacher_feedback'],
            'is_correct'       => $validated['marks_obtained'] > 0,
        ]);

        $attempt = $answer->attempt;
        $attempt->submit();

        return back()->with('success', 'تم تقييم الإجابة');
    }
}
