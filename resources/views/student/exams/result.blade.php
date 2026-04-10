@extends('layouts.student')

@section('page-title', 'مراجعة: ' . $studentExam->exam->title)

@section('content')

    @php
        $answers = $studentExam->answers;
        $totalScore = $studentExam->total_score;
        $maxScore = $answers->sum(fn($a) => $a->question->marks ?? 0);
        $pct = $maxScore > 0 ? round(($totalScore / $maxScore) * 100) : 0;
        $color = $pct >= 75 ? '#16a34a' : ($pct >= 60 ? '#f59e0b' : '#dc2626');
    @endphp

    {{-- Score Card --}}
    <div class="card mb-4 shadow-sm text-center py-4" style="border-top: 4px solid {{ $color }};">
        <div class="fs-1 fw-black mb-1" style="color:{{ $color }};">
            {{ $totalScore }} / {{ $maxScore }}
        </div>
        <div class="text-muted">{{ $pct }}%</div>
        <div class="mt-2">
            @if ($pct >= 90)
                <span class="badge bg-success fs-6">ممتاز 🏆</span>
            @elseif($pct >= 75)
                <span class="badge bg-primary fs-6">جيد جداً ⭐</span>
            @elseif($pct >= 60)
                <span class="badge bg-warning text-dark fs-6">جيد 👍</span>
            @else
                <span class="badge bg-danger fs-6">بحاجة لمراجعة 📚</span>
            @endif
        </div>

        <div class="mt-3">
            <button type="button" class="btn btn-sm px-4" style="background:#1e3a5f; color:white; border-radius:20px;"
                onclick="readReview()">
                <i class="fas fa-microphone me-1"></i> اسمع المراجعة الصوتية
            </button>
        </div>
    </div>

    {{-- Questions --}}
    @foreach ($answers as $index => $answer)
        @php
            $question = $answer->question;
            $isPendingReview = $question->type === 'essay'
                && !$answer->reviewed
                && !empty($answer->answer_text);
            $isCorrect = $answer->marks_awarded > 0;
            $opts = is_array($question->options) ? $question->options : json_decode($question->options, true);
            $keyLabels = ['A' => 'أ', 'B' => 'ب', 'C' => 'ج', 'D' => 'د', 'E' => 'هـ'];
            $borderColor = $isPendingReview ? '#f59e0b' : ($isCorrect ? '#16a34a' : '#dc2626');
        @endphp
        <div class="card mb-3 shadow-sm" style="border-right: 4px solid {{ $borderColor }};">
            <div class="card-body">

                <div class="d-flex align-items-start gap-3 mb-2">
                    <span class="badge rounded-pill"
                        style="background:{{ $borderColor }}; padding:6px 12px;">
                        {{ $isPendingReview ? '⏳' : ($isCorrect ? '✓' : '✗') }}
                    </span>
                    <p class="mb-0 fw-semibold" style="font-size:15px; line-height:1.7;">
                        {{ $question->question_text }}
                    </p>
                </div>

                {{-- MCQ Options --}}
                @if (!empty($opts))
                    <div class="me-4 mb-3">
                        @foreach ($opts as $i => $opt)
                            @php
                                $label = $keyLabels[$i] ?? $i;
                                // correct_answer and answer_text both store the key (A/B/C/D)
                                $isStudentAnswer = strtolower(trim($answer->answer_text)) === strtolower(trim($i));
                                $isCorrectAnswer = strtolower(trim($question->correct_answer)) === strtolower(trim($i));
                            @endphp
                            <div class="d-flex align-items-center gap-2 mb-1 px-2 py-1 rounded"
                                style="
                    background: {{ $isCorrectAnswer ? 'rgba(22,163,74,0.1)' : ($isStudentAnswer && !$isCorrectAnswer ? 'rgba(220,38,38,0.08)' : 'transparent') }};
                    border: 1px solid {{ $isCorrectAnswer ? '#16a34a' : ($isStudentAnswer && !$isCorrectAnswer ? '#dc2626' : 'transparent') }};
                 ">
                                <strong style="color:#1e3a5f;">{{ $label }}.</strong>
                                <span>{{ $opt }}</span>
                                @if ($isCorrectAnswer)
                                    <i class="fas fa-check-circle text-success ms-auto"></i>
                                @elseif($isStudentAnswer)
                                    <i class="fas fa-times-circle text-danger ms-auto"></i>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- Answer Summary --}}
                <div class="me-4">
                    @if($isPendingReview)
                        <div class="alert alert-warning py-2 mb-1">
                            <i class="fas fa-hourglass-half me-1"></i>
                            <strong>يتم مراجعتها</strong> — سيتم تقييم إجابتك من قِبل المعلم قريباً
                        </div>
                        <div class="small text-muted mb-1">
                            إجابتك:
                            <span class="fw-semibold text-dark">{{ $answer->answer_text }}</span>
                        </div>
                    @else
                        <div class="small text-muted mb-1">
                            إجابتك:
                            <span class="fw-semibold" style="color:{{ $isCorrect ? '#16a34a' : '#dc2626' }};">
                                {{ $answer->answer_text ?: '(لا توجد إجابة)' }}
                            </span>
                        </div>
                        @if (!$isCorrect && $question->type !== 'essay')
                            <div class="small text-muted">
                                الإجابة الصحيحة:
                                <span class="fw-semibold text-success">
                                    {{ $question->correct_answer }}
                                </span>
                            </div>
                        @endif
                    @endif
                </div>

                <div class="text-end">
                    <small style="color:{{ $borderColor }};">
                        @if($isPendingReview)
                            — / {{ $question->marks }} درجة (قيد المراجعة)
                        @else
                            {{ $answer->marks_awarded }} / {{ $question->marks }} درجة
                        @endif
                    </small>
                </div>

            </div>
        </div>
    @endforeach

    <div class="text-center mt-4 mb-5">
        <a href="{{ route('student.results') }}" class="btn px-5"
            style="background:#1e3a5f; color:white; border-radius:12px;">
            <i class="fas fa-arrow-right me-2"></i>
            العودة للنتائج
        </a>
    </div>

@endsection

@push('scripts')
    @php
        $bbAnswersData = $answers->map(function ($a) {
            $q = $a->question;
            $opts = is_array($q->options) ? $q->options : json_decode($q->options, true);
            $isPendingReview = $q->type === 'essay'
                && !$a->reviewed
                && !empty($a->answer_text);
            return [
                'question_text'     => $q->question_text,
                'question_type'     => $q->type,
                'options'           => $opts ?? [],
                'student_answer'    => $a->answer_text ?? '',
                'correct_answer'    => $q->correct_answer,
                'marks_awarded'     => $a->marks_awarded,
                'marks_total'       => $q->marks,
                'is_correct'        => $a->marks_awarded > 0,
                'is_pending_review' => $isPendingReview,
            ];
        })->values();
    @endphp
    <script>
        const bbReviewData = {
            exam_title: @json($studentExam->exam->title),
            total_score: {{ $totalScore }},
            max_score: {{ $maxScore }},
            answers: @json($bbAnswersData)
        };

        // Register review data with Blueberry on load — auto-reads score + wrong answers
        window.addEventListener('load', () => {
            fetch('http://127.0.0.1:5000/results/detail', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ review_data: bbReviewData })
            }).catch(() => {});
        });

        // Button: re-read the review
        function readReview() {
            fetch('http://127.0.0.1:5000/results/detail/read', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({})
            }).catch(() => {});
        }
    </script>
@endpush
