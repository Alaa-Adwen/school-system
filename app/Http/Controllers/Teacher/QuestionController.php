<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\Question;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    public function index($exam_id)
    {
        $exam = Exam::with('questions')->findOrFail($exam_id);
        return view('teacher.questions.index', compact('exam'));
    }

    public function create(Exam $exam)
    {
        $usedMarks      = $exam->questions()->sum('marks');
        $remainingMarks = $exam->total_marks - $usedMarks;
        return view('teacher.questions.create', compact('exam', 'remainingMarks'));
    }

    public function store(Request $request, Exam $exam)
    {
        $data = $request->validate([
            'question_text'  => 'required|string',
            'type'           => 'required|in:mcq,true_false,essay',
            'marks'          => 'required|integer|min:1',
            'correct_answer' => 'nullable|string',
            'options'        => 'nullable|array',
        ]);

        $usedMarks      = $exam->questions()->sum('marks');
        $remainingMarks = $exam->total_marks - $usedMarks;

        if ($data['marks'] > $remainingMarks) {
            return back()->withInput()->withErrors([
                'marks' => "الدرجات المدخلة ({$data['marks']}) تتجاوز المتبقي ({$remainingMarks}) من إجمالي درجات الامتحان ({$exam->total_marks})",
            ]);
        }

        if ($data['type'] !== 'mcq') {
            $data['options'] = null;
        }

        if ($data['type'] === 'essay') {
            $data['correct_answer'] = null;
        }

        $data['exam_id'] = $exam->id;

        Question::create($data);

        return redirect()->back()->with('success', 'تم إضافة السؤال بنجاح');
    }

    public function edit(Question $question)
    {
        $exam           = $question->exam;
        $usedMarks      = $exam->questions()->where('id', '!=', $question->id)->sum('marks');
        $remainingMarks = $exam->total_marks - $usedMarks;
        return view('teacher.questions.edit', compact('question', 'exam', 'remainingMarks'));
    }

    public function update(Request $request, Question $question)
    {
        $data = $request->validate([
            'question_text'  => 'required|string',
            'type'           => 'required|in:mcq,true_false,essay',
            'marks'          => 'required|integer|min:1',
            'correct_answer' => 'nullable|string',
            'options'        => 'nullable|array',
        ]);

        $exam           = $question->exam;
        $usedMarks      = $exam->questions()->where('id', '!=', $question->id)->sum('marks');
        $remainingMarks = $exam->total_marks - $usedMarks;

        if ($data['marks'] > $remainingMarks) {
            return back()->withInput()->withErrors([
                'marks' => "الدرجات المدخلة ({$data['marks']}) تتجاوز المتبقي ({$remainingMarks}) من إجمالي درجات الامتحان ({$exam->total_marks})",
            ]);
        }

        if ($data['type'] !== 'mcq') {
            $data['options'] = null;
        }

        if ($data['type'] === 'essay') {
            $data['correct_answer'] = null;
        }

        $question->update($data);

        return redirect()->back()->with('success', 'تم تعديل السؤال بنجاح');
    }

    public function destroy(Question $question)
    {
        $examId = $question->exam_id;
        $question->delete();

        return redirect()
            ->route('teacher.questions.index', $examId)
            ->with('success', 'تم حذف السؤال بنجاح');
    }
}
