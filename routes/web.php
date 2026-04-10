<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\TeacherStudentEvaluationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\PaperController;
use App\Http\Controllers\Teacher\ExamController;
use App\Http\Controllers\Teacher\QuestionController;
use App\Http\Controllers\Student\ExamController as StudentExamController;
use App\Http\Controllers\JarvisController;
use App\Models\Student;
use App\Models\Course;

/*
|--------------------------------------------------------------------------
| Root Redirect
|--------------------------------------------------------------------------
*/

Route::get('/', function () {

    if (!auth()->check()) {
        return redirect('/login');
    }

    $role = auth()->user()->role;

    if ($role === 'admin')
        return redirect('/dashboard');

    if ($role === 'teacher')
        return redirect('/teacher/dashboard');

    if ($role === 'student')
        return redirect('/student/dashboard');

    return redirect('/login');
});

/*
|--------------------------------------------------------------------------
| Unified Login
|--------------------------------------------------------------------------
*/
Route::get('/login', function () {
    return view('admin.login');
})->name('login');

Route::post('/login', function (\Illuminate\Http\Request $request) {

    if (
        Auth::attempt([
            'email' => $request->email,
            'password' => $request->password
        ])
    ) {

        $user = Auth::user();

        if ($user->role == 'admin') {
            return redirect('/dashboard');
        }

        if ($user->role == 'teacher') {
            return redirect('/teacher/dashboard');
        }

        if ($user->role == 'student') {
            return redirect('/student/dashboard');
        }
    }

    return back()->withErrors([
        'email' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة.'
    ]);
})->name('login.submit');

/*
|--------------------------------------------------------------------------
| Logout
|--------------------------------------------------------------------------
*/
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/login');
})->name('logout');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('/students', StudentController::class);
    Route::resource('/subjects', SubjectController::class);
    Route::resource('/teachers', TeacherController::class);
    Route::get('/teachers/{teacher}/assign', [TeacherController::class, 'assignStudentsForm'])->name('teachers.assign');
    Route::post('/teachers/{teacher}/assign', [TeacherController::class, 'assignStudentsSave'])->name('teachers.assign.save');
    Route::resource('/evaluations', TeacherStudentEvaluationController::class);
    Route::resource('/semesters', \App\Http\Controllers\SemesterController::class);
    Route::resource('/grades', \App\Http\Controllers\GradeController::class);
    Route::resource('/classes', \App\Http\Controllers\SchoolClassController::class);
    Route::resource('/courses', CourseController::class);
    Route::resource('/papers', PaperController::class);

    Route::get('/papers/{paper}/download', [PaperController::class, 'download'])->name('papers.download');

    Route::get('/dashboard/refresh-alerts', [DashboardController::class, 'refreshAlerts'])
        ->name('dashboard.refresh.alerts');

    Route::get('/reports/students', [ReportController::class, 'studentsReport'])->name('reports.students');
    Route::get('/reports/grades', [ReportController::class, 'gradesReport'])->name('reports.grades');
    Route::get('/reports/semesters', [ReportController::class, 'semestersReport'])->name('reports.semesters');
    Route::get('/reports/allstudents', [ReportController::class, 'exportallStudents'])->name('reports.allstudents');
    Route::get('/reports/teachers', [ReportController::class, 'exportTeachers'])->name('reports.teachers');

    Route::post('/students/import', [StudentController::class, 'import'])->name('students.import');

    Route::get('/export/students', [ReportController::class, 'exportStudentsReport'])->name('export.students');
    Route::get('/export/grades', [ReportController::class, 'exportGradesReport'])->name('export.grades');
    Route::get('/export/semesters', [ReportController::class, 'exportSemestersReport'])->name('export.semesters');
});

/*
|--------------------------------------------------------------------------
| Teacher Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:teacher'])
    ->prefix('teacher')
    ->name('teacher.')
    ->group(function () {

        Route::get('/dashboard', [TeacherController::class, 'index'])->name('dashboard');

        Route::resource('exams', ExamController::class);

        Route::prefix('exams/{exam}')->group(function () {
            Route::get('questions', [QuestionController::class, 'index'])->name('questions.index');
            Route::get('questions/create', [QuestionController::class, 'create'])->name('questions.create');
            Route::post('questions', [QuestionController::class, 'store'])->name('questions.store');
        });

        Route::resource('questions', QuestionController::class)->except(['index', 'create', 'store']);

        Route::get('/students', [TeacherController::class, 'students'])->name('students');
        Route::get('/reports', [TeacherController::class, 'reports'])->name('reports');
        Route::get('/reports/export', [TeacherController::class, 'exportReports'])->name('reports.export');

        Route::get('/essays', [TeacherController::class, 'essayIndex'])->name('essays.index');
        Route::get('/essays/{studentExam}', [TeacherController::class, 'essayReview'])->name('essays.review');
        Route::post('/essays/grade/{answer}', [TeacherController::class, 'essayGrade'])->name('essays.grade');
    });

/*
|--------------------------------------------------------------------------
| Student Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:student'])
    ->prefix('student')
    ->name('student.')
    ->group(function () {

        Route::get('dashboard', [StudentController::class, 'dashboard'])->name('dashboard');

        Route::get('exams', [StudentExamController::class, 'index'])->name('exams.index');
        Route::get('exams/{exam}', [StudentExamController::class, 'show'])->name('exams.show');
        Route::post('exams/{exam}/submit', [StudentExamController::class, 'submit'])->name('exams.submit');

        Route::get('results', [StudentExamController::class, 'results'])->name('results');
        Route::get('exams/{studentExam}/review', [StudentExamController::class, 'result'])->name('exams.result');
    });

/*
|--------------------------------------------------------------------------
| Jarvis Routes
|--------------------------------------------------------------------------
*/
Route::prefix('jarvis')->group(function () {
    Route::post('/start', [JarvisController::class, 'start']);
    Route::post('/stop', [JarvisController::class, 'stop']);
    Route::get('/status', [JarvisController::class, 'status']);
});

/*
|--------------------------------------------------------------------------
| Courses & Enrollment
|--------------------------------------------------------------------------
*/
Route::get('/courses', function () {
    $courses = Course::all();
    return view('courses.index', compact('courses'));
});

Route::post('/enroll/{course}', function ($courseId) {

    $student = Student::first();

    if (!$student) {
        return back()->with('error', 'لا يوجد طالب');
    }

    $student->courses()->syncWithoutDetaching([$courseId]);

    return back()->with('success', 'تم التسجيل في الكورس بنجاح ✅');
});

Route::post('/student/analyze', [\App\Http\Controllers\Student\AIController::class, 'analyze'])
    ->name('student.analyze');
