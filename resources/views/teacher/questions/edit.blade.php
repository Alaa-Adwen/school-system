@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h4>تعديل السؤال</h4>

        <form action="{{ route('teacher.questions.update', $question->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>نص السؤال</label>
                <input type="text" name="question_text" class="form-control"
                    value="{{ old('question_text', $question->question_text) }}" required>
            </div>

            <div class="mb-3">
                <label>نوع السؤال</label>
                <select name="type" class="form-control" id="questionType" required>
                    <option value="mcq" {{ $question->type == 'mcq' ? 'selected' : '' }}>اختيار من متعدد</option>
                    <option value="true_false" {{ $question->type == 'true_false' ? 'selected' : '' }}>صح / خطأ</option>
                    <option value="essay" {{ $question->type == 'essay' ? 'selected' : '' }}>مقالية</option>
                </select>
            </div>

            <div class="mb-3">
                <label>الدرجة</label>
                <input type="number" name="marks" class="form-control" value="{{ old('marks', $question->marks) }}"
                    required>
            </div>

            {{-- MCQ Options --}}
            @php
                $options = is_array($question->options)
                    ? $question->options
                    : json_decode($question->options, true) ?? [];
            @endphp

            <div id="mcqOptionsDiv" style="{{ $question->type != 'mcq' ? 'display:none;' : '' }}">
                <label class="mb-2">خيارات السؤال</label>
                @foreach (['A', 'B', 'C', 'D'] as $key)
                    <div class="input-group mb-2">
                        <span class="input-group-text">{{ $key }}</span>
                        <input type="text" name="options[{{ $key }}]" class="form-control"
                            placeholder="الخيار {{ $key }}"
                            value="{{ old('options.' . $key, $options[$key] ?? '') }}">
                    </div>
                @endforeach

                <div class="mb-3">
                    <label>الإجابة الصحيحة</label>
                    <select name="correct_answer" class="form-control" id="mcqCorrectAnswer">
                        @foreach (['A', 'B', 'C', 'D'] as $key)
                            <option value="{{ $key }}" {{ $question->correct_answer == $key ? 'selected' : '' }}>
                                {{ $key }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- True/False --}}
            <div id="trueFalseDiv" style="{{ $question->type != 'true_false' ? 'display:none;' : '' }}">
                <div class="mb-3">
                    <label>الإجابة الصحيحة</label>
                    <select name="correct_answer" class="form-control">
                        <option value="true" {{ $question->correct_answer == 'true' ? 'selected' : '' }}>صح</option>
                        <option value="false" {{ $question->correct_answer == 'false' ? 'selected' : '' }}>خطأ</option>
                    </select>
                </div>
            </div>

            {{-- Essay has no correct answer --}}
            <div id="essayDiv" style="{{ $question->type != 'essay' ? 'display:none;' : '' }}">
                <p class="text-muted">الأسئلة المقالية لا تحتاج إجابة صحيحة محددة.</p>
            </div>

            <button type="submit" class="btn btn-primary">تحديث السؤال</button>
            <a href="{{ route('teacher.questions.index', $question->exam_id) }}" class="btn btn-secondary">إلغاء</a>
        </form>
    </div>

    <script>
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
@endsection
