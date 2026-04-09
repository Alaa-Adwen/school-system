@extends('layouts.student')

@section('content')

<div class="container mt-4">

    <h3 class="mb-4 text-center">📋 الاختبارات المتاحة</h3>

    @if ($exams->isEmpty())
        <div class="alert alert-info text-center">لا توجد اختبارات متاحة حالياً</div>
    @else
        <div class="row">
            @foreach ($exams as $exam)
                @php
                    $currentStudent = \App\Models\Student::where('user_id', auth()->id())->first();
                    $attempt = $currentStudent
                        ? \App\Models\StudentExam::where('exam_id', $exam->id)
                            ->where('student_id', $currentStudent->id)
                            ->latest()
                            ->first()
                        : null;
                @endphp

                <div class="col-md-6 mb-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">{{ $exam->title }}</h5>
                            <p class="text-muted mb-3">الدرجة الكاملة: {{ $exam->total_marks }}</p>

                            @if ($attempt)
                                <span class="badge bg-success mb-2">تم تقديم الاختبار</span><br>
                                <a href="{{ route('student.exams.show', $exam->id) }}" class="btn btn-warning btn-sm">
                                    إعادة المحاولة
                                </a>
                            @else
                                <a href="{{ route('student.exams.show', $exam->id) }}" class="btn btn-primary btn-sm">
                                    حل الامتحان
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</div>

@endsection

@push('scripts')
    @php
        $bbExamList = $exams->map(fn($e) => ['id' => $e->id, 'title' => $e->title])->values();
    @endphp
    <script>
        const bbExamList = @json($bbExamList);

        window.addEventListener('load', () => {
            fetch('http://127.0.0.1:5000/exam/list', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ exams: bbExamList })
            }).catch(() => {});
        });
    </script>
@endpush
