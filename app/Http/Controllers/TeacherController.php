<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\Subject;
use App\Models\Student;
use App\Models\StudentExam;
use App\Models\Exam;
use App\Models\Question;
use Illuminate\Http\Request;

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

            $teacher = \App\Models\Teacher::where('user_id', auth()->id())->first();

            if (!$teacher) {
                abort(403, 'Teacher not found');
            }

            $teacherId = $teacher->id;

            // 📊 عدد الامتحانات
            $examsCount = Exam::where('teacher_id', $teacherId)->count();

            // 📊 عدد الأسئلة
            $questionsCount = Question::whereHas('exam', function ($q) use ($teacherId) {
                $q->where('teacher_id', $teacherId);
            })->count();

            // ✅ جلب المعلم الصحيح
            $teacher = Teacher::where('user_id', $teacherId)->first();

            // 📊 عدد الطلاب (محسّن)
            $studentsCount = $teacher
                ? Student::where('class_id', $teacher->class_id)->count()
                : 0;

            // 📊 نتائج الطلاب لهذا المعلم فقط
            $results = StudentExam::whereHas('exam', function ($q) use ($teacherId) {
                $q->where('teacher_id', $teacherId);
            })->get();

            // 📊 متوسط الأداء (آمن)
            $averageScore = $results->count() > 0
                ? $results->avg('total_score')
                : 0;

            // ✅ توزيع الأداء (حل المشكلة الأساسية)
            $excellent = $results->where('total_score', '>=', 85)->count();
            $average = $results->whereBetween('total_score', [50, 84])->count();
            $weak = $results->where('total_score', '<', 50)->count();

            // ⚠️ طلاب بحاجة دعم
            $weakStudents = StudentExam::with('student')
                ->whereHas('exam', function ($q) use ($teacherId) {
                    $q->where('teacher_id', $teacherId);
                })
                ->where('total_score', '<', 50)
                ->latest()
                ->take(5)
                ->get();

            // 📘 آخر الامتحانات
            $latestExams = Exam::where('teacher_id', $teacherId)
                ->latest()
                ->take(5)
                ->get();

            // 🤖 AI تحليل ذكي
            $aiMessage = $this->generateAIAdvice($averageScore, $weak);

            return view('teacher.dashboard', compact(
                'examsCount',
                'questionsCount',
                'studentsCount',
                'averageScore',
                'excellent',
                'average',
                'weak',
                'weakStudents',
                'latestExams',
                'aiMessage'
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
    public function reports()
    {
        $results = StudentExam::with('student', 'exam')->latest()->get();

        return view('teacher.reports', compact('results'));
    }

    /*
    |--------------------------------------------------------------------------
    | 🤖 AI تحليل ذكي
    |--------------------------------------------------------------------------
    */
    private function generateAIAdvice($averageScore, $weakCount)
    {
        if ($averageScore < 50) {
            return "⚠️ مستوى الطلاب منخفض، يفضل تبسيط المحتوى واستخدام وسائل بصرية.";
        }

        if ($weakCount > 5) {
            return "💡 يوجد عدد من الطلاب بحاجة دعم، حاول إعطاء تمارين إضافية.";
        }

        if ($averageScore < 75) {
            return "🙂 الأداء متوسط، حاول تنويع طرق الشرح.";
        }

        return "🔥 أداء ممتاز! استمر بنفس الأسلوب.";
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
            'name' => 'required',
            'national_id' => 'required|unique:teachers,national_id',
            'job_number' => 'nullable|unique:teachers,job_number',
            'specialization' => 'required',
            'subject_id' => 'required|exists:subjects,id',
            'tasks' => 'nullable|string',
            'task_date' => 'nullable|date',
        ]);

        Teacher::create($request->all());

        return redirect()->route('teachers.index')->with('success', 'تم إضافة المعلم بنجاح');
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