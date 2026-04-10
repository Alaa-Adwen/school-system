@extends('layouts.app')

@section('title', 'تعيين الطلاب')
@section('page-title', 'تعيين طلاب للمعلم')

@section('content')
<div class="container-fluid">

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-header" style="background:#1e3a5f; color:white;">
            <h5 class="mb-0">
                <i class="fas fa-user-friends me-2"></i>
                تعيين طلاب للمعلم: <strong>{{ $teacher->name }}</strong>
            </h5>
        </div>

        <div class="card-body">
            <form action="{{ route('teachers.assign.save', $teacher->id) }}" method="POST">
                @csrf

                {{-- Search filter (client-side) --}}
                <div class="mb-3">
                    <input type="text" id="studentSearch" class="form-control"
                           placeholder="🔍 ابحث عن طالب بالاسم أو الرقم الأكاديمي...">
                </div>

                {{-- Select / Deselect all --}}
                <div class="mb-3 d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="selectAll()">
                        <i class="fas fa-check-square me-1"></i> تحديد الكل
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="deselectAll()">
                        <i class="fas fa-square me-1"></i> إلغاء الكل
                    </button>
                    <span class="ms-auto text-muted small align-self-center" id="selectedCount">
                        {{ count($assignedIds) }} طالب محدد من {{ $allStudents->count() }}
                    </span>
                </div>

                {{-- Student list --}}
                <div class="row g-2" id="studentList">
                    @foreach($allStudents as $student)
                        <div class="col-md-4 student-item"
                             data-name="{{ strtolower($student->name) }}"
                             data-num="{{ $student->academic_number }}">
                            <label class="d-flex align-items-center gap-2 p-2 rounded border
                                {{ in_array($student->id, $assignedIds) ? 'border-primary bg-primary bg-opacity-10' : '' }}"
                                   style="cursor:pointer; transition:.2s;">
                                <input type="checkbox" name="student_ids[]"
                                       value="{{ $student->id }}"
                                       class="form-check-input student-check"
                                       {{ in_array($student->id, $assignedIds) ? 'checked' : '' }}>
                                <div>
                                    <div class="fw-semibold">{{ $student->name }}</div>
                                    <small class="text-muted">
                                        رقم أكاديمي: {{ $student->academic_number ?? '—' }}
                                        &bull; {{ $student->class->name ?? '' }}
                                    </small>
                                </div>
                            </label>
                        </div>
                    @endforeach
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('teachers.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-right me-1"></i> رجوع
                    </a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fas fa-save me-1"></i> حفظ التعيين
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function updateCount() {
        const checked = document.querySelectorAll('.student-check:checked').length;
        const total   = document.querySelectorAll('.student-check').length;
        document.getElementById('selectedCount').textContent = `${checked} طالب محدد من ${total}`;
    }

    function selectAll() {
        document.querySelectorAll('.student-item:not([style*="none"]) .student-check')
            .forEach(cb => { cb.checked = true; cb.closest('label').classList.add('border-primary','bg-primary','bg-opacity-10'); });
        updateCount();
    }

    function deselectAll() {
        document.querySelectorAll('.student-check')
            .forEach(cb => { cb.checked = false; cb.closest('label').classList.remove('border-primary','bg-primary','bg-opacity-10'); });
        updateCount();
    }

    document.getElementById('studentSearch').addEventListener('input', function () {
        const q = this.value.toLowerCase();
        document.querySelectorAll('.student-item').forEach(item => {
            const match = item.dataset.name.includes(q) || (item.dataset.num && item.dataset.num.includes(q));
            item.style.display = match ? '' : 'none';
        });
    });

    document.querySelectorAll('.student-check').forEach(cb => {
        cb.addEventListener('change', function () {
            const label = this.closest('label');
            label.classList.toggle('border-primary', this.checked);
            label.classList.toggle('bg-primary', this.checked);
            label.classList.toggle('bg-opacity-10', this.checked);
            updateCount();
        });
    });
</script>
@endsection
