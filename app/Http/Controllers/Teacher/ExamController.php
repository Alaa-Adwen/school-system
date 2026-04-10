<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\Teacher;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    private function teacherId(): int
    {
        return Teacher::where('user_id', auth()->id())->value('id') ?? auth()->id();
    }

    public function index()
    {
        $exams = Exam::where('teacher_id', $this->teacherId())->latest()->get();
        return view('teacher.exams.index', compact('exams'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('teacher.exams.create');
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'total_marks' => 'required|integer|min:1',
            'duration'    => 'nullable|integer|min:1|max:300',
            'start_time'  => 'required|date',
            'end_time'    => 'required|date|after:start_time',
        ]);

        Exam::create([
            'title'       => $request->title,
            'description' => $request->description,
            'teacher_id'  => $this->teacherId(),
            'total_marks' => $request->total_marks,
            'duration'    => $request->duration ?: null,
            'start_time'  => $request->start_time,
            'end_time'    => $request->end_time,
            'status'      => 'draft',
        ]);

        return redirect()
            ->route('teacher.exams.index')
            ->with('success', 'تم إنشاء الامتحان بنجاح');
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
// عرض الفورم لتعديل الامتحان
public function edit(Exam $exam)
{
    return view('teacher.exams.edit', compact('exam'));
}

// تحديث الامتحان بعد التعديل
public function update(Request $request, Exam $exam)
{
    $request->validate([
        'title'       => 'required|string|max:255',
        'description' => 'nullable|string',
        'total_marks' => 'required|integer|min:1',
        'duration'    => 'nullable|integer|min:1|max:300',
        'start_time'  => 'required|date',
        'end_time'    => 'required|date|after:start_time',
        'status'      => 'required|in:draft,published',
    ]);

    $exam->update([
        'title'       => $request->title,
        'description' => $request->description,
        'total_marks' => $request->total_marks,
        'duration'    => $request->duration ?: null,
        'start_time'  => $request->start_time,
        'end_time'    => $request->end_time,
        'status'      => $request->status,
    ]);

    return redirect()->route('teacher.exams.index')->with('success', 'تم تعديل الامتحان بنجاح');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Exam $exam)
    {
        // Delete answers → student exams → questions → exam
        foreach ($exam->studentExams as $studentExam) {
            $studentExam->answers()->delete();
        }
        $exam->studentExams()->delete();
        $exam->questions()->delete();
        $exam->delete();

        return redirect()
            ->route('teacher.exams.index')
            ->with('success', 'تم حذف الامتحان بنجاح');
    }


}
