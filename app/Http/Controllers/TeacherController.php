<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\Subject;
use App\Models\Student;
use App\Models\StudentExam;
use App\Models\Exam;
use App\Models\Question;
use App\Models\User;
use App\Exports\TeacherStudentResultsExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;

class TeacherController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | 👨‍🏫 Teacher Dashboard + Admin List
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        // 🎯 إذا المستخدم معلم → Dashboard
        if (auth()->user()->role == 'teacher') {

            $teacher = Teacher::where('user_id', auth()->id())->first();

            if (!$teacher) {
                abort(403, 'Teacher not found');
            }

            $teacherId = $teacher->id;

            $examsCount     = Exam::where('teacher_id', $teacherId)->count();
            $questionsCount = Question::whereHas('exam', fn($q) => $q->where('teacher_id', $teacherId))->count();
            $studentsCount  = $teacher->students()->count();

            // Load all results with questions to compute percentage per attempt
            $results = StudentExam::with(['exam.questions'])
                ->whereHas('exam', fn($q) => $q->where('teacher_id', $teacherId))
                ->get()
                ->map(function ($se) {
                    $maxScore = $se->exam ? $se->exam->questions->sum('marks') : 0;
                    $se->pct  = $maxScore > 0 ? round(($se->total_score / $maxScore) * 100) : 0;
                    return $se;
                });

            $total        = $results->count();
            $averageScore = $total > 0 ? round($results->avg('pct')) : 0;
            $excellent    = $results->filter(fn($r) => $r->pct >= 75)->count();
            $average      = $results->filter(fn($r) => $r->pct >= 50 && $r->pct < 75)->count();
            $weak         = $results->filter(fn($r) => $r->pct < 50)->count();
            $passCount    = $results->filter(fn($r) => $r->pct >= 50)->count();
            $passRate     = $total > 0 ? round($passCount / $total * 100) : 0;

            // Weak students: lowest percentage attempts
            $weakStudents = StudentExam::with(['exam.questions'])
                ->whereHas('exam', fn($q) => $q->where('teacher_id', $teacherId))
                ->get()
                ->map(function ($se) {
                    $maxScore        = $se->exam ? $se->exam->questions->sum('marks') : 0;
                    $se->pct         = $maxScore > 0 ? round(($se->total_score / $maxScore) * 100) : 0;
                    $se->studentName = optional(Student::find($se->student_id))->name ?? 'طالب';
                    return $se;
                })
                ->filter(fn($se) => $se->pct < 50)
                ->sortBy('pct')
                ->take(5)
                ->values();

            $latestExams     = Exam::where('teacher_id', $teacherId)->latest()->take(5)->get();
            $recommendations = $this->generateRecommendations($averageScore, $weak, $total, $passRate, $examsCount);

            return view('teacher.dashboard', compact(
                'examsCount', 'questionsCount', 'studentsCount', 'averageScore',
                'excellent', 'average', 'weak', 'weakStudents', 'latestExams',
                'recommendations', 'passRate', 'total'
            ));
        }

        // 👑 Admin → عرض المعلمين
        $subjects = Subject::all();

        $teachers = Teacher::when($request->search, function ($query) use ($request) {
            return $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('national_id', 'like', '%' . $request->search . '%')
                ->orWhere('specialization', 'like', '%' . $request->search . '%');
        })
            ->when($request->subject_id, function ($query) use ($request) {
                return $query->where('subject_id', $request->subject_id);
            })
            ->paginate(10);

        return view('teachers.index', compact('teachers', 'subjects'));
    }

    /*
    |--------------------------------------------------------------------------
    | 👨‍🎓 طلاب المعلم
    |--------------------------------------------------------------------------
    */
    public function students()
    {
        $teacher = Teacher::where('user_id', auth()->id())->first();

        if (!$teacher) {
            abort(403);
        }

        $students = Student::where('class_id', $teacher->class_id)->get();

        return view('teacher.students', compact('students'));
    }

    /*
    |--------------------------------------------------------------------------
    | 📊 تقارير الطلاب
    |--------------------------------------------------------------------------
    */
    public function reports(Request $request)
    {
        $teacher = Teacher::where('user_id', auth()->id())->firstOrFail();

        $query = StudentExam::with(['exam.questions'])
            ->whereHas('exam', fn($q) => $q->where('teacher_id', $teacher->id));

        // Filter by exam
        if ($request->filled('exam_id')) {
            $query->where('exam_id', $request->exam_id);
        }

        $results = $query->latest()->get()->map(function ($se) {
            $se->studentName = optional(Student::find($se->student_id))->name ?? '—';
            $se->maxScore    = $se->exam ? $se->exam->questions->sum('marks') : 0;
            $se->percentage  = $se->maxScore > 0
                ? round(($se->total_score / $se->maxScore) * 100)
                : 0;
            $se->grade = match (true) {
                $se->percentage >= 90 => 'ممتاز',
                $se->percentage >= 75 => 'جيد جداً',
                $se->percentage >= 60 => 'جيد',
                $se->percentage >= 50 => 'مقبول',
                default               => 'ضعيف',
            };
            return $se;
        });

        $exams = Exam::where('teacher_id', $teacher->id)->orderBy('title')->get();

        return view('teacher.reports', compact('results', 'exams'));
    }

    /*
    |--------------------------------------------------------------------------
    | 📝 Essay Review
    |--------------------------------------------------------------------------
    */
    public function essayIndex()
    {
        $teacher = Teacher::where('user_id', auth()->id())->firstOrFail();

        // Student exams that have at least one essay answer
        $studentExams = StudentExam::with(['exam', 'answers.question'])
            ->whereHas('exam', fn($q) => $q->where('teacher_id', $teacher->id))
            ->whereHas('answers', function ($q) {
                $q->whereHas('question', fn($q2) => $q2->where('type', 'essay'))
                  ->whereNotNull('answer_text')
                  ->where('answer_text', '!=', '');
            })
            ->latest()
            ->get()
            ->map(function ($se) {
                $se->studentName = optional(\App\Models\Student::find($se->student_id))->name ?? '—';
                $essayAnswers = $se->answers->filter(
                    fn($a) => $a->question && $a->question->type === 'essay' && !empty($a->answer_text)
                );
                $se->pendingCount  = $essayAnswers->where('reviewed', false)->count();
                $se->reviewedCount = $essayAnswers->where('reviewed', true)->count();
                $se->totalEssays   = $essayAnswers->count();
                return $se;
            });

        return view('teacher.essays.index', compact('studentExams'));
    }

    public function essayReview(StudentExam $studentExam)
    {
        $teacher = Teacher::where('user_id', auth()->id())->firstOrFail();

        // Ensure this exam belongs to the teacher
        abort_if($studentExam->exam->teacher_id !== $teacher->id, 403);

        $studentExam->load(['exam', 'answers.question']);
        $studentName = optional(\App\Models\Student::find($studentExam->student_id))->name ?? '—';

        $essayAnswers = $studentExam->answers->filter(
            fn($a) => $a->question && $a->question->type === 'essay' && !empty($a->answer_text)
        )->values();

        return view('teacher.essays.review', compact('studentExam', 'essayAnswers', 'studentName'));
    }

    public function essayGrade(Request $request, \App\Models\StudentAnswer $answer)
    {
        $teacher = Teacher::where('user_id', auth()->id())->firstOrFail();

        // Validate the answer belongs to this teacher's exam
        abort_if(
            $answer->studentExam->exam->teacher_id !== $teacher->id,
            403
        );

        $request->validate([
            'marks_awarded' => 'required|numeric|min:0|max:' . $answer->question->marks,
        ]);

        $answer->update([
            'marks_awarded' => $request->marks_awarded,
            'reviewed'      => true,
        ]);

        // Recalculate total_score for the student exam
        $studentExam = $answer->studentExam;
        $total = $studentExam->answers()->sum('marks_awarded');
        $studentExam->update(['total_score' => $total]);

        return back()->with('success', 'تم تقييم الإجابة بنجاح');
    }

    public function exportReports(Request $request)
    {
        $teacher = Teacher::where('user_id', auth()->id())->firstOrFail();

        $query = StudentExam::with(['exam.questions'])
            ->whereHas('exam', fn($q) => $q->where('teacher_id', $teacher->id));

        if ($request->filled('exam_id')) {
            $query->where('exam_id', $request->exam_id);
        }

        $results = $query->latest()->get()->map(function ($se) {
            $se->studentName = optional(Student::find($se->student_id))->name ?? '—';
            $se->maxScore    = $se->exam ? $se->exam->questions->sum('marks') : 0;
            $se->percentage  = $se->maxScore > 0
                ? round(($se->total_score / $se->maxScore) * 100)
                : 0;
            $se->grade = match (true) {
                $se->percentage >= 90 => 'ممتاز',
                $se->percentage >= 75 => 'جيد جداً',
                $se->percentage >= 60 => 'جيد',
                $se->percentage >= 50 => 'مقبول',
                default               => 'ضعيف',
            };
            return $se;
        });

        $filename = 'نتائج_الطلاب_' . now()->format('Y-m-d') . '.xlsx';

        return Excel::download(new TeacherStudentResultsExport($results), $filename);
    }

    /*
    |--------------------------------------------------------------------------
    | 🤖 AI تحليل ذكي
    |--------------------------------------------------------------------------
    */
    private function generateRecommendations($avgScore, $weakCount, $total, $passRate, $examsCount): array
    {
        $recs = [];

        if ($total === 0) {
            $recs[] = ['type' => 'info',    'icon' => 'fa-info-circle',      'text' => 'لا توجد بيانات كافية بعد. انشر امتحاناً وانتظر تسليم الطلاب لعرض التوصيات.'];
            return $recs;
        }

        // Average score
        if ($avgScore < 50) {
            $recs[] = ['type' => 'danger',  'icon' => 'fa-exclamation-triangle', 'text' => 'متوسط الدرجات منخفض جداً (' . round($avgScore) . '%). يُنصح بمراجعة شاملة للمحتوى وتبسيط المفاهيم الأساسية واستخدام أمثلة توضيحية.'];
        } elseif ($avgScore < 65) {
            $recs[] = ['type' => 'warning', 'icon' => 'fa-chart-line',          'text' => 'المتوسط (' . round($avgScore) . '%) دون المستوى المستهدف. حاول تنويع أساليب الشرح وإضافة أنشطة تفاعلية للتعزيز.'];
        } elseif ($avgScore < 80) {
            $recs[] = ['type' => 'info',    'icon' => 'fa-thumbs-up',           'text' => 'أداء جيد بمتوسط ' . round($avgScore) . '%. يمكن رفع المستوى بتقديم تحديات إضافية للطلاب المتقدمين.'];
        } else {
            $recs[] = ['type' => 'success', 'icon' => 'fa-trophy',              'text' => 'أداء ممتاز بمتوسط ' . round($avgScore) . '%. استمر بنفس المنهجية وشجّع الطلاب على التعمق في المادة.'];
        }

        // Pass rate
        if ($passRate < 60) {
            $recs[] = ['type' => 'danger',  'icon' => 'fa-user-times',          'text' => 'نسبة النجاح ' . $passRate . '% فقط. يُقترح إجراء جلسات مراجعة جماعية قبل الامتحان القادم وتوفير ملاحظات مكتوبة لكل طالب.'];
        } elseif ($passRate < 80) {
            $recs[] = ['type' => 'warning', 'icon' => 'fa-users',               'text' => 'نسبة النجاح ' . $passRate . '%. ركّز على الطلاب الذين يقتربون من حد النجاح بدعم فردي إضافي.'];
        }

        // Weak students
        if ($weakCount >= 5) {
            $recs[] = ['type' => 'warning', 'icon' => 'fa-hand-holding-heart',  'text' => 'يوجد ' . $weakCount . ' طالب بأداء ضعيف. يُنصح بتنظيم مجموعات دعم صغيرة وتخصيص وقت إضافي لهم.'];
        } elseif ($weakCount > 0) {
            $recs[] = ['type' => 'info',    'icon' => 'fa-user-check',          'text' => 'يوجد ' . $weakCount . ' طالب يحتاج متابعة فردية. تواصل معهم مباشرة لفهم نقاط ضعفهم.'];
        }

        // Exams count
        if ($examsCount < 2) {
            $recs[] = ['type' => 'info',    'icon' => 'fa-file-alt',            'text' => 'عدد الامتحانات قليل. إضافة امتحانات قصيرة ودورية تساعد على تتبع التقدم وتعزيز المراجعة المستمرة.'];
        }

        return $recs;
    }

    /*
    |--------------------------------------------------------------------------
    | 🔗 Teacher-Student Assignment
    |--------------------------------------------------------------------------
    */
    public function assignStudentsForm(Teacher $teacher)
    {
        $allStudents = Student::orderBy('name')->get();
        $assignedIds = $teacher->students()->pluck('students.id')->toArray();
        return view('teachers.assign', compact('teacher', 'allStudents', 'assignedIds'));
    }

    public function assignStudentsSave(Request $request, Teacher $teacher)
    {
        $teacher->students()->sync($request->input('student_ids', []));
        return redirect()->route('teachers.index')
            ->with('success', 'تم تحديث الطلاب المرتبطين بالمعلم ' . $teacher->name);
    }

    /*
    |--------------------------------------------------------------------------
    | Admin Functions
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $subjects = Subject::all();
        return view('teachers.create', compact('subjects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'           => 'required',
            'national_id'    => 'required|unique:teachers,national_id|unique:users,email',
            'job_number'     => 'nullable|unique:teachers,job_number',
            'specialization' => 'required',
            'subject_id'     => 'required|exists:subjects,id',
            'tasks'          => 'nullable|string',
            'task_date'      => 'nullable|date',
        ]);

        // 👤 Create login account for the teacher
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->national_id,
            'password' => Hash::make($request->national_id),
            'role'     => 'teacher',
        ]);

        Teacher::create(array_merge($request->except('_token'), ['user_id' => $user->id]));

        return redirect()->route('teachers.index')
            ->with('success', 'تم إضافة المعلم. بيانات الدخول: رقم الهوية ' . $request->national_id . ' وكلمة المرور رقم الهوية.');
    }

    public function show(Teacher $teacher)
    {
        return view('teachers.show', compact('teacher'));
    }

    public function edit(Teacher $teacher)
    {
        $subjects = Subject::all();
        return view('teachers.edit', compact('teacher', 'subjects'));
    }

    public function update(Request $request, Teacher $teacher)
    {
        $request->validate([
            'name' => 'required',
            'national_id' => 'required|unique:teachers,national_id,' . $teacher->id,
            'job_number' => 'nullable|unique:teachers,job_number,' . $teacher->id,
            'specialization' => 'required',
            'subject_id' => 'required|exists:subjects,id',
            'tasks' => 'nullable|string',
            'task_date' => 'nullable|date',
        ]);

        $teacher->update($request->all());

        return redirect()->route('teachers.index')->with('success', 'تم تعديل بيانات المعلم');
    }

    public function destroy(Teacher $teacher)
    {
        $teacher->delete();
        return redirect()->route('teachers.index')->with('success', 'تم حذف المعلم');
    }
}