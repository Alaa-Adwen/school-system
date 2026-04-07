@extends('layouts.student')

@section('content')
<div class="container mt-4">

    <h4>📊 نتيجة الامتحان: {{ $studentExam->exam->title }}</h4>

    @php
        $totalMarks = $studentExam->answers->sum(fn($a) => $a->question->marks);
    @endphp

    <div class="alert alert-info">
        درجتك: {{ $studentExam->total_score }} / {{ $totalMarks }}
    </div>

    @foreach($studentExam->answers as $answer)

        @php
            $options = is_array($answer->question->options)
                ? $answer->question->options
                : json_decode($answer->question->options, true) ?? [];

            $studentAnswer = $answer->answer_text;
            $correctAnswer = $answer->question->correct_answer;

            $isCorrect = $answer->marks_awarded > 0;
        @endphp

        <div class="card mb-4 p-3 shadow-sm">

            <!-- السؤال -->
            <h5>سؤال {{ $loop->iteration }}</h5>
            <p>{{ $answer->question->question_text }}</p>

            <!-- عرض الخيارات -->
            @if(!empty($options))
                @foreach($options as $key => $option)

                    @php
                        $isStudent = $studentAnswer == $key;
                        $isCorrectOption = $correctAnswer == $key;

                        $class = '';

                        if($isCorrectOption){
                            $class = 'bg-success text-white'; // الصح
                        } elseif($isStudent && !$isCorrectOption){
                            $class = 'bg-danger text-white'; // اختيار الطالب الغلط
                        } else {
                            $class = 'border';
                        }
                    @endphp

                    <div class="p-2 mb-2 rounded {{ $class }}">
                        {{ $option }}

                        @if($isStudent)
                            ⭐ (اختيارك)
                        @endif

                        @if($isCorrectOption)
                            ✅ (الإجابة الصحيحة)
                        @endif
                    </div>

                @endforeach
            @else
                <!-- في حالة essay -->
                <p>
                    إجابتك:
                    <strong class="{{ $isCorrect ? 'text-success' : 'text-danger' }}">
                        {{ $studentAnswer }}
                    </strong>
                </p>
            @endif

            <!-- النتيجة -->
            @if($isCorrect)
                <p class="text-success mt-2">✅ إجابة صحيحة</p>
            @else
                <p class="text-danger mt-2">❌ إجابة خاطئة</p>
            @endif

            <!-- الدرجة -->
            <p>
                الدرجة: {{ $answer->marks_awarded }} / {{ $answer->question->marks }}
            </p>

        </div>

    @endforeach

</div>
@endsection