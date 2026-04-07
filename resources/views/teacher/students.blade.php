@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <h3 class="mb-4">👨‍🎓 طلابي</h3>

    @if($students->count() > 0)

        <table class="table table-bordered text-center">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>الاسم</th>
                    <th>رقم الهوية</th>
                    <th>الصف</th>
                </tr>
            </thead>
            <tbody>

                @foreach($students as $student)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->national_id }}</td>
                        <td>{{ $student->class_id }}</td>
                    </tr>
                @endforeach

            </tbody>
        </table>

    @else
        <div class="alert alert-warning text-center">
            لا يوجد طلاب مرتبطين بك
        </div>
    @endif

</div>

@endsection