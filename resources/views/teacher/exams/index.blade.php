@extends('layouts.app')

@section('content')
    <div class="container mt-4">

        <div class="card">


            <div class="card-header d-flex justify-content-between">
                <h5>قائمة الامتحانات</h5>
                <a href="{{ route('teacher.exams.create') }}" class="btn btn-primary">
                    إنشاء امتحان
                </a>
            </div>

            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>عنوان الامتحان</th>
                            <th>الوصف</th>
                            <th>الدرجة الكاملة</th>
                            <th>وقت البدء</th>
                            <th>وقت الانتهاء</th>
                            <th>الحالة</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($exams as $exam)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $exam->title }}</td>
                            <td>{{ $exam->description }}</td>
                            <td>{{ $exam->total_marks }}</td>
                            <td>{{ $exam->start_time }}</td>
                            <td>{{ $exam->end_time }}</td>
                            <td>{{ ucfirst($exam->status) }}</td>
                            <td>
                                <a href="{{ route('teacher.exams.edit', $exam->id) }}" class="btn btn-sm btn-primary">تعديل</a>

                                <a href="{{ route('teacher.questions.index', $exam->id) }}" class="btn btn-sm btn-info">
                                    الأسئلة
                                </a>

                                <form action="{{ route('teacher.exams.destroy', $exam->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من حذف هذا الامتحان؟')">حذف</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>

    </div>
@endsection
