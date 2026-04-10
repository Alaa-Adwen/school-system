@extends('layouts.student')

@section('page-title', $exam->title)

@section('content')

    <div class="mb-3 d-flex align-items-center justify-content-between">
        <div>
            <span class="badge bg-primary me-2">{{ $exam->subject->name ?? 'الاختبار' }}</span>
            <span class="badge bg-secondary">{{ $questions->count() }} سؤال</span>
        </div>
        <div class="d-flex align-items-center gap-2">
            @if($exam->duration)
                <div id="exam-timer" class="badge fs-6 px-3 py-2"
                     style="background:#1e3a5f; color:white; border-radius:12px; min-width:90px;">
                    <i class="fas fa-clock me-1"></i>
                    <span id="timer-display">{{ gmdate('H:i:s', $exam->duration * 60) }}</span>
                </div>
            @endif
            <button type="button" class="btn btn-sm" style="background:#1e3a5f; color:white; border-radius:20px;"
                onclick="startVoiceExam()">
                <i class="fas fa-microphone me-1"></i> قراءة بالصوت مع بلوبيري
            </button>
        </div>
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

                        {{-- Resolve effective type: detect true_false from correct_answer when type defaulted to mcq --}}
                        @php
                            $options = is_array($question->options)
                                ? $question->options
                                : (json_decode($question->options, true) ?? []);
                            $keyLabels = ['A' => 'أ', 'B' => 'ب', 'C' => 'ج', 'D' => 'د', 'E' => 'هـ'];
                            $effectiveType = $question->type;
                            if ($effectiveType === 'mcq' && empty($options) && in_array($question->correct_answer, ['true', 'false', null])) {
                                $effectiveType = empty($options) && $question->correct_answer !== null ? 'true_false' : 'essay';
                            }
                            // Force true_false if correct_answer is true/false and no options
                            if (empty($options) && in_array($question->correct_answer, ['true', 'false'])) {
                                $effectiveType = 'true_false';
                            }
                        @endphp

                        {{-- MCQ --}}
                        @if ($effectiveType === 'mcq' && !empty($options))
                            @foreach ($options as $i => $option)
                                <div class="form-check mb-2">
                                    {{-- value = key (A/B/C/D) so it matches correct_answer in DB --}}
                                    <input class="form-check-input" type="radio" name="question_{{ $question->id }}"
                                        id="q{{ $question->id }}_opt{{ $i }}" value="{{ $i }}">
                                    <label class="form-check-label" for="q{{ $question->id }}_opt{{ $i }}">
                                        <strong>{{ $keyLabels[$i] ?? $i }}.</strong> {{ $option }}
                                    </label>
                                </div>
                            @endforeach

                            {{-- True/False --}}
                        @elseif($effectiveType === 'true_false')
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
            $opts = $opts ?? [];
            // Resolve effective type so Blueberry reads it correctly
            $type = $q->type;
            if (empty($opts) && in_array($q->correct_answer, ['true', 'false'])) {
                $type = 'true_false';
            }
            return [
                'id'      => $q->id,
                'text'    => $q->question_text,
                'type'    => $type,
                'options' => $opts,
                'marks'   => $q->marks,
            ];
        })->values();
    @endphp
    <script>
        // ── Build questions payload for Blueberry ──────────────────────────────────
        const bbQuestions = @json($bbQuestionsData);
        window.bbQuestions = bbQuestions;   // expose for layout navigation handler

        const bbExamTitle = @json($exam->title);

        // Auto-start Blueberry exam mode when page loads
        window.addEventListener('load', () => {
            window.startBlueberryExam(bbQuestions, bbExamTitle);
            // Highlight the first question on load
            if (typeof focusQuestion === 'function') focusQuestion(0);
        });

        // Button: re-read the current question
        function startVoiceExam() {
            window.readCurrentQuestion();
        }

        @if($exam->duration)
        // ── Persistent countdown timer ─────────────────────────────────────────────
        (function () {
            const DURATION_MS = {{ $exam->duration * 60 * 1000 }};
            const STORAGE_KEY = 'exam_end_{{ $exam->id }}';
            const display     = document.getElementById('timer-display');
            const timerBadge  = document.getElementById('exam-timer');

            // Reuse existing deadline on reload; start fresh on first visit
            let endTime = parseInt(localStorage.getItem(STORAGE_KEY) || '0', 10);
            if (!endTime || endTime < Date.now()) {
                endTime = Date.now() + DURATION_MS;
                localStorage.setItem(STORAGE_KEY, endTime);
            }

            function fmt(ms) {
                const s   = Math.max(0, Math.ceil(ms / 1000));
                const h   = Math.floor(s / 3600);
                const m   = Math.floor((s % 3600) / 60);
                const sec = s % 60;
                if (h > 0)
                    return String(h).padStart(2,'0') + ':' + String(m).padStart(2,'0') + ':' + String(sec).padStart(2,'0');
                return String(m).padStart(2,'0') + ':' + String(sec).padStart(2,'0');
            }

            function submitNow() {
                localStorage.removeItem(STORAGE_KEY);
                document.getElementById('exam-form').submit();
            }

            const tick = setInterval(function () {
                const remaining = endTime - Date.now();
                window.examRemainingSeconds = Math.max(0, Math.ceil(remaining / 1000));
                display.textContent = fmt(remaining);

                if (remaining <= 60000) {
                    timerBadge.style.background = '#dc2626';
                } else if (remaining <= 300000) {
                    timerBadge.style.background = '#d97706';
                }

                if (remaining <= 0) {
                    clearInterval(tick);
                    display.textContent = '00:00';
                    submitNow();
                }
            }, 500);
        })();
        @endif
    </script>
@endpush
