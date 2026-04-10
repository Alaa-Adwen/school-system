<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Semester;
use App\Models\SchoolClass;
use App\Models\Course;
use App\Models\Exam;
use App\Models\StudentExam;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{

    /*
    |------------------------------------------------------------------
    | 🎓 Dashboard ذكي + AI + توصيات 🔥
    |------------------------------------------------------------------
    */
    public function dashboard()
    {
        $student = Student::where('user_id', auth()->id())->first();

        if (!$student) {
            abort(404, 'لا يوجد طالب مرتبط بهذا الحساب');
        }

        // 🧠 بيانات الطالب
        $response_time = $student->response_time ?? 2;
        $accuracy = $student->accuracy ?? 70;
        $error_rate = $student->error_rate ?? 30;

        // 🧠 مسار Python
        $path = base_path('ai/predict.py');
        $python = "\"C:\\Users\\MSI-15\\AppData\\Local\\Programs\\Python\\Python311\\python.exe\"";

        // ⚡ تنفيذ AI
        $command = "$python \"$path\" $response_time $accuracy $error_rate";
        $output = shell_exec($command . " 2>&1");

        // 🧼 تنظيف الإخراج
        $output = trim($output);

        $level = 'medium';
        $type = 'learning';

        if ($output) {
            // أخذ آخر سطر فقط (لتجنب warnings)
            $lines = explode("\n", $output);
            $lastLine = trim(end($lines));

            if (str_contains($lastLine, ',')) {
                $result = explode(",", $lastLine);

                if (count($result) == 2) {
                    $level = strtolower(trim($result[0]));
                    $type = strtolower(trim($result[1]));
                }
            }
        }

        // 🔥 تحديث الطالب
        $student->update([
            'learning_level' => $level,
            'disability_type' => $type
        ]);

        /*
        |--------------------------------------------------------------
        | 🎯 توصية الكورسات الذكية (نسخة احترافية)
        |--------------------------------------------------------------
        */

        // 1️⃣ جلب مواد الطالب حسب الصف
        $courses = Course::where('class_id', $student->class_id)->get();

        // 2️⃣ فلترة ذكية حسب AI (مش من DB)
        if ($courses->isNotEmpty()) {

            // مثال: لو الطالب ضعيف → نعطي مواد أسهل (أقدم)
            if ($level == 'low') {
                $courses = $courses->sortBy('created_at');
            }

            // لو متوسط
            elseif ($level == 'medium') {
                $courses = $courses->shuffle();
            }

            // لو ممتاز → مواد أحدث / أصعب
            elseif ($level == 'high') {
                $courses = $courses->sortByDesc('created_at');
            }

            // أخذ أفضل 6 فقط
            $courses = $courses->take(6);
        }

        // 3️⃣ fallback
        if ($courses->isEmpty()) {
            $courses = Course::latest()->take(6)->get();
        }
        /*
        |--------------------------------------------------------------
        | 📊 إحصائيات الطالب
        |--------------------------------------------------------------
        */

        $examsCount = Exam::where('class_id', $student->class_id)->count();

        $resultsCount = StudentExam::where('student_id', $student->id)->count();

        return view('student.dashboard', compact(
            'student',
            'level',
            'type',
            'courses',
            'examsCount',
            'resultsCount'
        ));
    }

    /*
    |------------------------------------------------------------------
    | عرض الطلاب
    |------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        $students = Student::when($request->search, function ($query) use ($request) {
            return $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('national_id', 'like', '%' . $request->search . '%');
        })->paginate(10);

        $classes = SchoolClass::all();
        $semesters = Semester::all();

        return view('students.index', compact('students', 'classes', 'semesters'));
    }

    /*
    |------------------------------------------------------------------
    | إنشاء طالب
    |------------------------------------------------------------------
    */
    public function create()
    {
        $semesters = Semester::all();
        $classes = SchoolClass::all();

        return view('students.create', compact('semesters', 'classes'));
    }

    /*
    |------------------------------------------------------------------
    | تخزين طالب + AI 🔥
    |------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'name'            => 'required',
            'national_id'     => 'required|unique:students,national_id',
            'academic_number' => 'required|unique:students,academic_number|unique:users,email',
            'gender'          => 'required',
            'birth_date'      => 'required|date',
            'semester_id'     => 'required|exists:semesters,id',
            'class_id'        => 'required|exists:classes,id',
        ]);

        // 🧠 بيانات أولية
        $response_time = 2;
        $accuracy = 70;
        $error_rate = 30;

        $path = base_path('ai/predict.py');
        $python = "\"C:\\Users\\MSI-15\\AppData\\Local\\Programs\\Python\\Python311\\python.exe\"";

        $command = "$python \"$path\" $response_time $accuracy $error_rate";
        $output = shell_exec($command . " 2>&1");

        $level = 'medium';
        $disability = 'learning';

        if ($output) {
            $lines = explode("\n", $output);
            $lastLine = trim(end($lines));

            if (str_contains($lastLine, ',')) {
                $result = explode(",", $lastLine);

                if (count($result) == 2) {
                    $level = strtolower(trim($result[0]));
                    $disability = strtolower(trim($result[1]));
                }
            }
        }

        // 💾 حفظ الطالب
        $student = new Student();

        // 👤 Create login account for the student
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->academic_number,
            'password' => Hash::make($request->national_id),
            'role'     => 'student',
        ]);

        $student->name            = $request->name;
        $student->national_id     = $request->national_id;
        $student->academic_number = $request->academic_number;
        $student->user_id         = $user->id;
        $student->gender          = $request->gender;
        $student->birth_date      = $request->birth_date;
        $student->semester_id     = $request->semester_id;
        $student->class_id        = $request->class_id;

        // 🧠 AI
        $student->learning_level  = $level;
        $student->disability_type = $disability;

        // 📊 بيانات التحليل
        $student->response_time = $response_time;
        $student->accuracy      = $accuracy;
        $student->error_rate    = $error_rate;

        $student->save();

        return redirect()->route('students.index')
            ->with('success', 'تم إضافة الطالب. بيانات الدخول: الرقم الأكاديمي ' . $request->academic_number . ' وكلمة المرور رقم الهوية.');
    }

    /*
    |------------------------------------------------------------------
    | عرض طالب
    |------------------------------------------------------------------
    */
    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    /*
    |------------------------------------------------------------------
    | تعديل طالب
    |------------------------------------------------------------------
    */
    public function edit(Student $student)
    {
        $semesters = Semester::all();
        $classes = SchoolClass::all();

        return view('students.edit', compact('student', 'semesters', 'classes'));
    }

    /*
    |------------------------------------------------------------------
    | تحديث طالب
    |------------------------------------------------------------------
    */
    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name' => 'required',
            'national_id' => 'required|unique:students,national_id,' . $student->id,
            'gender' => 'required',
            'birth_date' => 'required|date',
            'semester_id' => 'required|exists:semesters,id',
            'class_id' => 'required|exists:classes,id',
        ]);

        $student->update($request->all());

        return redirect()->route('students.index')
            ->with('success', 'تم تعديل بيانات الطالب');
    }

    /*
    |------------------------------------------------------------------
    | حذف طالب
    |------------------------------------------------------------------
    */
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'تم حذف الطالب');
    }
}