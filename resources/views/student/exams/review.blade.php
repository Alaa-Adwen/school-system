@extends('layouts.student')

@section('content')
    <div class="container mt-4">
        <h4>نتائج امتحان: {{ $studentExam->exam->title }}</h4>
        <div class="alert alert-info">
            الدرجة الكلية: {{ $studentExam->total_score }} / {{ $studentExam->exam->total_marks }}
        </div>

        @foreach ($studentExam->exam->questions as $question)
            @php
                $answer = $studentExam->answers->firstWhere('question_id', $question->id);
                $isCorrect = $answer && $answer->marks_awarded > 0;
            @endphp

            <div class="card mb-3 border-{{ $isCorrect ? 'success' : 'danger' }}">
                <div class="card-body">
                    <p><strong>{{ $loop->iteration }}. {{ $question->question_text }}</strong></p>

                    @if ($question->type == 'mcq')
                        @php
                            $options = is_array($question->options)
                                ? $question->options
                                : json_decode($question->options, true) ?? [];
                        @endphp
                        @foreach ($options as $key => $option)
                            <div
                                class="p-1 rounded mb-1
                            {{ $key == $question->correct_answer ? 'bg-success text-white' : '' }}
                            {{ $answer && $answer->answer_text == $key && $key != $question->correct_answer ? 'bg-danger text-white' : '' }}">
                                {{ $key }}: {{ $option }}
                            </div>
                        @endforeach
                    @elseif($question->type == 'true_false')
                        <p>إجابتك:
                            <strong>{{ $answer ? ($answer->answer_text == 'true' ? 'صح' : 'خطأ') : 'لم تجب' }}</strong>
                        </p>
                        <p>الإجابة الصحيحة: <strong>{{ $question->correct_answer == 'true' ? 'صح' : 'خطأ' }}</strong></p>
                    @elseif($question->type == 'essay')
                        <p>إجابتك: <strong>{{ $answer ? $answer->answer_text : 'لم تجب' }}</strong></p>
                    @endif

                    <small class="text-muted">
                        الدرجات: {{ $answer ? $answer->marks_awarded : 0 }} / {{ $question->marks }}
                        @if ($isCorrect)
                            ✅
                        @else
                            ❌
                        @endif
                    </small>
                </div>
            </div>
        @endforeach

        <a href="{{ route('student.results') }}" class="btn btn-secondary">رجوع</a>
    </div>
@endsection
