<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\{Exam, ExamAttempt, Lesson, PdfMaterial, Badge, Attendance, LessonView, Notification, AttemptAnswer, User, StudentProfile, HomeworkSubmission};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class StudentDashboardController extends Controller
{
    public function index()
    {
        $student = auth()->user()->load('profile.batch');
        $profile = $student->profile;

        $cacheKey = "student_dash_{$student->id}";
        $data = Cache::remember($cacheKey, 300, function () use ($student, $profile) {
            $attempts = ExamAttempt::where('student_id', $student->id)
                ->where('status', 'completed')->with('exam')->latest('submitted_at')->get();

            $avgScore = $attempts->avg('percentage') ?? 0;

            $batchStudents = $profile?->batch_id
                ? \App\Models\StudentProfile::where('batch_id', $profile->batch_id)->pluck('user_id')
                : collect();
            $batchAvg = ExamAttempt::whereIn('student_id', $batchStudents)
                ->where('status', 'completed')->avg('percentage') ?? 0;

            $batchRank = $this->getBatchRank($student->id, $profile?->batch_id);

            $totalDays = now()->day;
            $present   = Attendance::where('student_id', $student->id)
                ->whereMonth('date', now()->month)->where('status', 'present')->count();
            $attendanceRate = $totalDays > 0 ? round(($present / $totalDays) * 100) : 0;

            $weekActivity = [];
            $labels = ['أح','إث','ثل','أر','خم','جم','سب'];
            for ($i = 6; $i >= 0; $i--) {
                $date = now()->subDays($i);
                $active = Attendance::where('student_id', $student->id)
                    ->whereDate('date', $date)->where('status', 'present')->exists();
                $weekActivity[$labels[6-$i]] = $active;
            }

            $totalExamsMonth = Exam::whereMonth('starts_at', now()->month)->count() ?: 1;
            $completedExams  = $attempts->filter(fn($a) => $a->submitted_at?->month == now()->month)->count();
            $totalLessons    = Lesson::where('is_published', true)->count() ?: 1;
            $completedLessons= LessonView::where('student_id', $student->id)->whereNotNull('completed_at')->count();
            $monthProgress   = round((($completedExams / $totalExamsMonth) + ($completedLessons / $totalLessons)) / 2 * 100);

            $chartLabels = $attempts->take(6)->pluck('exam.title')->map(fn($t) => \Str::limit($t, 15))->toArray();
            $myScores    = $attempts->take(6)->pluck('percentage')->map(fn($v) => round($v))->toArray();
            $batchScores = array_fill(0, count($myScores), round($batchAvg));

            $weakTopics = $this->getWeakTopics($student->id);

            $upcomingExams = Exam::where('is_published', true)
                ->where(fn($q) => $q->whereNull('ends_at')->orWhere('ends_at', '>', now()))
                ->with('subject')->orderBy('starts_at')->limit(5)->get();

            return compact(
                'avgScore','batchAvg','batchRank','attendanceRate',
                'weekActivity','monthProgress','completedExams','totalExamsMonth',
                'completedLessons','totalLessons','chartLabels','myScores','batchScores',
                'weakTopics','upcomingExams'
            );
        });

        $recentAttempts = ExamAttempt::where('student_id', $student->id)
            ->where('status', 'completed')
            ->with(['exam.subject', 'exam' => fn($q) => $q->withAvg(['attempts as avg_score' => fn($q) => $q->where('status', 'completed')], 'percentage')])
            ->latest('submitted_at')->limit(8)->get();

        $upcomingCount = $data['upcomingExams']->count();
        $points = $student->profile?->points ?? 0;
        $streak = $student->profile?->streak ?? 0;
        $unread = Notification::where('user_id', $student->id)->where('is_read', false)->count();
        $notifications = Notification::where('user_id', $student->id)->latest()->limit(8)->get();
        
        // Get top students for leaderboard
        $topStudents = User::where('role', 'student')
            ->withAvg(['examAttempts as avg_score' => fn($q) => $q->where('status', 'completed')], 'percentage')
            ->orderByDesc('avg_score')
            ->limit(5)
            ->get();
        
        // Get recent lessons
        $recentLessons = Lesson::where('is_published', true)
            ->latest()
            ->limit(5)
            ->get();
        
        // Get upcoming exams
        $upcomingExams = Exam::where('is_published', true)
            ->where(fn($q) => $q->whereNull('ends_at')->orWhere('ends_at', '>', now()))
            ->latest()
            ->limit(3)
            ->get();
        
        // Calculate rank
        $rank = $this->getBatchRank($student->id, $profile?->batch_id);
        
        // Calculate attendance rate
        $totalDays = now()->day;
        $present = Attendance::where('student_id', $student->id)
            ->whereMonth('date', now()->month)
            ->where('status', 'present')
            ->count();
        $attendanceRate = $totalDays > 0 ? round(($present / $totalDays) * 100) : 0;

        return view('student.dashboard', array_merge($data, [
            'student' => $student,
            'recentAttempts' => $recentAttempts,
            'upcomingCount' => $upcomingCount,
            'points' => $points,
            'streak' => $streak,
            'unread' => $unread,
            'notifications' => $notifications,
            'topStudents' => $topStudents,
            'recentLessons' => $recentLessons,
            'upcomingExams' => $upcomingExams,
            'rank' => $rank,
            'attendanceRate' => $attendanceRate,
            'avgScore' => $data['avgScore'],
            'chartLabels' => $data['chartLabels'],
            'chartData' => $data['myScores'],
        ]));
    }

    public function exams()
    {
        $student = auth()->user();
        $filter = request('filter', 'available');
        
        $query = Exam::where('is_published', true)->with('batch');
        
        if ($filter === 'completed') {
            $completedIds = ExamAttempt::where('student_id', $student->id)
                ->where('status', 'completed')
                ->pluck('exam_id');
            $query->whereIn('id', $completedIds);
        } elseif ($filter === 'upcoming') {
            $query->where('starts_at', '>', now());
        } else {
            // available
            $completedIds = ExamAttempt::where('student_id', $student->id)
                ->where('status', 'completed')
                ->pluck('exam_id');
            $query->whereNotIn('id', $completedIds);
        }
        
        $exams = $query->orderBy('starts_at', 'desc')->paginate(12);
        
        // Add user attempt info
        $exams->each(function($exam) use ($student) {
            $exam->user_attempt = ExamAttempt::where('exam_id', $exam->id)
                ->where('student_id', $student->id)
                ->where('status', 'completed')
                ->first();
        });

        return view('student.exams', compact('exams', 'filter'));
    }

    public function startExam(Exam $exam)
    {
        $student = auth()->user();
        $attempt = ExamAttempt::firstOrCreate(
            ['exam_id' => $exam->id, 'student_id' => $student->id, 'status' => 'in_progress'],
            ['started_at' => now(), 'total_marks' => $exam->total_marks]
        );

        $questions = $exam->questions()->with('options')->get();
        return view('student.exam-take', compact('exam', 'attempt', 'questions'));
    }

    public function submitExam(Request $request, Exam $exam)
    {
        $attempt = ExamAttempt::findOrFail($request->attempt_id);

        if ($attempt->student_id !== auth()->id() || $attempt->status !== 'in_progress') {
            abort(403);
        }

        foreach ($exam->questions as $question) {
            if ($question->type === 'mcq') {
                $selectedId = $request->input("answers.{$question->id}");
                $correct = $question->options->where('is_correct', true)->first();
                $isCorrect = $selectedId && $correct && $selectedId == $correct->id;

                $attempt->answers()->updateOrCreate(
                    ['question_id' => $question->id],
                    [
                        'selected_option_id' => $selectedId,
                        'is_correct'         => $isCorrect,
                        'marks_obtained'     => $isCorrect ? $question->marks : 0,
                    ]
                );
            } else {
                $essay = $request->input("essays.{$question->id}");
                $attempt->answers()->updateOrCreate(
                    ['question_id' => $question->id],
                    ['essay_answer' => $essay, 'is_correct' => null, 'marks_obtained' => 0]
                );
            }
        }

        $attempt->submit();
        Cache::forget("student_dash_{$attempt->student_id}");

        return redirect()->route('student.exams.result', $attempt);
    }

    public function examResult(ExamAttempt $attempt)
    {
        abort_unless($attempt->student_id === auth()->id(), 403);

        $attempt->load(['answers.question.options', 'answers.selectedOption', 'exam']);
        
        return view('student.exam-result', compact('attempt'));
    }

    public function lessons()
    {
        $student = auth()->user();
        $lessons = Lesson::where('is_published', true)
            ->with('batch')
            ->orderBy('order')
            ->paginate(12);
        
        // Check if watched
        $watchedIds = LessonView::where('student_id', $student->id)
            ->whereNotNull('completed_at')
            ->pluck('lesson_id');
        
        $lessons->each(function($lesson) use ($watchedIds) {
            $lesson->is_watched = $watchedIds->contains($lesson->id);
        });

        return view('student.lessons', compact('lessons'));
    }

    public function viewLesson(Lesson $lesson)
    {
        $student = auth()->user();
        $view = LessonView::firstOrCreate(
            ['lesson_id' => $lesson->id, 'student_id' => $student->id],
            ['progress_percent' => 0]
        );
        
        // Get related lessons
        $relatedLessons = Lesson::where('is_published', true)
            ->where('batch_id', $lesson->batch_id)
            ->where('id', '!=', $lesson->id)
            ->limit(5)
            ->get();

        return view('student.lesson-view', compact('lesson', 'view', 'relatedLessons'));
    }

    public function ranking()
    {
        $student = auth()->user();
        $batchId = $student->profile?->batch_id;

        $students = \App\Models\User::where('role', 'student')
            ->with('profile.batch')
            ->when($batchId, fn($q) => $q->whereHas('profile', fn($p) => $p->where('batch_id', $batchId)))
            ->withAvg(['examAttempts as avg_score' => fn($q) => $q->where('status', 'completed')], 'percentage')
            ->withCount(['examAttempts as exams_count' => fn($q) => $q->where('status', 'completed')])
            ->orderByDesc('avg_score')
            ->get()
            ->map(function ($s, $i) {
                $s->rank = $i + 1;
                $s->points = ($s->profile?->points ?? 0);
                return $s;
            });

        $myRank = $students->firstWhere('id', $student->id)?->rank ?? 0;
        $myPoints = $student->profile?->points ?? 0;
        $totalStudents = $students->count();

        $points = $student->profile?->points ?? 0;
        $streak = $student->profile?->streak ?? 0;
        $unread = Notification::where('user_id', $student->id)->where('is_read', false)->count();
        $notifications = Notification::where('user_id', $student->id)->latest()->limit(8)->get();
        $upcomingCount = 0;

        return view('student.ranking', compact('students', 'myRank', 'myPoints', 'totalStudents', 'points', 'streak', 'unread', 'notifications', 'upcomingCount'));
    }

    public function materials()
    {
        $materials = PdfMaterial::where('is_public', true)
            ->with('lesson.batch')
            ->latest()
            ->paginate(20);

        return view('student.materials', compact('materials'));
    }

    public function profile()
    {
        $student = auth()->user()->load('profile.batch');
        
        // Get badges
        $badges = [
            ['name' => 'المبتدئ', 'emoji' => '🌟', 'earned' => true],
            ['name' => 'المتفوق', 'emoji' => '🏆', 'earned' => false],
            ['name' => 'المثابر', 'emoji' => '💪', 'earned' => true],
            ['name' => 'العبقري', 'emoji' => '🧠', 'earned' => false],
            ['name' => 'السريع', 'emoji' => '⚡', 'earned' => true],
            ['name' => 'المنظم', 'emoji' => '📚', 'earned' => false],
            ['name' => 'المجتهد', 'emoji' => '✨', 'earned' => true],
            ['name' => 'البطل', 'emoji' => '🦸', 'earned' => false],
        ];
        
        $examsCount = ExamAttempt::where('student_id', $student->id)->where('status', 'completed')->count();
        $lessonsCount = LessonView::where('student_id', $student->id)->whereNotNull('completed_at')->count();
        $homeworksCount = \App\Models\HomeworkSubmission::where('student_id', $student->id)->count();
        
        return view('student.profile', compact('student', 'badges', 'examsCount', 'lessonsCount', 'homeworksCount'));
    }

    public function saveAnswer(Request $request)
    {
        return response()->json(['ok' => true]);
    }

    private function getBatchRank(int $studentId, ?int $batchId): int
    {
        $query = ExamAttempt::where('status', 'completed')
            ->selectRaw('student_id, AVG(percentage) as avg')
            ->groupBy('student_id')
            ->orderByDesc('avg');

        if ($batchId) {
            $ids = \App\Models\StudentProfile::where('batch_id', $batchId)->pluck('user_id');
            $query->whereIn('student_id', $ids);
        }

        $ranked = $query->pluck('avg', 'student_id');
        $sorted = $ranked->sortDesc()->keys();
        $pos    = $sorted->search($studentId);
        return $pos !== false ? $pos + 1 : '-';
    }

    private function getWeakTopics(int $studentId): array
    {
        return AttemptAnswer::where('attempt_answers.is_correct', false)
            ->whereHas('attempt', fn($q) => $q->where('student_id', $studentId))
            ->join('questions', 'attempt_answers.question_id', '=', 'questions.id')
            ->join('lessons', 'questions.lesson_id', '=', 'lessons.id')
            ->selectRaw('lessons.title as name, AVG(attempt_answers.is_correct) * 100 as score')
            ->groupBy('lessons.id', 'lessons.title')
            ->orderBy('score')
            ->limit(5)
            ->get()
            ->map(fn($r) => ['name' => $r->name, 'score' => round($r->score)])
            ->toArray();
    }

    private function getBadgesWithEarned($student): array
    {
        $earned = $student->badges->pluck('id')->toArray();
        return Badge::all()->map(fn($b) => [
            'id'          => $b->id,
            'name'        => $b->name,
            'icon'        => $b->icon,
            'description' => $b->description,
            'earned'      => in_array($b->id, $earned),
        ])->toArray();
    }
}
