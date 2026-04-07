@extends('layouts.app')

@section('page-title', 'لوحة تحكم المعلم')

@section('content')

    <div class="container-fluid">

        <!-- 🔵 Header -->
        <div class="card shadow-sm mb-4 p-4 text-white" style="background: linear-gradient(45deg,#1e90ff,#00c9a7);">
            <h4>👨‍🏫 مرحباً {{ auth()->user()->name }}</h4>
            <small>لوحة التحكم الذكية لإدارة الطلاب والتعليم</small>
        </div>

        <!-- 📊 Stats -->
        <div class="row mb-4 text-center">

            <div class="col-md-3 mb-3">
                <div class="card shadow-sm border-primary h-100">
                    <div class="card-body">
                        <h6>📝 الامتحانات</h6>
                        <h2 class="text-primary">{{ $examsCount }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card shadow-sm border-success h-100">
                    <div class="card-body">
                        <h6>❓ الأسئلة</h6>
                        <h2 class="text-success">{{ $questionsCount }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card shadow-sm border-warning h-100">
                    <div class="card-body">
                        <h6>👨‍🎓 الطلاب</h6>
                        <h2 class="text-warning">{{ $studentsCount }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card shadow-sm border-danger h-100">
                    <div class="card-body">
                        <h6>📊 متوسط الأداء</h6>
                        <h2 class="text-danger">{{ number_format($averageScore, 1) }}%</h2>
                    </div>
                </div>
            </div>

        </div>

        <!-- 🤖 AI Insight -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-light fw-bold">
                🤖 تحليل الذكاء الاصطناعي
            </div>
            <div class="card-body">
                <div class="alert alert-info text-center">
                    {{ $aiMessage }}
                </div>
            </div>
        </div>

        <!-- 📊 Chart -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-light fw-bold">
                📊 توزيع أداء الطلاب
            </div>
            <div class="card-body">
                <canvas id="performanceChart" height="120"></canvas>
            </div>
        </div>

        <!-- ⚠️ Students Need Help -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-light fw-bold">
                ⚠️ طلاب بحاجة دعم
            </div>
            <div class="card-body">

                @forelse($weakStudents as $item)
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <span>👤 {{ $item->student->name ?? 'طالب' }}</span>
                        <span class="text-danger">{{ $item->total_score }}%</span>
                    </div>
                @empty
                    <p class="text-success text-center">🎉 لا يوجد طلاب بحاجة دعم</p>
                @endforelse

            </div>
        </div>

        <!-- 📘 Latest Exams -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-light fw-bold">
                📘 آخر الامتحانات
            </div>
            <div class="card-body">

                @forelse($latestExams as $exam)
                    <div class="border-bottom py-2">
                        <h6 class="mb-1">{{ $exam->title }}</h6>
                        <small class="text-muted">📅 {{ $exam->created_at->format('Y-m-d') }}</small>
                    </div>
                @empty
                    <p class="text-muted text-center">لا يوجد امتحانات حالياً</p>
                @endforelse

            </div>
        </div>

        <!-- ⚡ Quick Actions -->
        <div class="card shadow-sm">
            <div class="card-header bg-light fw-bold">
                ⚡ إجراءات سريعة
            </div>
            <div class="card-body text-center">

                <a href="{{ route('teacher.exams.create') }}" class="btn btn-primary m-2 px-4">
                    ➕ إنشاء امتحان
                </a>

                @php
                    $firstExam = \App\Models\Exam::where('teacher_id', auth()->id())->first();
                @endphp

                @if($firstExam)
                    <a href="{{ route('teacher.questions.create', $firstExam->id) }}" class="btn btn-success m-2 px-4">
                        ➕ إضافة سؤال
                    </a>
                @else
                    <button class="btn btn-secondary m-2 px-4" disabled>
                        ⚠️ أنشئ امتحان أولاً
                    </button>
                @endif

                <a href="{{ route('teacher.reports') }}" class="btn btn-warning m-2 px-4">
                    📊 التقارير
                </a>

            </div>
        </div>

    </div>

@endsection

{{-- 🔥 Scripts Section --}}
@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const ctx = document.getElementById('performanceChart');

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['🔥 ممتاز', '🙂 متوسط', '⚠️ ضعيف'],
                datasets: [{
                    data: [
                    {{ $excellent }},
                    {{ $average }},
                        {{ $weak }}
                    ],
                    backgroundColor: [
                        '#22c55e', // أخضر
                        '#f59e0b', // أصفر
                        '#ef4444'  // أحمر
                    ],
                    borderWidth: 0,
                    hoverOffset: 12
                }]
            },
            options: {
                responsive: true,
                cutout: '70%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            font: {
                                size: 14,
                                family: 'Tajawal'
                            },
                            padding: 20
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                return context.label + " : " + context.raw + " طالب";
                            }
                        }
                    }
                }
            }
        });
    </script>
@endsection