<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $exams = Exam::where('teacher_id', auth()->id())->latest()->get();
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
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
        ]);

        Exam::create([
            'title' => $request->title,
            'description' => $request->description,
            'teacher_id' => auth()->id(),
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'status' => 'draft',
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
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'total_marks' => 'required|integer',
        'start_time' => 'required|date',
        'end_time' => 'required|date|after:start_time',
        'status' => 'required|in:draft,published',
    ]);

    $exam->update($request->all());

    return redirect()->route('teacher.exams.index')->with('success', 'تم تعديل الامتحان بنجاح');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Exam $exam)
    {
        $exam->questions()->delete();
        $exam->delete();

        return redirect()
            ->route('teacher.exams.index')
            ->with('success', 'تم حذف الامتحان بنجاح');
    }


}
