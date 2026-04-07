@extends('layouts.student')

@section('content')
<div class="container mt-4">

    <h4>📊 نتائج الامتحانات</h4>

    <ul class="list-group mt-3">

        @foreach ($results as $result)

            @php
                $totalMarks = $result->exam->questions->sum('marks');
            @endphp

            <li class="list-group-item d-flex justify-content-between align-items-center">

                {{ $result->exam->title }}

                <div>
                    <span class="badge bg-info">
                        درجتك: {{ $result->total_score }} / {{ $totalMarks }}
                    </span>

                    <a href="{{ route('student.exams.result', $result->id) }}"
                       class="btn btn-sm btn-primary">
                       مراجعة الأسئلة
                    </a>
                </div>

            </li>

        @endforeach

    </ul>

</div>
@endsection