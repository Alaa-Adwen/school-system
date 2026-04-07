@php
    $attempt = \App\Models\StudentExam::where('exam_id', $exam->id)
        ->where('student_id', auth()->user()->student->id)
        ->latest()
        ->first();
@endphp

@if ($attempt)
    <span class="badge bg-success">تم تقديم الاختبار</span>

    <a href="{{ route('student.exams.show', $exam->id) }}" class="btn btn-warning btn-sm">
        إعادة المحاولة
    </a>
@else
    <a href="{{ route('student.exams.show', $exam->id) }}" class="btn btn-primary btn-sm">
        حل الامتحان
    </a>
@endif