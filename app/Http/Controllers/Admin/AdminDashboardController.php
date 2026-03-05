<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Batch;
use App\Models\Exam;
use App\Models\Attendance;
use App\Models\ExamAttempt;
use App\Models\Subscription;
use App\Models\Notification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Cache expensive queries for 10 minutes
        $stats = Cache::remember('admin_dashboard_stats', 600, function () {
            return [
                'totalStudents'       => User::where('role', 'student')->count(),
                'onlineStudents'      => \App\Models\StudentProfile::where('type', 'online')->count(),
                'studentGrowth'       => $this->calcGrowth('student'),
                'totalExams'          => Exam::count(),
                'activeExams'         => Exam::where('is_published', true)
                                            ->where('ends_at', '>', now())->count(),
                'examGrowth'          => 0,
                'todayPresent'        => Attendance::whereDate('date', today())->where('status', 'present')->count(),
                'todayAbsent'         => Attendance::whereDate('date', today())->where('status', 'absent')->count(),
                'attendanceRate'      => $this->todayAttendanceRate(),
                'monthRevenue'        => Subscription::whereMonth('starts_at', now()->month)->sum('amount_paid'),
                'revenueGrowth'       => $this->calcRevenueGrowth(),
                'activeSubscriptions' => Subscription::where('status', 'active')->count(),
            ];
        });

        $batches     = Cache::remember('batches_all', 3600, fn() => Batch::all());
        $topStudents = Cache::remember('top_students_weekly', 300, fn() => $this->getTopStudents());
        $latestExams = Cache::remember('latest_exams', 300, fn() => $this->getLatestExams());
        $recentStudents = User::where('role', 'student')->with('profile.batch', 'activeSubscription')
                              ->latest()->limit(5)->get();

        $chartData    = Cache::remember('chart_data_6months', 1800, fn() => $this->getChartData());
        $batchData    = Cache::remember('batch_distribution', 1800, fn() => $this->getBatchDistribution());
        $heatmapData  = Cache::remember('heatmap_current_month', 600, fn() => $this->getHeatmapData());
        $activities   = $this->getActivities();

        $unreadNotif  = Notification::where('user_id', auth()->id())->where('is_read', false)->count();
        $notifications = Notification::where('user_id', auth()->id())->latest()->limit(10)->get();

        return view('admin.dashboard', array_merge($stats, [
            'batches'        => $batches,
            'topStudents'    => $topStudents,
            'latestExams'    => $latestExams,
            'recentStudents' => $recentStudents,
            'chartLabels'    => $chartData['labels'],
            'chartScores'    => $chartData['scores'],
            'chartAttendance'=> $chartData['attendance'],
            'batchNames'     => $batchData['names'],
            'batchCounts'    => $batchData['counts'],
            'heatmapData'    => $heatmapData,
            'activities'     => $activities,
            'unreadNotif'    => $unreadNotif,
            'notifications'  => $notifications,
        ]));
    }

    private function calcGrowth(string $role): int
    {
        $thisMonth = User::where('role', $role)->whereMonth('created_at', now()->month)->count();
        $lastMonth = User::where('role', $role)->whereMonth('created_at', now()->subMonth()->month)->count();
        if ($lastMonth === 0) return 100;
        return (int) round((($thisMonth - $lastMonth) / $lastMonth) * 100);
    }

    private function todayAttendanceRate(): int
    {
        $total   = User::where('role', 'student')->count();
        $present = Attendance::whereDate('date', today())->where('status', 'present')->count();
        if ($total === 0) return 0;
        return (int) round(($present / $total) * 100);
    }

    private function calcRevenueGrowth(): int
    {
        $this_sub  = Subscription::whereMonth('starts_at', now()->month)->sum('amount_paid');
        $last_sub  = Subscription::whereMonth('starts_at', now()->subMonth()->month)->sum('amount_paid');
        if ($last_sub == 0) return 100;
        return (int) round((($this_sub - $last_sub) / $last_sub) * 100);
    }

    private function getTopStudents()
    {
        return User::where('role', 'student')
            ->with('profile.batch')
            ->withAvg(['examAttempts as avg_score' => fn($q) => $q->where('status', 'completed')], 'percentage')
            ->orderByDesc('avg_score')
            ->limit(5)
            ->get();
    }

    private function getLatestExams()
    {
        return Exam::with('batch')
            ->withCount('questions')
            ->withAvg(['attempts as avg_score' => fn($q) => $q->where('status', 'completed')], 'percentage')
            ->latest()
            ->limit(6)
            ->get();
    }

    private function getChartData(): array
    {
        $labels     = [];
        $scores     = [];
        $attendance = [];

        for ($i = 5; $i >= 0; $i--) {
            $month  = now()->subMonths($i);
            $labels[] = $month->translatedFormat('M');

            $avg = ExamAttempt::where('status', 'completed')
                ->whereMonth('submitted_at', $month->month)
                ->avg('percentage') ?? 0;
            $scores[] = round($avg);

            $total   = User::where('role', 'student')->count() ?: 1;
            $present = Attendance::whereMonth('date', $month->month)->where('status', 'present')->count();
            $days    = $month->daysInMonth;
            $attendance[] = round(($present / ($total * $days)) * 100);
        }

        return compact('labels', 'scores', 'attendance');
    }

    private function getBatchDistribution(): array
    {
        $batches = Batch::withCount(['students'])->get();
        return [
            'names'  => $batches->pluck('name')->toArray(),
            'counts' => $batches->pluck('students_count')->toArray(),
        ];
    }

    private function getHeatmapData(): array
    {
        $data    = [];
        $total   = User::where('role', 'student')->count() ?: 1;
        $records = Attendance::whereMonth('date', now()->month)
            ->where('status', 'present')
            ->selectRaw('DAY(date) as day, COUNT(*) as cnt')
            ->groupBy('day')
            ->get();

        foreach ($records as $r) {
            $data[str_pad($r->day, 2, '0', STR_PAD_LEFT)] = round(($r->cnt / $total) * 100);
        }

        return $data;
    }

    private function getActivities(): array
    {
        // Merge recent events from different models
        $activities = [];

        $recentExams = Exam::latest()->limit(3)->get();
        foreach ($recentExams as $exam) {
            $activities[] = [
                'title'       => 'امتحان جديد',
                'description' => $exam->title,
                'time'        => $exam->created_at->diffForHumans(),
                'color'       => '#6c63ff',
            ];
        }

        $recentStudents = User::where('role', 'student')->latest()->limit(3)->get();
        foreach ($recentStudents as $s) {
            $activities[] = [
                'title'       => 'طالب جديد',
                'description' => $s->name . ' انضم للمنصة',
                'time'        => $s->created_at->diffForHumans(),
                'color'       => '#43e97b',
            ];
        }

        usort($activities, fn($a, $b) => strcmp($a['time'], $b['time']));
        return array_slice($activities, 0, 8);
    }
}
