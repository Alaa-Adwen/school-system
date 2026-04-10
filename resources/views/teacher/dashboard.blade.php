@extends('layouts.app')

@section('page-title', 'لوحة تحكم المعلم')

@section('content')
<div class="container mt-4">

    {{-- KPI row --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body py-3">
                    <div class="fs-1 fw-bold text-primary">{{ $examsCount }}</div>
                    <div class="text-muted small">الامتحانات</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body py-3">
                    <div class="fs-1 fw-bold text-success">{{ $questionsCount }}</div>
                    <div class="text-muted small">الأسئلة</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body py-3">
                    <div class="fs-1 fw-bold text-warning">{{ $studentsCount }}</div>
                    <div class="text-muted small">الطلاب</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body py-3">
                    <div class="fs-1 fw-bold text-info">{{ round($averageScore) }}%</div>
                    <div class="text-muted small">متوسط الأداء</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">

        {{-- Left column --}}
        <div class="col-lg-7">

            {{-- AI Recommendations --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header d-flex align-items-center gap-2" style="background:#1e3a5f; color:white;">
                    <i class="fas fa-brain"></i>
                    <span>توصيات مبنية على نتائج الطلاب</span>
                </div>
                <div class="card-body">
                    @forelse($recommendations as $rec)
                        @php
                            $alertClass = match($rec['type']) {
                                'success' => 'alert-success',
                                'warning' => 'alert-warning',
                                'danger'  => 'alert-danger',
                                default   => 'alert-info',
                            };
                        @endphp
                        <div class="alert {{ $alertClass }} d-flex align-items-start gap-2 mb-2 py-2">
                            <i class="fas {{ $rec['icon'] }} mt-1 flex-shrink-0"></i>
                            <span style="font-size:.9rem;">{{ $rec['text'] }}</span>
                        </div>
                    @empty
                        <p class="text-muted text-center mb-0">لا توجد بيانات كافية لعرض التوصيات بعد.</p>
                    @endforelse
                </div>
            </div>

            {{-- Performance chart --}}
            <div class="card shadow-sm">
                <div class="card-header d-flex align-items-center justify-content-between" style="background:#1e3a5f; color:white;">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-chart-pie"></i>
                        <span>توزيع مستويات الأداء</span>
                    </div>
                    @if($total > 0)
                        <small class="opacity-75">{{ $total }} محاولة — نسبة النجاح {{ $passRate }}%</small>
                    @endif
                </div>
                <div class="card-body text-center">
                    @if($total > 0)
                        <div style="max-width:300px; margin:0 auto;">
                            <canvas id="performanceChart"></canvas>
                        </div>
                        <div class="d-flex justify-content-center gap-4 mt-3" style="font-size:.85rem;">
                            <span><span class="badge me-1" style="background:#16a34a;">&nbsp;</span>ممتاز ({{ $excellent }})</span>
                            <span><span class="badge me-1" style="background:#f59e0b;">&nbsp;</span>متوسط ({{ $average }})</span>
                            <span><span class="badge me-1" style="background:#ef4444;">&nbsp;</span>ضعيف ({{ $weak }})</span>
                        </div>
                    @else
                        <p class="text-muted mb-0">لم يُسلّم أي امتحان بعد.</p>
                    @endif
                </div>
            </div>

        </div>

        {{-- Right column --}}
        <div class="col-lg-5">

            {{-- Weak students --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header d-flex align-items-center gap-2" style="background:#1e3a5f; color:white;">
                    <i class="fas fa-exclamation-circle text-warning"></i>
                    <span>طلاب يحتاجون دعماً</span>
                </div>
                <div class="card-body p-0">
                    @forelse($weakStudents as $item)
                        <div class="d-flex align-items-center justify-content-between px-3 py-2 border-bottom">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                    style="width:34px;height:34px;background:#fee2e2;color:#dc2626;font-size:.8rem;font-weight:700;">
                                    {{ mb_substr($item->studentName, 0, 1) }}
                                </div>
                                <span class="fw-semibold" style="font-size:.9rem;">{{ $item->studentName }}</span>
                            </div>
                            <span class="badge" style="background:#fee2e2;color:#dc2626;">{{ $item->pct }}%</span>
                        </div>
                    @empty
                        <div class="text-center py-3">
                            <i class="fas fa-check-circle text-success me-1"></i>
                            <span class="text-success" style="font-size:.9rem;">جميع الطلاب بمستوى جيد</span>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Latest exams --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header d-flex align-items-center gap-2" style="background:#1e3a5f; color:white;">
                    <i class="fas fa-clock"></i>
                    <span>آخر الامتحانات</span>
                </div>
                <div class="card-body p-0">
                    @forelse($latestExams as $exam)
                        <div class="d-flex align-items-center justify-content-between px-3 py-2 border-bottom">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle flex-shrink-0" style="width:8px;height:8px;background:#2d6a9f;"></div>
                                <span style="font-size:.9rem;">{{ $exam->title }}</span>
                            </div>
                            <small class="text-muted">{{ $exam->created_at->format('d/m/Y') }}</small>
                        </div>
                    @empty
                        <div class="text-center py-3 text-muted" style="font-size:.9rem;">لا توجد امتحانات بعد.</div>
                    @endforelse
                </div>
            </div>

            {{-- Quick actions --}}
            <div class="card shadow-sm">
                <div class="card-header d-flex align-items-center gap-2" style="background:#1e3a5f; color:white;">
                    <i class="fas fa-bolt"></i>
                    <span>إجراءات سريعة</span>
                </div>
                <div class="card-body d-flex flex-column gap-2">
                    <a href="{{ route('teacher.exams.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
                        <i class="fas fa-plus-circle"></i> إنشاء امتحان جديد
                    </a>
                    @php
                        $firstExam = \App\Models\Exam::where('teacher_id',
                            \App\Models\Teacher::where('user_id', auth()->id())->value('id')
                        )->first();
                    @endphp
                    @if($firstExam)
                        <a href="{{ route('teacher.questions.create', $firstExam->id) }}" class="btn btn-success d-flex align-items-center gap-2">
                            <i class="fas fa-plus"></i> إضافة سؤال
                        </a>
                    @else
                        <button class="btn btn-secondary d-flex align-items-center gap-2" disabled>
                            <i class="fas fa-info-circle"></i> أنشئ امتحاناً أولاً
                        </button>
                    @endif
                    <a href="{{ route('teacher.reports') }}" class="btn btn-warning d-flex align-items-center gap-2">
                        <i class="fas fa-chart-line"></i> عرض تقارير الطلاب
                    </a>
                    <a href="{{ route('teacher.essays.index') }}" class="btn d-flex align-items-center gap-2" style="background:#7c3aed;color:white;">
                        <i class="fas fa-pen-alt"></i> مراجعة الأسئلة المقالية
                    </a>
                </div>
            </div>

        </div>
    </div>

</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
@if($total > 0)
new Chart(document.getElementById('performanceChart'), {
    type: 'doughnut',
    data: {
        labels: ['ممتاز', 'متوسط', 'ضعيف'],
        datasets: [{
            data: [{{ $excellent }}, {{ $average }}, {{ $weak }}],
            backgroundColor: ['#16a34a', '#f59e0b', '#ef4444'],
            borderWidth: 0,
            hoverOffset: 10
        }]
    },
    options: {
        responsive: true,
        cutout: '72%',
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: ctx => ctx.label + ': ' + ctx.raw + ' طالب'
                }
            }
        }
    }
});
@endif
</script>
@endsection
