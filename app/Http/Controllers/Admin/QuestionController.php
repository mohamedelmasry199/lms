<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Question, QuestionOption, Exam};
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    public function bank()
    {
        return view('admin.questions.bank');
    }

    public function index(Exam $exam)
    {
        $questions = $exam->questions()->with('options')->get();
        return view('admin.questions.index', compact('exam', 'questions'));
    }

    public function create(Exam $exam)
    {
        return view('admin.questions.create', compact('exam'));
    }

    public function store(Request $request, Exam $exam)
    {
        $validated = $request->validate([
            'body'    => 'required|string',
            'type'    => 'required|in:mcq,essay',
            'marks'   => 'required|integer|min:1',
            'order'   => 'nullable|integer',
            'options' => 'required_if:type,mcq|array|min:2',
            'options.*.body' => 'required|string',
            'options.*.is_correct' => 'nullable|boolean',
        ]);

        $question = $exam->questions()->create([
            'body'  => $validated['body'],
            'type'  => $validated['type'],
            'marks' => $validated['marks'],
            'order' => $validated['order'] ?? 0,
        ]);

        if ($validated['type'] === 'mcq' && !empty($validated['options'])) {
            foreach ($validated['options'] as $index => $option) {
                QuestionOption::create([
                    'question_id' => $question->id,
                    'body'        => $option['body'],
                    'is_correct'  => $option['is_correct'] ?? false,
                    'order'       => $index,
                ]);
            }
        }

        return redirect()->route('admin.exams.questions.index', $exam)->with('success', 'تم إضافة السؤال');
    }

    public function edit(Question $question)
    {
        $question->load('options');
        return view('admin.questions.edit', compact('question'));
    }

    public function update(Request $request, Question $question)
    {
        $validated = $request->validate([
            'body'  => 'required|string',
            'marks' => 'required|integer|min:1',
            'order' => 'nullable|integer',
        ]);

        $question->update($validated);

        return back()->with('success', 'تم التحديث');
    }

    public function destroy(Question $question)
    {
        $question->delete();
        return back()->with('success', 'تم الحذف');
    }
}
