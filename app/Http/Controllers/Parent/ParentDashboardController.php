<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\{User, ExamAttempt, Attendance, HomeworkSubmission, Notification, AttemptAnswer, StudentProfile, Homework};
use Illuminate\Support\Facades\Cache;

class ParentDashboardController extends Controller
{
    public function index()
    {
        $parent   = auth()->user()->load('children.profile.batch');
        $children = $parent->children;

        if ($children->isEmpty()) {
            return view('parent.no-children');
        }

        $children->each(function ($child) {
            $child->avg_score = ExamAttempt::where('student_id', $child->id)
                ->where('status', 'completed')->avg('percentage') ?? 0;
        });

        $activeChild = $children->first();
        return $this->buildDashboard($activeChild, $children);
    }

    public function studentDetail(User $student)
    {
        $parent = auth()->user()->load('children');
        abort_unless($parent->children->contains($student->id), 403);

        $children = $parent->children->each(fn($c) => $c->avg_score = ExamAttempt::where('student_id', $c->id)->where('status','completed')->avg('percentage') ?? 0);

        return $this->buildDashboard($student, $children);
    }

    private function buildDashboard(User $child, $children)
    {
        $cacheKey = "parent_dash_{$child->id}";
        $data = Cache::remember($cacheKey, 300, function () use ($child) {
            $profile = $child->profile;

            $attempts = ExamAttempt::where('student_id', $child->id)->where('status','completed')
                ->with('exam')->latest('submitted_at')->get();

            $avgScore  = round($attempts->avg('percentage') ?? 0);

            $batchIds = \App\Models\StudentProfile::where('batch_id', $profile?->batch_id)->pluck('user_id');
            $batchAvg = round(ExamAttempt::whereIn('student_id', $batchIds)->where('status','completed')->avg('percentage') ?? 0);

            $batchRankData = ExamAttempt::whereIn('student_id', $batchIds)->where('status','completed')
                ->selectRaw('student_id, AVG(percentage) as avg')->groupBy('student_id')
                ->orderByDesc('avg')->pluck('avg','student_id');
            $batchRank  = $batchRankData->sortDesc()->keys()->search($child->id) + 1;
            $batchTotal = $batchIds->count();

            $attendances  = Attendance::where('student_id', $child->id)->whereMonth('date', now()->month)->get();
            $presentCount = $attendances->where('status','present')->count();
            $absentCount  = $attendances->where('status','absent')->count();
            $lateCount    = $attendances->where('status','late')->count();
            $absentDays   = $absentCount;
            $totalDays    = now()->day;
            $attendanceRate = $totalDays > 0 ? round(($presentCount / $totalDays) * 100) : 0;

            $prevAttempts = ExamAttempt::where('student_id', $child->id)->where('status','completed')
                ->whereMonth('submitted_at', now()->subMonth()->month)->avg('percentage') ?? 0;
            $prevAttendPres = Attendance::where('student_id', $child->id)
                ->whereMonth('date', now()->subMonth()->month)->where('status','present')->count();
            $prevDays = now()->subMonth()->daysInMonth;
            $prevAttendance = $prevDays > 0 ? round(($prevAttendPres / $prevDays) * 100) : 0;
            $prevMonthScore = round($prevAttempts);
            $scoreTrend     = $avgScore - $prevMonthScore;

            $pendingHomework   = \App\Models\Homework::whereHas('lesson.batch', fn($q) => $q->where('id', $profile?->batch_id))->count()
                - HomeworkSubmission::where('student_id', $child->id)->count();
            $submittedHomework = HomeworkSubmission::where('student_id', $child->id)->count();

            $daysInMonth   = now()->daysInMonth;
            $calendarOffset= now()->startOfMonth()->dayOfWeek;
            $calendarDays  = [];
            $statusMap     = $attendances->keyBy(fn($a) => $a->date->day);
            $statusLabels  = ['present'=>'حاضر','absent'=>'غائب','late'=>'متأخر'];
            for ($d = 1; $d <= $daysInMonth; $d++) {
                $rec = $statusMap[$d] ?? null;
                $calendarDays[] = ['day'=>$d,'status'=>$rec?->status,'status_label'=>$rec ? $statusLabels[$rec->status] : ''];
            }

            $chartLabels = [];
            $myScores    = [];
            $batchScores = [];
            for ($i = 5; $i >= 0; $i--) {
                $m = now()->subMonths($i);
                $chartLabels[] = $m->translatedFormat('M');
                $s  = ExamAttempt::where('student_id', $child->id)->where('status','completed')->whereMonth('submitted_at',$m->month)->avg('percentage') ?? 0;
                $bs = ExamAttempt::whereIn('student_id', $batchIds)->where('status','completed')->whereMonth('submitted_at',$m->month)->avg('percentage') ?? 0;
                $myScores[]    = round($s);
                $batchScores[] = round($bs);
            }

            $alerts = [];
            if ($absentDays >= 3) {
                $alerts[] = ['type'=>'danger','icon'=>'fas fa-exclamation-circle','title'=>'تحذير: غياب متكرر','body'=>"غاب {$child->name} {$absentDays} أيام هذا الشهر"];
            }
            if ($scoreTrend < -10) {
                $alerts[] = ['type'=>'warn','icon'=>'fas fa-chart-line','title'=>'انخفاض في الأداء','body'=>"انخفضت درجات {$child->name} بنسبة ".abs($scoreTrend)."%"];
            }
            if ($pendingHomework > 0) {
                $alerts[] = ['type'=>'info','icon'=>'fas fa-tasks','title'=>'واجبات معلقة','body'=>"لدى {$child->name} {$pendingHomework} واجب لم يُسلَّم"];
            }

            $weakTopics = $this->getWeakTopics($child->id);

            return compact(
                'avgScore','batchAvg','batchRank','batchTotal','attendanceRate',
                'presentCount','absentCount','lateCount','absentDays',
                'prevMonthScore','prevAttendance','scoreTrend',
                'pendingHomework','submittedHomework',
                'calendarOffset','calendarDays','chartLabels','myScores','batchScores',
                'alerts','weakTopics'
            );
        });

        $recentExams = ExamAttempt::where('student_id', $child->id)
            ->where('status','completed')
            ->with('exam')
            ->latest('submitted_at')
            ->limit(8)
            ->get();

        $unreadAlerts = count(array_filter($data['alerts'] ?? [], fn($a) => $a['type'] === 'danger'));
        $notifications = Notification::where('user_id', auth()->id())->latest()->limit(8)->get();
        
        // Get active subscription
        $subscription = \App\Models\Subscription::where('student_id', $child->id)
            ->where('status', 'active')
            ->with('package')
            ->first();
        
        $daysLeft = $subscription ? now()->diffInDays($subscription->ends_at, false) : 0;
        
        // Extract needed variables
        $avgScore = $data['avgScore'];
        $attendanceRate = $data['attendanceRate'];
        $examsCompleted = ExamAttempt::where('student_id', $child->id)->where('status', 'completed')->count();
        $rank = $data['batchRank'];
        $alerts = $data['alerts'];
        $chartLabels = $data['chartLabels'];
        $chartData = $data['myScores'];

        return view('parent.dashboard', compact(
            'children',
            'avgScore',
            'attendanceRate',
            'examsCompleted',
            'rank',
            'recentExams',
            'alerts',
            'chartLabels',
            'chartData',
            'unreadAlerts',
            'notifications',
            'subscription',
            'daysLeft'
        ))->with([
            'activeChild' => $child,
            'batchTotal' => $data['batchTotal'] ?? 0,
            'presentCount' => $data['presentCount'] ?? 0,
            'absentCount' => $data['absentCount'] ?? 0,
            'homeworksSubmitted' => $data['submittedHomework'] ?? 0,
            'pendingHomework' => $data['pendingHomework'] ?? 0,
            'submittedHomework' => $data['submittedHomework'] ?? 0,
            'scoreTrend' => $data['scoreTrend'] ?? 0,
            'calendarDays' => $data['calendarDays'] ?? [],
            'calendarOffset' => $data['calendarOffset'] ?? 0,
            'weakTopics' => $data['weakTopics'] ?? [],
            'batchScores' => $data['batchScores'] ?? []
        ]);
    }

    public function monthlyReport(User $student)
    {
        abort_unless(auth()->user()->children->contains($student->id), 403);
        
        $parent = auth()->user();
        $children = $parent->children;
        
        // Get dashboard data for the student
        $child = $student;
        $profile = $child->profile;
        
        $attempts = ExamAttempt::where('student_id', $child->id)->where('status','completed')
            ->with('exam')->latest('submitted_at')->get();
        
        $avgScore = round($attempts->avg('percentage') ?? 0);
        
        $attendances = Attendance::where('student_id', $child->id)->whereMonth('date', now()->month)->get();
        $presentCount = $attendances->where('status','present')->count();
        $absentCount = $attendances->where('status','absent')->count();
        $totalDays = now()->day;
        $attendanceRate = $totalDays > 0 ? round(($presentCount / $totalDays) * 100) : 0;
        
        $examsCompleted = $attempts->count();
        $homeworksSubmitted = HomeworkSubmission::where('student_id', $child->id)->count();
        
        $recentExams = $attempts->take(10);
        
        // Generate HTML
        $html = view('parent.report-pdf', compact(
            'child',
            'parent',
            'avgScore',
            'attendanceRate',
            'presentCount',
            'absentCount',
            'totalDays',
            'examsCompleted',
            'homeworksSubmitted',
            'recentExams'
        ))->render();
        
        // Use mPDF for better Arabic support
        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'orientation' => 'P',
            'margin_left' => 15,
            'margin_right' => 15,
            'margin_top' => 15,
            'margin_bottom' => 15,
            'autoScriptToLang' => true,
            'autoLangToFont' => true,
            'default_font' => 'dejavusans'
        ]);
        
        $mpdf->SetDirectionality('rtl');
        $mpdf->WriteHTML($html);
        
        return $mpdf->Output("report_{$student->name}_".now()->format('Y_m').'.pdf', 'I');
    }

    private function getWeakTopics(int $studentId): array
    {
        return AttemptAnswer::where('is_correct', false)
            ->whereHas('attempt', fn($q) => $q->where('student_id', $studentId))
            ->join('questions','attempt_answers.question_id','=','questions.id')
            ->join('lessons','questions.lesson_id','=','lessons.id')
            ->selectRaw('lessons.title as name, ROUND(AVG(CAST(attempt_answers.is_correct AS UNSIGNED)) * 100) as score')
            ->groupBy('lessons.id','lessons.title')
            ->orderBy('score')
            ->limit(6)
            ->get()
            ->map(fn($r) => ['name'=>$r->name,'score'=>(int)$r->score])
            ->toArray();
    }
}
