@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <h3 class="mb-4">📊 تقارير الطلاب</h3>

    @if($results->count() > 0)

        <table class="table table-bordered text-center">
            <thead class="table-primary">
                <tr>
                    <th>#</th>
                    <th>اسم الطالب</th>
                    <th>الامتحان</th>
                    <th>الدرجة</th>
                    <th>التاريخ</th>
                </tr>
            </thead>

            <tbody>

                @foreach($results as $result)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $result->student->name }}</td>
                        <td>{{ $result->exam->title }}</td>
                        <td>{{ $result->total_score }}</td>
                        <td>{{ $result->created_at->format('Y-m-d') }}</td>
                    </tr>
                @endforeach

            </tbody>

        </table>

    @else
        <div class="alert alert-info text-center">
            لا توجد تقارير حالياً
        </div>
    @endif

</div>

@endsection