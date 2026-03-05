<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{User, StudentProfile, Batch, Attendance, ExamAttempt};
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    public function index()
    {
        $students = User::where('role', 'student')
            ->with('profile.batch', 'activeSubscription')
            ->latest()
            ->paginate(20);
                $batches     = Cache::remember('batches_all', 3600, fn() => Batch::all());

        return view('admin.students.index', compact('students','batches'));
    }

    public function create()
    {
        $batches = Batch::all();
        $parents = User::where('role', 'parent')->get();
        return view('admin.students.create', compact('batches', 'parents'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:100',
            'phone'    => 'required|string|unique:users,phone',
            'email'    => 'nullable|email|unique:users,email',
            'password' => 'required|min:8',
            'batch_id' => 'nullable|exists:batches,id',
            'type'     => 'required|in:center,online',
            'school'   => 'nullable|string',
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'phone'    => $validated['phone'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => 'student',
        ]);

        StudentProfile::create([
            'user_id'  => $user->id,
            'batch_id' => $validated['batch_id'] ?? null,
            'type'     => $validated['type'],
            'school'   => $validated['school'] ?? null,
        ]);

        return redirect()->route('admin.students.index')->with('success', 'تم إضافة الطالب بنجاح');
    }

    public function show(User $student)
    {
        $student->load('profile.batch', 'examAttempts.exam', 'attendances', 'subscriptions.package', 'parents');
        
        // Calculate statistics for the view
        $avgScore = $student->examAttempts()->where('status', 'completed')->avg('percentage') ?? 0;
        $attendanceRate = $this->calculateAttendanceRate($student);
        $examsCount = $student->examAttempts()->where('status', 'completed')->count();
        $rank = $this->calculateRank($student);
        
        // Get recent attempts for chart
        $recentAttempts = $student->examAttempts()
            ->where('status', 'completed')
            ->with('exam')
            ->latest('submitted_at')
            ->limit(10)
            ->get();
        
        $chartLabels = $recentAttempts->pluck('exam.title')->map(fn($t) => \Str::limit($t, 15))->toArray();
        $chartData = $recentAttempts->pluck('percentage')->map(fn($v) => round($v))->toArray();
        
        return view('admin.students.show', compact('student', 'avgScore', 'attendanceRate', 'examsCount', 'rank', 'recentAttempts', 'chartLabels', 'chartData'));
    }
    
    private function calculateAttendanceRate(User $student): int
    {
        $total = Attendance::where('student_id', $student->id)->count();
        if ($total === 0) return 0;
        $present = Attendance::where('student_id', $student->id)->where('status', 'present')->count();
        return round(($present / $total) * 100);
    }
    
    private function calculateRank(User $student): int
    {
        $batchId = $student->profile?->batch_id;
        if (!$batchId) return 0;
        
        $studentIds = \App\Models\StudentProfile::where('batch_id', $batchId)->pluck('user_id');
        $rankings = \App\Models\ExamAttempt::whereIn('student_id', $studentIds)
            ->where('status', 'completed')
            ->selectRaw('student_id, AVG(percentage) as avg_score')
            ->groupBy('student_id')
            ->orderByDesc('avg_score')
            ->pluck('avg_score', 'student_id');
        
        $position = $rankings->keys()->search($student->id);
        return $position !== false ? $position + 1 : 0;
    }

    public function edit(User $student)
    {
        $batches = Batch::all();
        $parents = User::where('role', 'parent')->get();
        return view('admin.students.edit', compact('student', 'batches', 'parents'));
    }

    public function update(Request $request, User $student)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:100',
            'phone'    => 'required|string|unique:users,phone,'.$student->id,
            'email'    => 'nullable|email|unique:users,email,'.$student->id,
            'batch_id' => 'nullable|exists:batches,id',
            'type'     => 'required|in:center,online',
            'school'   => 'nullable|string',
        ]);

        $student->update([
            'name'  => $validated['name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
        ]);

        $student->profile()->update([
            'batch_id' => $validated['batch_id'] ?? null,
            'type'     => $validated['type'],
            'school'   => $validated['school'] ?? null,
        ]);

        return redirect()->route('admin.students.show', $student)->with('success', 'تم تحديث بيانات الطالب');
    }

    public function destroy(User $student)
    {
        $student->delete();
        return redirect()->route('admin.students.index')->with('success', 'تم حذف الطالب');
    }

    public function toggleStatus(User $student)
    {
        $student->update(['is_active' => !$student->is_active]);
        return back()->with('success', 'تم تحديث حالة الطالب');
    }

    public function pdfReport(User $student)
    {
        $student->load('profile.batch', 'examAttempts.exam', 'attendances');
        $pdf = \PDF::loadView('admin.students.report-pdf', compact('student'));
        return $pdf->download("تقرير_الطالب_{$student->name}.pdf");
    }
}
