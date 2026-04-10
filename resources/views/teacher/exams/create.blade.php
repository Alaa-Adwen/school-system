@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            إنشاء امتحان جديد
        </div>

        <div class="card-body">
            <form method="POST" action="{{ route('teacher.exams.store') }}">
                @csrf

                <div class="mb-3">
                    <label>عنوان الامتحان</label>
                    <input type="text" name="title" class="form-control">
                </div>

                <div class="mb-3">
                    <label>الوصف</label>
                    <textarea name="description" class="form-control"></textarea>
                </div>

                <div class="mb-3">
                    <label>إجمالي الدرجات</label>
                    <input type="number" name="total_marks" class="form-control" min="1" required>
                </div>

                <div class="mb-3">
                    <label>مدة الامتحان (بالدقائق) <span class="text-muted small">— اتركه فارغاً لعدم تحديد وقت</span></label>
                    <input type="number" name="duration" class="form-control" min="1" max="300" placeholder="مثال: 60">
                </div>

                <div class="mb-3">
                    <label>وقت البداية</label>
                    <input type="datetime-local" name="start_time" class="form-control">
                </div>

                <div class="mb-3">
                    <label>وقت النهاية</label>
                    <input type="datetime-local" name="end_time" class="form-control">
                </div>

                <button class="btn btn-primary">
                    حفظ
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
