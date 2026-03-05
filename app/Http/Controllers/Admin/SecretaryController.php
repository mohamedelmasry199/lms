<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{User, Batch, Attendance, ExamAttempt, Subscription, Notification, StudentProfile, LessonSchedule, Lesson};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SecretaryController extends Controller
{
    // Dashboard
    public function index()
    {
        $stats = [
            'totalStudents' => User::where('role', 'student')->count(),
            'presentToday' => Attendance::whereDate('date', today())->where('status', 'present')->count(),
            'absentToday' => Attendance::whereDate('date', today())->where('status', 'absent')->count(),
            'expiringSoon' => Subscription::where('status', 'active')
                ->whereBetween('ends_at', [now(), now()->addDays(7)])
                ->count(),
        ];

        $recentAttendance = Attendance::with('student')->whereDate('date', today())->latest()->limit(10)->get();
        $expiringSubscriptions = Subscription::with('student', 'package')
            ->where('status', 'active')
            ->whereBetween('ends_at', [now(), now()->addDays(7)])
            ->orderBy('ends_at')
            ->get();

        return view('admin.secretary.index', compact('stats', 'recentAttendance', 'expiringSubscriptions'));
    }

    // Quick Attendance
    public function attendance()
    {
        $batches = Batch::withCount('students')->get();
        $selectedBatch = request('batch');
        $date = request('date', today()->toDateString());

        $students = null;
        if ($selectedBatch) {
            $students = User::where('role', 'student')
                ->whereHas('profile', fn($q) => $q->where('batch_id', $selectedBatch))
                ->with(['profile', 'attendances' => fn($q) => $q->whereDate('date', $date)])
                ->get()
                ->map(function($student) use ($date) {
                    $attendance = $student->attendances->first();
                    $student->attendance_status = $attendance?->status;
                    return $student;
                });
        }

        return view('admin.secretary.attendance', compact('batches', 'students', 'selectedBatch', 'date'));
    }

    public function storeAttendance(Request $request)
    {
        $validated = $request->validate([
            'batch_id' => 'required|exists:batches,id',
            'date' => 'required|date',
            'attendances' => 'required|array',
        ]);

        foreach ($validated['attendances'] as $studentId => $status) {
            Attendance::updateOrCreate(
                ['student_id' => $studentId, 'date' => $validated['date']],
                ['batch_id' => $validated['batch_id'], 'status' => $status]
            );
        }

        return back()->with('success', 'تم حفظ الحضور بنجاح');
    }

    // Manual Results Entry
    public function results()
    {
        $batches = Batch::all();
        return view('admin.secretary.results', compact('batches'));
    }

    public function getStudents(Request $request)
    {
        $students = User::where('role', 'student')
            ->whereHas('profile', fn($q) => $q->where('batch_id', $request->batch_id))
            ->with('profile')
            ->get();

        return response()->json($students);
    }

    public function storeResults(Request $request)
    {
        $validated = $request->validate([
            'exam_id' => 'required|exists:exams,id',
            'student_id' => 'required|exists:users,id',
            'score' => 'required|numeric|min:0',
            'total_marks' => 'required|numeric|min:0',
        ]);

        $percentage = $validated['total_marks'] > 0 
            ? round(($validated['score'] / $validated['total_marks']) * 100, 2) 
            : 0;

        ExamAttempt::create([
            'exam_id' => $validated['exam_id'],
            'student_id' => $validated['student_id'],
            'score' => $validated['score'],
            'total_marks' => $validated['total_marks'],
            'percentage' => $percentage,
            'status' => 'completed',
            'started_at' => now(),
            'submitted_at' => now(),
        ]);

        return back()->with('success', 'تم إضافة النتيجة بنجاح');
    }

    // Subscription Notifications
    public function subscriptions()
    {
        $expiring = Subscription::with('student.parents', 'package')
            ->where('status', 'active')
            ->whereBetween('ends_at', [now(), now()->addDays(30)])
            ->orderBy('ends_at')
            ->paginate(20);

        return view('admin.secretary.subscriptions', compact('expiring'));
    }

    public function notifyParent(Request $request, Subscription $subscription)
    {
        $parents = $subscription->student->parents;
        
        if ($parents->isEmpty()) {
            return back()->with('error', 'لا يوجد ولي أمر مسجل لهذا الطالب');
        }

        $daysLeft = now()->diffInDays($subscription->ends_at, false);
        
        foreach ($parents as $parent) {
            Notification::create([
                'user_id' => $parent->id,
                'title' => 'تنبيه: اشتراك قارب على الانتهاء',
                'body' => "اشتراك {$subscription->student->name} في باقة {$subscription->package->name} سينتهي خلال {$daysLeft} يوم. يرجى التجديد.",
                'type' => 'warning',
            ]);
        }

        return back()->with('success', 'تم إرسال الإشعار لولي الأمر');
    }

    // Student Quick Search
    public function search(Request $request)
    {
        $query = $request->get('q');
        
        $students = User::where('role', 'student')
            ->where(function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('email', 'like', "%{$query}%");
            })
            ->with(['profile.batch', 'activeSubscription'])
            ->limit(10)
            ->get();

        return view('admin.secretary.search', compact('students', 'query'));
    }

    // Lesson Scheduling
    public function schedules()
    {
        $schedules = LessonSchedule::with('lesson', 'batch')
            ->where('is_active', true)
            ->orderBy('day')
            ->orderBy('start_time')
            ->get();
        
        $batches = Batch::all();
        $lessons = Lesson::where('is_published', true)->get();
        
        return view('admin.secretary.schedules', compact('schedules', 'batches', 'lessons'));
    }

    public function storeSchedule(Request $request)
    {
        $validated = $request->validate([
            'lesson_id' => 'required|exists:lessons,id',
            'batch_id' => 'required|exists:batches,id',
            'day' => 'required|string',
            'start_time' => 'required',
            'end_time' => 'required',
            'location' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        LessonSchedule::create($validated);

        return back()->with('success', 'تم إضافة الجدول بنجاح');
    }

    public function deleteSchedule(LessonSchedule $schedule)
    {
        $schedule->delete();
        return back()->with('success', 'تم حذف الجدول');
    }

    // Batch Messaging
    public function messaging()
    {
        $batches = Batch::withCount('students')->get();
        return view('admin.secretary.messaging', compact('batches'));
    }

    public function sendBatchMessage(Request $request)
    {
        $validated = $request->validate([
            'batch_id' => 'required|exists:batches,id',
            'title' => 'required|string|max:200',
            'message' => 'required|string',
            'send_to' => 'required|in:students,parents,both'
        ]);

        $batch = Batch::findOrFail($validated['batch_id']);
        $students = User::where('role', 'student')
            ->whereHas('profile', fn($q) => $q->where('batch_id', $batch->id))
            ->with('parents')
            ->get();

        $recipients = collect();
        
        if (in_array($validated['send_to'], ['students', 'both'])) {
            $recipients = $recipients->merge($students);
        }
        
        if (in_array($validated['send_to'], ['parents', 'both'])) {
            foreach ($students as $student) {
                $recipients = $recipients->merge($student->parents);
            }
        }

        foreach ($recipients->unique('id') as $recipient) {
            Notification::create([
                'user_id' => $recipient->id,
                'title' => $validated['title'],
                'body' => $validated['message'],
                'type' => 'info',
            ]);
        }

        return back()->with('success', "تم إرسال الرسالة إلى {$recipients->unique('id')->count()} مستخدم");
    }
}
