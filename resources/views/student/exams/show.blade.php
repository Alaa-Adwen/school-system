@extends('layouts.student')

@section('page-title', $exam->title)

@section('content')

    <div class="mb-3 d-flex align-items-center justify-content-between">
        <div>
            <span class="badge bg-primary me-2">{{ $exam->subject->name ?? 'الاختبار' }}</span>
            <span class="badge bg-secondary">{{ $questions->count() }} سؤال</span>
        </div>
        <button type="button" class="btn btn-sm" style="background:#1e3a5f; color:white; border-radius:20px;"
            onclick="startVoiceExam()">
            <i class="fas fa-microphone me-1"></i> قراءة بالصوت مع بلوبيري
        </button>
    </div>

    <form id="exam-form" method="POST" action="{{ route('student.exams.submit', $exam->id) }}">
        @csrf

        @foreach ($questions as $index => $question)
            <div class="card mb-4 shadow-sm" id="question-card-{{ $question->id }}">
                <div class="card-body">

                    <div class="d-flex align-items-start gap-3 mb-3">
                        <span class="badge rounded-pill"
                            style="background:#1e3a5f; font-size:14px; padding:6px 12px; white-space:nowrap;">
                            {{ $index + 1 }}
                        </span>
                        <p class="mb-0 fw-semibold" style="font-size:16px; line-height:1.7;">
                            {{ $question->question_text }}
                        </p>
                    </div>

                    <div class="me-4">

                        {{-- MCQ --}}
                        @if ($question->type === 'mcq')
                            @php
                                $options = is_array($question->options)
                                    ? $question->options
                                    : (json_decode($question->options, true) ?? []);
                                $labels = ['أ', 'ب', 'ج', 'د', 'هـ'];
                            @endphp
                            @foreach ($options as $i => $option)
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="question_{{ $question->id }}"
                                        id="q{{ $question->id }}_opt{{ $i }}" value="{{ $option }}">
                                    <label class="form-check-label" for="q{{ $question->id }}_opt{{ $i }}">
                                        <strong>{{ $labels[$i] ?? $i + 1 }}.</strong> {{ $option }}
                                    </label>
                                </div>
                            @endforeach

                            {{-- True/False --}}
                        @elseif($question->type === 'true_false')
                            <div class="d-flex gap-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="question_{{ $question->id }}"
                                        id="q{{ $question->id }}_true" value="true">
                                    <label class="form-check-label text-success fw-semibold"
                                        for="q{{ $question->id }}_true">
                                        ✓ صح
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="question_{{ $question->id }}"
                                        id="q{{ $question->id }}_false" value="false">
                                    <label class="form-check-label text-danger fw-semibold"
                                        for="q{{ $question->id }}_false">
                                        ✗ خطأ
                                    </label>
                                </div>
                            </div>

                            {{-- Open --}}
                        @else
                            <textarea class="form-control" name="question_{{ $question->id }}" rows="3" placeholder="اكتب إجابتك هنا..."></textarea>
                        @endif

                    </div>

                    <div class="text-end mt-2">
                        <small class="text-muted">
                            <i class="fas fa-star me-1" style="color:#f59e0b;"></i>
                            {{ $question->marks }} درجة
                        </small>
                    </div>

                </div>
            </div>
        @endforeach

        <div class="text-center mt-4 mb-5">
            <button type="submit" class="btn btn-lg px-5"
                style="background: linear-gradient(135deg,#1e3a5f,#2d6a9f); color:white; border-radius:12px;">
                <i class="fas fa-paper-plane me-2"></i>
                تسليم الاختبار
            </button>
        </div>

    </form>

@endsection

@push('scripts')
    @php
        $bbQuestionsData = $questions->map(function ($q) {
            $opts = is_array($q->options) ? $q->options : json_decode($q->options, true);
            return [
                'id' => $q->id,
                'text' => $q->question_text,
                'type' => $q->type,
                'options' => $opts ?? [],
                'marks' => $q->marks,
            ];
        })->values();
    @endphp
    <script>
        // ── Build questions payload for Blueberry ──────────────────────────────────
        const bbQuestions = @json($bbQuestionsData);

        const bbExamTitle = @json($exam->title);

        // Auto-start Blueberry exam mode when page loads
        window.addEventListener('load', () => {
            window.startBlueberryExam(bbQuestions, bbExamTitle);
        });

        // Button: re-read the current question
        function startVoiceExam() {
            window.readCurrentQuestion();
        }
    </script>
@endpush
