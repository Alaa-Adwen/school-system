@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h4>تعديل الامتحان</h4>

    <form action="{{ route('teacher.exams.update', $exam->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>عنوان الامتحان</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $exam->title) }}" required>
        </div>

        <div class="mb-3">
            <label>الوصف</label>
            <textarea name="description" class="form-control">{{ old('description', $exam->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label>إجمالي الدرجات</label>
            <input type="number" name="total_marks" class="form-control" value="{{ old('total_marks', $exam->total_marks) }}" min="1" required>
        </div>

        <div class="mb-3">
            <label>مدة الامتحان (بالدقائق) <span class="text-muted small">— اتركه فارغاً لعدم تحديد وقت</span></label>
            <input type="number" name="duration" class="form-control" min="1" max="300"
                   value="{{ old('duration', $exam->duration) }}" placeholder="مثال: 60">
        </div>

        <div class="mb-3">
            <label>وقت البدء</label>
            <input type="datetime-local" name="start_time" class="form-control" value="{{ old('start_time', date('Y-m-d\TH:i', strtotime($exam->start_time))) }}" required>
        </div>

        <div class="mb-3">
            <label>وقت الانتهاء</label>
            <input type="datetime-local" name="end_time" class="form-control" value="{{ old('end_time', date('Y-m-d\TH:i', strtotime($exam->end_time))) }}" required>
        </div>

        <div class="mb-3">
            <label>الحالة</label>
            <select name="status" class="form-control">
                <option value="draft" {{ $exam->status == 'draft' ? 'selected' : '' }}>مسودة</option>
                <option value="published" {{ $exam->status == 'published' ? 'selected' : '' }}>منشور</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">تحديث الامتحان</button>
        <a href="{{ route('teacher.exams.index') }}" class="btn btn-secondary">إلغاء</a>
    </form>
</div>
@endsection
