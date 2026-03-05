<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\ParentController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Admin\BatchController;
use App\Http\Controllers\Admin\ExamController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\Admin\LessonController;
use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\ResultController;
use App\Http\Controllers\Admin\HomeworkController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\SubscriptionController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\MaterialController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\SecretaryController;
use App\Http\Controllers\Student\StudentDashboardController;
use App\Http\Controllers\Student\StudyController;
use App\Http\Controllers\Parent\ParentDashboardController;
use App\Http\Controllers\ChatController;

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
Route::get('/', fn() => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin,teacher'])->group(function () {

    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Students
    Route::resource('students', StudentController::class);
    Route::get('students/{student}/report',   [StudentController::class, 'pdfReport'])->name('students.report');
    Route::get('students/export',             [StudentController::class, 'export'])->name('students.export');
    Route::patch('students/{student}/toggle', [StudentController::class, 'toggleStatus'])->name('students.toggle');

    // Parents
    Route::resource('parents', ParentController::class);

    // Teachers
    Route::resource('teachers', TeacherController::class)->middleware('role:admin');

    // Batches
    Route::resource('batches', BatchController::class);

    // Lessons
    Route::resource('lessons', LessonController::class);
    Route::post('lessons/{lesson}/publish',   [LessonController::class, 'publish'])->name('lessons.publish');

    // Exams
    Route::resource('exams', ExamController::class);
    Route::post('exams/{exam}/publish',       [ExamController::class, 'publish'])->name('exams.publish');
    Route::get('exams/{exam}/results',        [ExamController::class, 'results'])->name('exams.results');

    // Questions
    Route::get('questions/bank',              [QuestionController::class, 'bank'])->name('questions.bank');
    Route::resource('exams.questions', QuestionController::class)->shallow();

    // Attendance
    Route::resource('attendance', AttendanceController::class)->except('show');
    Route::post('attendance/bulk',            [AttendanceController::class, 'bulkStore'])->name('attendance.bulk');

    // Results
    Route::get('results',                     [ResultController::class, 'index'])->name('results.index');
    Route::get('results/{attempt}',           [ResultController::class, 'show'])->name('results.show');
    Route::post('results/{answer}/grade',     [ResultController::class, 'gradeEssay'])->name('results.grade');

    // Homeworks
    Route::resource('homeworks', HomeworkController::class);
    Route::get('homeworks/{hw}/submissions',  [HomeworkController::class, 'submissions'])->name('homeworks.submissions');

    // Packages & Subscriptions
    Route::resource('packages', PackageController::class);
    Route::resource('subscriptions', SubscriptionController::class);

    // Notifications
    Route::get('notifications',               [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('notifications/send',         [NotificationController::class, 'send'])->name('notifications.send');
    Route::patch('notifications/{id}/read',   [NotificationController::class, 'markRead'])->name('notifications.read');

    // PDF Materials
    Route::resource('materials', MaterialController::class)->names('materials');

    // Settings
    Route::get('settings',                    [SettingsController::class, 'index'])->name('settings');
    Route::post('settings',                   [SettingsController::class, 'update'])->name('settings.update');

    // Secretary Features
    Route::prefix('secretary')->name('secretary.')->group(function () {
        Route::get('/',                       [SecretaryController::class, 'index'])->name('index');
        Route::get('/attendance',             [SecretaryController::class, 'attendance'])->name('attendance');
        Route::post('/attendance',            [SecretaryController::class, 'storeAttendance'])->name('attendance.store');
        Route::get('/results',                [SecretaryController::class, 'results'])->name('results');
        Route::post('/results',               [SecretaryController::class, 'storeResults'])->name('results.store');
        Route::get('/students',               [SecretaryController::class, 'getStudents'])->name('students');
        Route::get('/subscriptions',          [SecretaryController::class, 'subscriptions'])->name('subscriptions');
        Route::post('/subscriptions/{subscription}/notify', [SecretaryController::class, 'notifyParent'])->name('subscriptions.notify');
        Route::get('/search',                 [SecretaryController::class, 'search'])->name('search');
        
        // Lesson Scheduling
        Route::get('/schedules',              [SecretaryController::class, 'schedules'])->name('schedules');
        Route::post('/schedules',             [SecretaryController::class, 'storeSchedule'])->name('schedules.store');
        Route::delete('/schedules/{schedule}', [SecretaryController::class, 'deleteSchedule'])->name('schedules.delete');
        
        // Batch Messaging
        Route::get('/messaging',              [SecretaryController::class, 'messaging'])->name('messaging');
        Route::post('/messaging',             [SecretaryController::class, 'sendBatchMessage'])->name('messaging.send');
    });
});

/*
|--------------------------------------------------------------------------
| Student Routes
|--------------------------------------------------------------------------
*/
Route::prefix('student')->name('student.')->middleware(['auth', 'role:student'])->group(function () {

    Route::get('/dashboard',                   [StudentDashboardController::class, 'index'])->name('dashboard');
    Route::get('/exams',                        [StudentDashboardController::class, 'exams'])->name('exams');
    Route::get('/exams/{exam}/start',           [StudentDashboardController::class, 'startExam'])->name('exams.start');
    Route::post('/exams/{exam}/submit',         [StudentDashboardController::class, 'submitExam'])->name('exams.submit');
    Route::get('/exams/{attempt}/result',       [StudentDashboardController::class, 'examResult'])->name('exams.result');
    Route::get('/lessons',                      [StudentDashboardController::class, 'lessons'])->name('lessons');
    Route::get('/lessons/{lesson}',             [StudentDashboardController::class, 'viewLesson'])->name('lessons.show');
    Route::get('/ranking',                      [StudentDashboardController::class, 'ranking'])->name('ranking');
    Route::get('/materials',                    [StudentDashboardController::class, 'materials'])->name('materials');
    Route::get('/profile',                      [StudentDashboardController::class, 'profile'])->name('profile');
    
    // Study Tools
    Route::prefix('study')->name('study.')->group(function () {
        Route::get('/notes',                    [StudyController::class, 'notes'])->name('notes');
        Route::post('/notes',                   [StudyController::class, 'storeNote'])->name('notes.store');
        Route::put('/notes/{note}',             [StudyController::class, 'updateNote'])->name('notes.update');
        Route::delete('/notes/{note}',          [StudyController::class, 'deleteNote'])->name('notes.delete');
        Route::post('/notes/{note}/favorite',   [StudyController::class, 'toggleFavorite'])->name('notes.favorite');
        
        Route::get('/flashcards',               [StudyController::class, 'flashcards'])->name('flashcards');
        Route::post('/flashcards',              [StudyController::class, 'storeFlashcard'])->name('flashcards.store');
        Route::post('/flashcards/{flashcard}/review', [StudyController::class, 'reviewFlashcard'])->name('flashcards.review');
        Route::delete('/flashcards/{flashcard}', [StudyController::class, 'deleteFlashcard'])->name('flashcards.delete');
        
        Route::get('/timer',                    [StudyController::class, 'timer'])->name('timer');
        Route::post('/timer/session',           [StudyController::class, 'saveSession'])->name('timer.save');
        
        Route::get('/messages',                 [StudyController::class, 'teacherMessages'])->name('messages');
    });
});

/*
|--------------------------------------------------------------------------
| Parent Routes
|--------------------------------------------------------------------------
*/
Route::prefix('parent')->name('parent.')->middleware(['auth', 'role:parent'])->group(function () {

    Route::get('/dashboard',                   [ParentDashboardController::class, 'index'])->name('dashboard');
    Route::get('/students/{student}',          [ParentDashboardController::class, 'studentDetail'])->name('student.detail');
    Route::get('/reports/{student}',           [ParentDashboardController::class, 'monthlyReport'])->name('report');
});

/*
|--------------------------------------------------------------------------
| Shared API-style (AJAX) Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('api/v1')->group(function () {
    Route::get('/notifications/unread',        [NotificationController::class, 'unread']);
    Route::post('/attendance/mark',            [AttendanceController::class, 'markAjax']);
    Route::post('/exam/answer',                [StudentDashboardController::class, 'saveAnswer']);
});

/*
|--------------------------------------------------------------------------
| Chat Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('chat')->name('chat.')->group(function () {
    Route::get('/',                            [ChatController::class, 'index'])->name('index');
    Route::post('/start',                      [ChatController::class, 'startChat'])->name('start');
    Route::get('/{conversation}',              [ChatController::class, 'show'])->name('show');
    Route::post('/{conversation}/message',     [ChatController::class, 'sendMessage'])->name('send');
    Route::get('/{conversation}/messages',     [ChatController::class, 'getMessages'])->name('messages');
});
