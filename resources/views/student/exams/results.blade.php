@extends('layouts.student')

@section('page-title', 'نتائجي')

@section('content')

    <div class="mb-3 text-end">
        <button type="button" class="btn btn-sm" style="background:#1e3a5f; color:white; border-radius:20px;"
            onclick="readMyScores()">
            <i class="fas fa-microphone me-1"></i> اقرأ نتائجي
        </button>
    </div>

    @if ($results->isEmpty())
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>
            لا توجد نتائج بعد. أكمل اختباراً أولاً.
        </div>
    @else
        <div class="row g-3">
            @foreach ($results as $studentExam)
                @php
                    $max = $studentExam->exam->questions->sum('marks') ?: 1;
                    $pct = round(($studentExam->total_score / $max) * 100);
                    $color = $pct >= 75 ? '#16a34a' : ($pct >= 60 ? '#f59e0b' : '#dc2626');
                @endphp
                <div class="col-md-6">
                    <div class="card shadow-sm h-100">
                        <div class="card-body d-flex flex-column">
                            <h6 class="fw-bold mb-1" style="color:#1e3a5f;">
                                {{ $studentExam->exam->title }}
                            </h6>
                            <p class="text-muted small mb-3">
                                {{ $studentExam->created_at->format('Y/m/d') }}
                            </p>

                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="fs-2 fw-black" style="color:{{ $color }};">
                                    {{ $studentExam->total_score }}
                                </div>
                                <div class="text-muted">/ {{ $max }}</div>
                                <div class="ms-auto">
                                    <span class="badge rounded-pill px-3 py-2"
                                        style="background:{{ $color }}; color:white; font-size:14px;">
                                        {{ $pct }}%
                                    </span>
                                </div>
                            </div>

                            <div class="progress mb-3" style="height:6px;">
                                <div class="progress-bar"
                                    style="width:{{ $pct }}%; background:{{ $color }};"></div>
                            </div>

                            <div class="mt-auto">
                                <a href="{{ route('student.exams.result', $studentExam->id) }}" class="btn btn-sm w-100"
                                    style="background:#1e3a5f; color:white; border-radius:8px;">
                                    <i class="fas fa-search me-1"></i> مراجعة تفصيلية
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

@endsection

@push('scripts')
    @php
        $bbScoresData = $results->map(function ($se) {
            $max = $se->exam->questions->sum('marks') ?: 0;
            return [
                'id'       => $se->id,
                'title'    => $se->exam->title,
                'exam_name'=> $se->exam->title,
                'score'    => $se->total_score,
                'max_score'=> $max,
            ];
        })->values();
    @endphp
    <script>
        const bbScores = @json($bbScoresData);

        // Register result list with Blueberry on load so voice navigation works
        window.addEventListener('load', () => {
            fetch('http://127.0.0.1:5000/results/list', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ results: bbScores })
            }).catch(() => {});
        });

        function readMyScores() {
            window.startBlueberryReadScores(bbScores);
        }
    </script>
@endpush
