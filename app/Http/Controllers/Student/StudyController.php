<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\{StudyNote, Flashcard, StudySession, Lesson};
use Illuminate\Http\Request;

class StudyController extends Controller
{
    // Study Notes
    public function notes()
    {
        $notes = StudyNote::where('student_id', auth()->id())
            ->with('lesson')
            ->latest()
            ->get();
        
        $lessons = Lesson::where('is_published', true)->get();
        
        return view('student.study.notes', compact('notes', 'lessons'));
    }

    public function storeNote(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'content' => 'required|string',
            'lesson_id' => 'nullable|exists:lessons,id',
            'color' => 'nullable|string',
        ]);

        StudyNote::create(array_merge($validated, [
            'student_id' => auth()->id()
        ]));

        return back()->with('success', 'تم حفظ الملاحظة بنجاح');
    }

    public function updateNote(Request $request, StudyNote $note)
    {
        abort_unless($note->student_id === auth()->id(), 403);

        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'content' => 'required|string',
            'lesson_id' => 'nullable|exists:lessons,id',
            'color' => 'nullable|string',
        ]);

        $note->update($validated);

        return back()->with('success', 'تم تحديث الملاحظة');
    }

    public function deleteNote(StudyNote $note)
    {
        abort_unless($note->student_id === auth()->id(), 403);
        $note->delete();
        return back()->with('success', 'تم حذف الملاحظة');
    }

    public function toggleFavorite(StudyNote $note)
    {
        abort_unless($note->student_id === auth()->id(), 403);
        $note->update(['is_favorite' => !$note->is_favorite]);
        return back();
    }

    // Flashcards
    public function flashcards()
    {
        $flashcards = Flashcard::where('student_id', auth()->id())
            ->with('lesson')
            ->latest()
            ->get();
        
        $lessons = Lesson::where('is_published', true)->get();
        
        return view('student.study.flashcards', compact('flashcards', 'lessons'));
    }

    public function storeFlashcard(Request $request)
    {
        $validated = $request->validate([
            'question' => 'required|string',
            'answer' => 'required|string',
            'lesson_id' => 'nullable|exists:lessons,id',
        ]);

        Flashcard::create(array_merge($validated, [
            'student_id' => auth()->id()
        ]));

        return back()->with('success', 'تم إضافة البطاقة التعليمية');
    }

    public function reviewFlashcard(Flashcard $flashcard)
    {
        abort_unless($flashcard->student_id === auth()->id(), 403);
        
        $flashcard->increment('review_count');
        $flashcard->update([
            'next_review_at' => now()->addDays($flashcard->review_count)
        ]);

        return response()->json(['success' => true]);
    }

    public function deleteFlashcard(Flashcard $flashcard)
    {
        abort_unless($flashcard->student_id === auth()->id(), 403);
        $flashcard->delete();
        return back()->with('success', 'تم حذف البطاقة');
    }

    // Study Timer
    public function timer()
    {
        $sessions = StudySession::where('student_id', auth()->id())
            ->with('lesson')
            ->latest()
            ->limit(10)
            ->get();
        
        $totalMinutes = StudySession::where('student_id', auth()->id())
            ->sum('duration_minutes');
        
        $lessons = Lesson::where('is_published', true)->get();
        
        return view('student.study.timer', compact('sessions', 'totalMinutes', 'lessons'));
    }

    public function saveSession(Request $request)
    {
        $validated = $request->validate([
            'duration_minutes' => 'required|integer|min:1',
            'lesson_id' => 'nullable|exists:lessons,id',
            'notes' => 'nullable|string',
        ]);

        StudySession::create(array_merge($validated, [
            'student_id' => auth()->id()
        ]));

        return response()->json(['success' => true]);
    }

    // Teacher Messages
    public function teacherMessages()
    {
        $messages = auth()->user()->conversations()
            ->whereHas('participants', function($q) {
                $q->where('users.role', 'teacher');
            })
            ->with(['latestMessage.sender', 'participants'])
            ->get()
            ->map(function($conv) {
                $conv->unread = $conv->unreadCount(auth()->id());
                return $conv;
            })
            ->sortByDesc('latestMessage.created_at');

        $teachers = \App\Models\User::where('role', 'teacher')->where('is_active', true)->get();

        return view('student.study.messages', compact('messages', 'teachers'));
    }
}
