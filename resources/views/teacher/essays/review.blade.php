@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h3 class="mb-0">📝 مراجعة إجابات <span style="color:#1e3a5f;">{{ $studentName }}</span></h3>
            <small class="text-muted">{{ $studentExam->exam->title ?? '' }}</small>
        </div>
        <a href="{{ route('teacher.essays.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-right me-1"></i> رجوع
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Progress bar --}}
    @php
        $total    = $essayAnswers->count();
        $reviewed = $essayAnswers->where('reviewed', true)->count();
        $pct      = $total > 0 ? round($reviewed / $total * 100) : 0;
    @endphp
    <div class="card shadow-sm mb-4">
        <div class="card-body py-3">
            <div class="d-flex justify-content-between mb-1">
                <span class="fw-semibold">تقدم المراجعة</span>
                <span class="text-muted">{{ $reviewed }} / {{ $total }} تمت مراجعتها</span>
            </div>
            <div class="progress" style="height:10px;">
                <div class="progress-bar bg-success" style="width:{{ $pct }}%;"></div>
            </div>
        </div>
    </div>

    @forelse($essayAnswers as $answer)
        @php
            $q          = $answer->question;
            $isReviewed = $answer->reviewed;
        @endphp

        <div class="card mb-4 shadow-sm" id="answer-card-{{ $answer->id }}"
             style="border-right: 4px solid {{ $isReviewed ? '#16a34a' : '#f59e0b' }};">
            <div class="card-body">

                {{-- Header --}}
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge" style="background:{{ $isReviewed ? '#16a34a' : '#f59e0b' }}; color:white; font-size:13px;">
                            {{ $isReviewed ? '✓ تمت المراجعة' : '⏳ تنتظر المراجعة' }}
                        </span>
                        @if($isReviewed)
                            <span class="text-muted small">درجة: <strong>{{ $answer->marks_awarded }}</strong> / {{ $q->marks }}</span>
                        @endif
                    </div>
                    <small class="text-muted">{{ $q->marks }} درجة</small>
                </div>

                {{-- Question text --}}
                <p class="fw-semibold mb-3" style="font-size:15px; line-height:1.8;">
                    {{ $q->question_text }}
                </p>

                {{-- Student answer --}}
                <div class="bg-light rounded p-3 mb-4" style="border-right: 3px solid #6b7280;">
                    <div class="text-muted small mb-1">
                        <i class="fas fa-user me-1"></i> إجابة الطالب:
                    </div>
                    <p class="mb-0" style="line-height:1.9;">{{ $answer->answer_text ?: '(لا توجد إجابة)' }}</p>
                </div>

                {{-- Grading form --}}
                <form action="{{ route('teacher.essays.grade', $answer->id) }}" method="POST"
                      class="d-flex align-items-center gap-3 flex-wrap">
                    @csrf
                    <label class="fw-semibold text-nowrap">الدرجة المُعطاة:</label>
                    <input type="number" name="marks_awarded"
                           class="form-control @error('marks_awarded') is-invalid @enderror"
                           style="max-width:100px;"
                           min="0" max="{{ $q->marks }}"
                           value="{{ $answer->marks_awarded }}" required>
                    <span class="text-muted">/ {{ $q->marks }}</span>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check me-1"></i>
                        {{ $isReviewed ? 'تحديث' : 'تأكيد المراجعة' }}
                    </button>
                    @if($isReviewed)
                        <span class="text-success small">
                            <i class="fas fa-check-circle me-1"></i>تمت المراجعة
                        </span>
                    @endif
                    @error('marks_awarded')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </form>

            </div>
        </div>
    @empty
        <div class="alert alert-info text-center">لا توجد أسئلة مقالية في هذا الامتحان</div>
    @endforelse

    @if($total > 0 && $reviewed === $total)
        <div class="alert alert-success text-center fw-semibold">
            <i class="fas fa-trophy me-2"></i>
            تمت مراجعة جميع الأسئلة المقالية لهذا الطالب
        </div>
    @endif

</div>
@endsection
