@extends('layouts.student')

@section('content')

    <style>
        body {
            background: linear-gradient(135deg, #4facfe, #00f2fe);
        }

        .exam-header {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 20px;
            color: white;
        }

        .question-card {
            border-radius: 15px;
            transition: 0.3s;
        }

        .question-card:hover {
            transform: scale(1.01);
        }

        .visual {
            border-left: 5px solid #17a2b8;
        }

        .learning {
            border-left: 5px solid #6f42c1;
        }

        .progress {
            height: 10px;
        }
    </style>

    <div class="container mt-4">

        <!-- 🔥 Header -->
        <div class="exam-header mb-4 text-center">
            <h3>📘 {{ $exam->title }}</h3>
            <p>عدد الأسئلة: {{ $questions->count() }}</p>

            <div class="alert alert-warning">
                ⏱️ الوقت المتبقي: <span id="timer">10:00</span>
            </div>

            <!-- 🔥 Progress -->
            <div class="progress mt-3">
                <div id="progressBar" class="progress-bar bg-success" style="width:0%"></div>
            </div>
        </div>

        @if ($questions->isEmpty())
            <p class="text-white text-center">لا توجد أسئلة مناسبة لك حالياً</p>
        @else

            <form method="POST" action="{{ route('student.exams.submit', $exam->id) }}">
                @csrf

                @foreach ($questions as $question)
                    <div class="card mb-4 shadow question-card {{ $question->learning_type }}">

                        <div class="card-body">

                            <!-- نوع السؤال -->
                            @if($question->learning_type == 'visual')
                                <span class="badge bg-info">🖼️ بصري</span>
                            @else
                                <span class="badge bg-purple">📖 نصي</span>
                            @endif

                            <!-- رقم السؤال -->
                            <h5 class="mt-2">
                                سؤال {{ $loop->iteration }} ({{ $question->marks }} درجة)
                            </h5>

                            <!-- نص السؤال -->
                            <p>{{ $question->question_text }}</p>

                            <!-- خيارات -->
                            @if ($question->type == 'mcq')
                                @php
                                    $options = is_array($question->options)
                                        ? $question->options
                                        : json_decode($question->options, true) ?? [];
                                @endphp

                                @foreach ($options as $key => $option)
                                    <div class="form-check mb-2">
                                        <input class="form-check-input answer-input" type="radio" name="question_{{ $question->id }}"
                                            value="{{ $key }}" required>

                                        <label class="form-check-label">
                                            {{ $option }}
                                        </label>
                                    </div>
                                @endforeach

                            @elseif($question->type == 'true_false')

                                <div class="form-check">
                                    <input class="form-check-input answer-input" type="radio" name="question_{{ $question->id }}"
                                        value="true" required>
                                    <label class="form-check-label">صح</label>
                                </div>

                                <div class="form-check">
                                    <input class="form-check-input answer-input" type="radio" name="question_{{ $question->id }}"
                                        value="false" required>
                                    <label class="form-check-label">خطأ</label>
                                </div>

                            @elseif($question->type == 'essay')

                                <textarea class="form-control answer-input" name="question_{{ $question->id }}" rows="4"
                                    placeholder="اكتب إجابتك هنا..." required></textarea>

                            @endif

                        </div>
                    </div>
                @endforeach

                <!-- زر -->
                <div class="text-center mb-5">
                    <button type="submit" class="btn btn-success btn-lg px-5">
                        🚀 تسليم الامتحان
                    </button>
                </div>

            </form>
        @endif

    </div>

    <script>
        // ⏱️ Timer
        let time = 600;
        let total = 600;

        let timer = setInterval(function () {

            let minutes = Math.floor(time / 60);
            let seconds = time % 60;

            document.getElementById('timer').innerText =
                minutes + ":" + (seconds < 10 ? "0" : "") + seconds;

            // 🔥 Progress bar
            let percent = ((total - time) / total) * 100;
            document.getElementById("progressBar").style.width = percent + "%";

            time--;

            if (time < 0) {
                clearInterval(timer);
                alert("⏰ انتهى الوقت! سيتم التسليم تلقائياً");
                document.querySelector("form").submit();
            }

        }, 1000);


        // 🔥 تتبع الإجابات
        let inputs = document.querySelectorAll('.answer-input');
        let answered = 0;

        inputs.forEach(input => {
            input.addEventListener('change', function () {
                answered++;
            });
        });
    </script>

@endsection

<script>
    let startTime = Date.now();
    let answersCount = 0;

    document.querySelectorAll('.answer-input').forEach(input => {
        input.addEventListener('change', function () {
            answersCount++;

            let timeSpent = Math.floor((Date.now() - startTime) / 1000);

            fetch("{{ route('student.analyze') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    time: timeSpent,
                    answers: answersCount
                })
            })
                .then(res => res.json())
                .then(data => {

                    if (data.action === 'hint') {
                        showHint(data.message);
                    }

                    if (data.action === 'harder') {
                        alert(data.message);
                    }

                });
        });
    });

    // 💡 عرض hint
    function showHint(message) {
        let div = document.createElement('div');
        div.innerHTML = message;
        div.style.position = "fixed";
        div.style.bottom = "20px";
        div.style.right = "20px";
        div.style.background = "#ffc107";
        div.style.padding = "15px";
        div.style.borderRadius = "10px";
        div.style.boxShadow = "0 5px 15px rgba(0,0,0,0.3)";

        document.body.appendChild(div);

        setTimeout(() => div.remove(), 3000);
    }
</script>