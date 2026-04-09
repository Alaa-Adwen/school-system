@extends('layouts.student')

@section('page-title', 'لوحة تحكم الطالب')

@section('content')

    <div class="container-fluid">

        <!-- 🎓 Welcome -->
        <div class="card mb-4 shadow-sm" style="background: linear-gradient(135deg, #36b9cc, #1cc88a);">
            <div class="card-body text-white d-flex justify-content-between align-items-center">
                <div>
                    <h4>🎓 مرحباً {{ $student->name }}</h4>
                    <p class="mb-0">لوحتك الذكية لمتابعة تقدمك 🚀</p>
                </div>
                <i class="fas fa-user-graduate fa-3x"></i>
            </div>
        </div>

        <!-- 🧠 AI Results -->
        <div class="row mb-4">

            <div class="col-md-6">
                <div class="card shadow border-start border-4 border-warning">
                    <div class="card-body text-center">
                        <h6 class="text-muted">📊 مستوى التعلم</h6>
                        <h3 class="text-warning">{{ $level }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card shadow border-start border-4 border-primary">
                    <div class="card-body text-center">
                        <h6 class="text-muted">🧩 نوع الطالب</h6>
                        <h3 class="text-primary">{{ $type }}</h3>
                    </div>
                </div>
            </div>

        </div>

        <!-- 📊 Quick Stats -->
        <div class="row mb-4">

            <div class="col-md-4">
                <div class="card shadow-sm border-start border-success border-4">
                    <div class="card-body text-center">
                        <h6>📘 عدد الكورسات</h6>
                        <h4>{{ $courses->count() }}</h4>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-start border-info border-4">
                    <div class="card-body text-center">
                        <h6>📝 الامتحانات</h6>
                        <h4>{{ $examsCount ?? 0 }}</h4>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-start border-danger border-4">
                    <div class="card-body text-center">
                        <h6>📊 نتائجي</h6>
                        <h4>{{ $resultsCount ?? 0 }}</h4>
                    </div>
                </div>
            </div>

        </div>

        <!-- 🎯 Courses -->
        <div class="card shadow-sm mb-4">
            <div class="card-header">
                <h5 class="mb-0">📚 الكورسات المقترحة لك</h5>
            </div>

            <div class="card-body">
                @if($courses->isEmpty())
                    <p class="text-center text-muted">لا توجد كورسات مناسبة حالياً</p>
                @else
                    <div class="row">
                        @foreach($courses as $course)
                            <div class="col-md-4 mb-3">
                                <div class="card h-100 shadow-sm">
                                    <div class="card-body">
                                        <h5>{{ $course->title }}</h5>
                                        <p class="text-muted">{{ $course->description }}</p>

                                        <span class="badge bg-primary">
                                            المستوى: {{ $course->level }}
                                        </span>
                                    </div>

                                    <div class="card-footer text-center">
                                        <a href="#" class="btn btn-sm btn-outline-primary">
                                            دخول الكورس
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- ⚡ Quick Actions -->
        <div class="card shadow-sm">
            <div class="card-header">
                <h5>⚡ اختصارات</h5>
            </div>

            <div class="card-body text-center">

                <a href="{{ route('student.exams.index') }}" class="btn btn-success m-2">
                    📝 الذهاب إلى الامتحانات
                </a>

                <a href="{{ route('student.results') }}" class="btn btn-info m-2">
                    📊 عرض النتائج
                </a>

            </div>
        </div>

    </div>

@endsection

@push('scripts')
    <script>
        window.addEventListener('load', () => {
            fetch('http://127.0.0.1:5000/page/announce', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    page: 'dashboard',
                    name: '{{ Auth::user()->name }}'
                })
            }).catch(() => {});
        });
    </script>
@endpush