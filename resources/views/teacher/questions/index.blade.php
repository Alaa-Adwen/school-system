@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h4>إدارة أسئلة الامتحان: {{ $exam->title }}</h4>

    <a href="{{ route('teacher.questions.create', $exam->id) }}" class="btn btn-success mb-3">إضافة سؤال جديد</a>

    @if($exam->questions->isEmpty())
        <p>لا توجد أسئلة في هذا الامتحان بعد.</p>
    @else
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>نص السؤال</th>
                    <th>نوع السؤال</th>
                    <th>الدرجة</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($exam->questions as $question)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $question->question_text }}</td>
                    <td>{{ ucfirst($question->type) }}</td>
                    <td>{{ $question->marks }}</td>
                    <td>
                        <a href="{{ route('teacher.questions.edit', $question->id) }}" class="btn btn-sm btn-primary">تعديل</a>

                        <form action="{{ route('teacher.questions.destroy', $question->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من حذف هذا السؤال؟')">حذف</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
