@extends('layouts.app')

@section('content')
    <div class="container mt-4">

        <div class="card">
            <div class="card-header">
                إضافة سؤال للامتحان: {{ $exam->title }}
            </div>

            <div class="card-body">
                <form action="{{ route('teacher.questions.store', $exam->id) }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label>نص السؤال</label>
                        <input type="text" name="question_text" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>نوع السؤال</label>
                        <select name="type" class="form-control" id="questionType" required>
                            <option value="mcq">اختيار من متعدد</option>
                            <option value="true_false">صح / خطأ</option>
                            <option value="essay">مقال</option>
                        </select>
                    </div>

                    <div id="mcqOptions" style="display: none;">
                        <label>خيارات السؤال (MCQ)</label>
                        <input type="text" name="options[A]" class="form-control mb-1" placeholder="الخيار A">
                        <input type="text" name="options[B]" class="form-control mb-1" placeholder="الخيار B">
                        <input type="text" name="options[C]" class="form-control mb-1" placeholder="الخيار C">
                        <input type="text" name="options[D]" class="form-control mb-1" placeholder="الخيار D">

                        <label>الإجابة الصحيحة</label>
                        <select name="correct_answer" class="form-control">
                            <option value="A">A</option>
                            <option value="B">B</option>
                            <option value="C">C</option>
                            <option value="D">D</option>
                        </select>
                    </div>

                    <div id="trueFalseAnswer" style="display: none;">
                        <label>الإجابة الصحيحة (صح/خطأ)</label>
                        <select name="correct_answer" class="form-control">
                            <option value="true">صح</option>
                            <option value="false">خطأ</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>عدد الدرجات</label>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="badge bg-info text-dark">
                                المتبقي: <strong id="remainingBadge">{{ $remainingMarks }}</strong> / {{ $exam->total_marks }}
                            </span>
                            @if($remainingMarks <= 0)
                                <span class="badge bg-danger">لا توجد درجات متبقية</span>
                            @endif
                        </div>
                        <input type="number" name="marks" id="marksInput" class="form-control @error('marks') is-invalid @enderror"
                            min="1" max="{{ $remainingMarks }}" value="{{ old('marks') }}" required>
                        @error('marks')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div id="marksWarning" class="text-danger small mt-1" style="display:none;"></div>
                    </div>

                    <button type="submit" class="btn btn-primary">حفظ السؤال</button>
                </form>

                <script>
                    const remaining = {{ $remainingMarks }};

                    document.getElementById('marksInput').addEventListener('input', function () {
                        const val = parseInt(this.value) || 0;
                        const warn = document.getElementById('marksWarning');
                        if (val > remaining) {
                            warn.textContent = `الدرجات المدخلة (${val}) تتجاوز المتبقي (${remaining})`;
                            warn.style.display = 'block';
                            this.classList.add('is-invalid');
                        } else {
                            warn.style.display = 'none';
                            this.classList.remove('is-invalid');
                        }
                    });

                    function toggleDivs(type) {
                        var mcq = document.getElementById('mcqOptions') || document.getElementById('mcqOptionsDiv');
                        var tf = document.getElementById('trueFalseAnswer') || document.getElementById('trueFalseDiv');

                        if (mcq) mcq.style.display = type === 'mcq' ? 'block' : 'none';
                        if (tf) tf.style.display = type === 'true_false' ? 'block' : 'none';

                        // ✅ Disable hidden inputs so they don't submit
                        document.querySelectorAll('#mcqOptions input, #mcqOptions select, #mcqOptionsDiv input, #mcqOptionsDiv select')
                            .forEach(el => {
                                el.disabled = type !== 'mcq';
                            });
                        document.querySelectorAll('#trueFalseAnswer select, #trueFalseDiv select').forEach(el => {
                            el.disabled = type !== 'true_false';
                        });
                    }

                    document.getElementById('questionType').addEventListener('change', function() {
                        toggleDivs(this.value);
                    });

                    // Run on load
                    toggleDivs(document.getElementById('questionType').value);
                </script>

            </div>
        </div>

    </div>
@endsection
