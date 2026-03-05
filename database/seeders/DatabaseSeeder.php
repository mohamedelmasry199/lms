<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\{User, Batch, Subject, Lesson, Exam, Question, QuestionOption,
                ExamAttempt, AttemptAnswer, Attendance, Package, Subscription,
                Badge, Notification};
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin ──
        User::create([
            'name'     => 'المدير الرئيسي',
            'email'    => 'admin@educenter.com',
            'phone'    => '01000000000',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // ── Teacher ──
        $teacher = User::create([
            'name'     => 'أ. محمد أحمد',
            'email'    => 'teacher@educenter.com',
            'phone'    => '01100000000',
            'password' => Hash::make('password'),
            'role'     => 'teacher',
        ]);

        // ── Batches ──
        $batches = [];
        foreach (['الأول الثانوي','الثاني الثانوي','الثالث الثانوي','دفعة أونلاين أ'] as $name) {
            $batches[] = Batch::create(['name' => $name, 'grade' => $name]);
        }

        // ── Subjects ──
        $subjects = [];
        foreach ([['رياضيات','🔢'],['فيزياء','⚛️'],['كيمياء','🧪'],['أحياء','🌿'],['عربي','📝']] as [$name, $icon]) {
            $subjects[] = Subject::create(['name' => $name, 'icon' => $icon]);
        }

        // ── Badges ──
        $badgeData = [
            ['🔥','حريق','أنهيت 7 أيام متواصلة','streak',7],
            ['⭐','نجم','حصلت على 90% في امتحان','score',90],
            ['🏆','بطل','وصلت للمركز الأول','rank',1],
            ['💪','مثابر','أجبت على 100 سؤال','participation',100],
            ['🎯','دقيق','إجابات صحيحة 100%','score',100],
            ['📚','متعلم','شاهدت 10 دروس','participation',10],
        ];
        foreach ($badgeData as [$icon, $name, $desc, $type, $thresh]) {
            Badge::create(['icon'=>$icon,'name'=>$name,'description'=>$desc,'type'=>$type,'threshold'=>$thresh]);
        }

        // ── Packages ──
        $packages = [];
        foreach ([
            ['الباقة الأساسية','basic',200],
            ['الباقة المتقدمة','advanced',450],
            ['باقة أونلاين','online',150],
            ['كورس تأسيسي','foundation',300],
        ] as [$name, $type, $price]) {
            $packages[] = Package::create(['name'=>$name,'type'=>$type,'price'=>$price]);
        }

        // ── Students ──
        $names = ['علي محمد','فاطمة أحمد','عمر حسن','نور الدين','ريم السيد','أحمد طارق','مريم خالد','يوسف ناصر','سارة عادل','حسين كريم'];
        $students = [];
        foreach ($names as $i => $name) {
            $s = User::create([
                'name'     => $name,
                'email'    => 'student'.($i+1).'@test.com',
                'phone'    => '0120000000'.($i+1),
                'password' => Hash::make('password'),
                'role'     => 'student',
            ]);
            $s->profile()->create([
                'batch_id'      => $batches[$i % 4]->id,
                'type'          => $i < 8 ? 'center' : 'online',
                'points'        => rand(50, 500),
                'streak'        => rand(0, 14),
                'last_activity' => today(),
            ]);
            $students[] = $s;
        }

        // ── Parent ──
        $parent = User::create([
            'name'     => 'ولي أمر - سيد محمد',
            'email'    => 'parent@test.com',
            'phone'    => '01200000099',
            'password' => Hash::make('password'),
            'role'     => 'parent',
        ]);
        $parent->children()->attach([$students[0]->id, $students[1]->id]);

        // ── Lessons ──
        $lessons = [];
        foreach ($subjects as $j => $subject) {
            for ($l = 1; $l <= 3; $l++) {
                $lessons[] = Lesson::create([
                    'subject_id'   => $subject->id,
                    'batch_id'     => $batches[0]->id,
                    'teacher_id'   => $teacher->id,
                    'title'        => "الدرس {$l}: " . $subject->name,
                    'description'  => "شرح تفصيلي للدرس {$l} في مادة {$subject->name}",
                    'order'        => $l,
                    'is_published' => true,
                ]);
            }
        }

        // ── Exams + Questions ──
        for ($e = 1; $e <= 4; $e++) {
            $exam = Exam::create([
                'teacher_id'      => $teacher->id,
                'batch_id'        => $batches[0]->id,
                'subject_id'      => $subjects[0]->id,
                'title'           => "امتحان الأسبوع {$e}",
                'type'            => 'weekly',
                'duration_minutes'=> 45,
                'total_marks'     => 20,
                'pass_marks'      => 10,
                'starts_at'       => now()->subWeeks($e),
                'ends_at'         => now()->subWeeks($e)->addDay(),
                'is_published'    => true,
                'show_answers_after'=> true,
            ]);

            for ($q = 1; $q <= 5; $q++) {
                $question = Question::create([
                    'exam_id' => $exam->id,
                    'body'    => "سؤال {$q} في الامتحان {$e}: ما هو ناتج {$q} × {$e}؟",
                    'type'    => 'mcq',
                    'marks'   => 4,
                    'order'   => $q,
                ]);
                $correct = rand(0, 3);
                for ($o = 0; $o < 4; $o++) {
                    QuestionOption::create([
                        'question_id' => $question->id,
                        'body'        => "الإجابة " . chr(65+$o),
                        'is_correct'  => $o === $correct,
                        'order'       => $o,
                    ]);
                }
            }

            // Attempts for students
            foreach ($students as $student) {
                $score = rand(8, 20);
                $attempt = ExamAttempt::create([
                    'exam_id'      => $exam->id,
                    'student_id'   => $student->id,
                    'status'       => 'completed',
                    'score'        => $score,
                    'total_marks'  => 20,
                    'percentage'   => ($score / 20) * 100,
                    'started_at'   => $exam->starts_at,
                    'submitted_at' => $exam->starts_at->addMinutes(rand(20,44)),
                ]);
            }
        }

        // ── Attendance (last 30 days) ──
        foreach ($students as $student) {
            for ($d = 30; $d >= 1; $d--) {
                $date = now()->subDays($d);
                if ($date->isWeekend()) continue;
                Attendance::create([
                    'student_id' => $student->id,
                    'batch_id'   => $student->profile->batch_id,
                    'date'       => $date->toDateString(),
                    'status'     => (rand(0,9) > 1) ? 'present' : (rand(0,1) ? 'absent' : 'late'),
                ]);
            }
        }

        // ── Subscriptions ──
        foreach ($students as $i => $student) {
            Subscription::create([
                'student_id' => $student->id,
                'package_id' => $packages[$i % 4]->id,
                'starts_at'  => now()->subMonths(1),
                'ends_at'    => now()->addMonths(2),
                'status'     => 'active',
                'amount_paid'=> $packages[$i % 4]->price,
            ]);
        }

        // ── Sample Notifications ──
        foreach ($students as $student) {
            Notification::create([
                'user_id' => $student->id,
                'title'   => 'مرحباً بك في المنصة',
                'body'    => 'تم إنشاء حسابك بنجاح. استعد للامتحانات!',
                'type'    => 'success',
            ]);
        }

        $this->command->info('✅ Database seeded successfully!');
        $this->command->table(
            ['Role', 'Email', 'Password'],
            [
                ['Admin',   'admin@educenter.com',   'password'],
                ['Teacher', 'teacher@educenter.com', 'password'],
                ['Student', 'student1@test.com',     'password'],
                ['Parent',  'parent@test.com',       'password'],
            ]
        );
    }
}
