<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\Student;
use App\Models\StudentAnswer;
use App\Models\StudentExam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExamController extends Controller
{

    /*
    |--------------------------------------------------
    | عرض الامتحانات
    |--------------------------------------------------
    */
    public function index()
    {
        $student = Student::where('user_id', auth()->id())->first();

        if (!$student) {
            return "❌ لا يوجد طالب";
        }

        // Show only exams from teachers assigned to this student
        $teacherIds = $student->teachers()->pluck('teachers.id');

        $exams = Exam::whereIn('teacher_id', $teacherIds)
            ->where('status', 'published')
            ->latest()
            ->get();

        return view('student.exams.index', compact('exams'));
    }

    /*
    |--------------------------------------------------
    | عرض الامتحان
    |--------------------------------------------------
    */
    public function show($id)
    {
        $exam = Exam::with('questions')->findOrFail($id);

        $student = Student::where('user_id', Auth::id())->first();

        if (!$student) {
            return "❌ الطالب غير موجود";
        }

        // Ensure the exam belongs to a teacher assigned to this student
        $assignedTeacherIds = $student->teachers()->pluck('teachers.id');
        if (!$assignedTeacherIds->contains($exam->teacher_id)) {
            abort(403, 'غير مصرح لك بهذا الامتحان');
        }

        $level = $student->learning_level ?? 'medium';
        $type = $student->disability_type ?? 'learning';

        // 🎯 فلترة ذكية
        $questions = $exam->questions
            ->where('difficulty', $level)
            ->where('learning_type', $type);

        // fallback لو ما في
        if ($questions->isEmpty()) {
            $questions = $exam->questions->where('difficulty', $level);
        }

        if ($questions->isEmpty()) {
            $questions = $exam->questions;
        }

        return view('student.exams.show', [
            'exam' => $exam,
            'questions' => $questions
        ]);
    }

    /*
    |--------------------------------------------------
    | تسليم الامتحان (🔥 الذكاء هنا)
    |--------------------------------------------------
    */
    public function submit(Request $request, $exam_id)
    {
        $exam = Exam::with('questions')->findOrFail($exam_id);

        $student = Student::where('user_id', Auth::id())->first();

        if (!$student) {
            return "❌ الطالب غير موجود";
        }

        // ⏱️ بداية الوقت
        $startTime = microtime(true);

        $studentExam = StudentExam::create([
            'exam_id' => $exam->id,
            'student_id' => $student->id,
            'total_score' => 0,
        ]);

        $totalScore = 0;
        $correctAnswers = 0;
        $totalQuestions = count($exam->questions);

        foreach ($exam->questions as $question) {

            $answer = $request->input('question_' . $question->id);
            $marks = 0;

            if (in_array($question->type, ['mcq', 'true_false'])) {

                $studentAnswer = strtolower(trim($answer));
                $correctAnswer = strtolower(trim($question->correct_answer));

                if ($studentAnswer == $correctAnswer) {
                    $marks = $question->marks;
                    $correctAnswers++;
                }
            }

            StudentAnswer::create([
                'student_exam_id' => $studentExam->id,
                'question_id' => $question->id,
                'answer_text' => $answer,
                'marks_awarded' => $marks,
            ]);

            $totalScore += $marks;
        }

        $studentExam->update([
            'total_score' => $totalScore
        ]);

        // ⏱️ نهاية الوقت
        $endTime = microtime(true);
        $responseTime = round($endTime - $startTime, 2);

        // 🎯 حساب الأداء الحقيقي
        $accuracy = $totalQuestions > 0
            ? round(($correctAnswers / $totalQuestions) * 100, 2)
            : 0;

        $errorRate = 100 - $accuracy;

        // 🔥 تحديث بيانات الطالب (أهم خطوة)
        $student->update([
            'accuracy' => $accuracy,
            'error_rate' => $errorRate,
            'response_time' => $responseTime
        ]);

        return redirect()->route('student.results')
            ->with('success', 'تم تسليم الامتحان وتحليل أدائك بنجاح 🤖');
    }

    /*
    |--------------------------------------------------
    | النتائج
    |--------------------------------------------------
    */
    public function results()
    {
        $student = Student::where('user_id', auth()->id())->first();

        if (!$student) {
            return "❌ الطالب غير موجود";
        }

        $results = StudentExam::with('exam')
            ->where('student_id', $student->id)
            ->latest()
            ->get()
            ->unique('exam_id');

        return view('student.exams.results', compact('results'));
    }

    /*
    |--------------------------------------------------
    | عرض نتيجة مفصلة
    |--------------------------------------------------
    */
    public function result($id)
    {
        $studentExam = StudentExam::with('answers.question', 'exam')
            ->findOrFail($id);

        return view('student.exams.result', compact('studentExam'));
    }

}