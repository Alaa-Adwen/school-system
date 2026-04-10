@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <h3 class="mb-0">📝 مراجعة الأسئلة المقالية</h3>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($studentExams->count() > 0)
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-hover table-bordered mb-0 text-center">
                    <thead style="background:#1e3a5f; color:white;">
                        <tr>
                            <th>#</th>
                            <th>الطالب</th>
                            <th>الامتحان</th>
                            <th>إجمالي المقالية</th>
                            <th>تمت المراجعة</th>
                            <th>تنتظر المراجعة</th>
                            <th>الحالة</th>
                            <th>التاريخ</th>
                            <th>الإجراء</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($studentExams as $se)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="fw-semibold text-start">{{ $se->studentName }}</td>
                                <td class="text-start">{{ $se->exam->title ?? '—' }}</td>
                                <td>{{ $se->totalEssays }}</td>
                                <td><span class="badge bg-success">{{ $se->reviewedCount }}</span></td>
                                <td>
                                    @if($se->pendingCount > 0)
                                        <span class="badge bg-warning text-dark">{{ $se->pendingCount }}</span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if($se->pendingCount > 0)
                                        <span class="badge bg-warning text-dark">قيد المراجعة</span>
                                    @else
                                        <span class="badge bg-success">مكتمل</span>
                                    @endif
                                </td>
                                <td class="text-muted small">{{ $se->created_at->format('Y-m-d') }}</td>
                                <td>
                                    <a href="{{ route('teacher.essays.review', $se->id) }}"
                                       class="btn btn-sm {{ $se->pendingCount > 0 ? 'btn-primary' : 'btn-outline-secondary' }}">
                                        <i class="fas fa-{{ $se->pendingCount > 0 ? 'edit' : 'eye' }} me-1"></i>
                                        {{ $se->pendingCount > 0 ? 'مراجعة' : 'عرض' }}
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="alert alert-info text-center">
            <i class="fas fa-check-circle me-2"></i>
            لا توجد أسئلة مقالية بعد
        </div>
    @endif

</div>
@endsection
