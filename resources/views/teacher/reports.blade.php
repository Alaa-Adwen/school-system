@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <h3 class="mb-0">📊 نتائج الطلاب</h3>

        {{-- Export button --}}
        <a href="{{ route('teacher.reports.export', request()->only('exam_id')) }}"
           class="btn btn-success">
            <i class="fas fa-file-excel me-1"></i> تصدير Excel
        </a>
    </div>

    {{-- Filter --}}
    <form method="GET" action="{{ route('teacher.reports') }}" class="row g-2 mb-4 align-items-end">
        <div class="col-md-4">
            <label class="form-label fw-semibold">تصفية حسب الامتحان</label>
            <select name="exam_id" class="form-select">
                <option value="">— كل الامتحانات —</option>
                @foreach($exams as $exam)
                    <option value="{{ $exam->id }}" {{ request('exam_id') == $exam->id ? 'selected' : '' }}>
                        {{ $exam->title }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-filter me-1"></i> تصفية
            </button>
            @if(request('exam_id'))
                <a href="{{ route('teacher.reports') }}" class="btn btn-outline-secondary ms-1">إلغاء</a>
            @endif
        </div>
    </form>

    @if($results->count() > 0)

        {{-- Summary cards --}}
        @php
            $avg  = round($results->avg('percentage'));
            $best = $results->max('total_score');
            $pass = $results->where('percentage', '>=', 50)->count();
            $fail = $results->where('percentage', '<', 50)->count();
        @endphp

        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card text-center border-0 shadow-sm">
                    <div class="card-body">
                        <div class="fs-2 fw-bold text-primary">{{ $results->count() }}</div>
                        <div class="text-muted small">إجمالي المحاولات</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center border-0 shadow-sm">
                    <div class="card-body">
                        <div class="fs-2 fw-bold text-info">{{ $avg }}%</div>
                        <div class="text-muted small">متوسط النسبة</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center border-0 shadow-sm">
                    <div class="card-body">
                        <div class="fs-2 fw-bold text-success">{{ $pass }}</div>
                        <div class="text-muted small">ناجح</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center border-0 shadow-sm">
                    <div class="card-body">
                        <div class="fs-2 fw-bold text-danger">{{ $fail }}</div>
                        <div class="text-muted small">راسب</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Results table --}}
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-hover table-bordered mb-0 text-center">
                    <thead style="background:#1e3a5f; color:white;">
                        <tr>
                            <th>#</th>
                            <th>اسم الطالب</th>
                            <th>الامتحان</th>
                            <th>الدرجة</th>
                            <th>الكاملة</th>
                            <th>النسبة</th>
                            <th>التقدير</th>
                            <th>التاريخ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($results as $result)
                            @php
                                $color = match(true) {
                                    $result->percentage >= 90 => '#16a34a',
                                    $result->percentage >= 75 => '#2563eb',
                                    $result->percentage >= 60 => '#d97706',
                                    $result->percentage >= 50 => '#9333ea',
                                    default                   => '#dc2626',
                                };
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="fw-semibold text-start">{{ $result->studentName }}</td>
                                <td class="text-start">{{ $result->exam->title ?? '—' }}</td>
                                <td class="fw-bold" style="color:{{ $color }}">{{ $result->total_score }}</td>
                                <td class="text-muted">{{ $result->maxScore }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2 justify-content-center">
                                        <div class="progress flex-grow-1" style="height:6px; min-width:60px;">
                                            <div class="progress-bar" style="width:{{ $result->percentage }}%; background:{{ $color }};"></div>
                                        </div>
                                        <span class="fw-semibold" style="color:{{ $color }}; min-width:38px;">{{ $result->percentage }}%</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge" style="background:{{ $color }}; color:white;">
                                        {{ $result->grade }}
                                    </span>
                                </td>
                                <td class="text-muted small">{{ $result->created_at->format('Y-m-d') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    @else
        <div class="alert alert-info text-center">
            <i class="fas fa-info-circle me-2"></i>
            لا توجد نتائج
            @if(request('exam_id')) لهذا الامتحان @endif
        </div>
    @endif

</div>
@endsection
