<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بوابة الطالب</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Tajawal', sans-serif;
            background: #f4f6f9;
        }

        .student-navbar {
            background: linear-gradient(135deg, #1e3a5f, #2d6a9f);
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        .student-navbar .brand {
            color: white;
            font-size: 18px;
            font-weight: 700;
        }

        .student-navbar .nav-links a {
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            margin-right: 20px;
            font-size: 14px;
            transition: color 0.2s;
        }

        .student-navbar .nav-links a:hover {
            color: white;
        }

        .student-navbar .user-info {
            color: rgba(255, 255, 255, 0.85);
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .student-content {
            padding: 30px;
            max-width: 900px;
            margin: 0 auto;
        }

        .page-title {
            font-size: 22px;
            font-weight: 700;
            color: #1e3a5f;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #2d6a9f;
        }
    </style>
</head>

<body>

    {{-- Navbar --}}
    <div class="student-navbar">
        <div class="brand">
            <i class="fas fa-graduation-cap me-2"></i>
            بوابة الطالب
        </div>

        <div class="nav-links">
            <a href="{{ route('student.dashboard') }}">
                <i class="fas fa-home me-1"></i> الرئيسية
            </a>
            <a href="{{ route('student.exams.index') }}">
                <i class="fas fa-file-alt me-1"></i> الامتحانات
            </a>
            <a href="{{ route('student.results') }}">
                <i class="fas fa-chart-bar me-1"></i> النتائج
            </a>
        </div>

        <div class="user-info">
            <span><i class="fas fa-user-circle me-1"></i> {{ Auth::user()->name }}</span>
            <a href="{{ route('login') }}"
                style="color:rgba(255,255,255,0.7); font-size:13px; text-decoration:none;">
                <i class="fas fa-sign-out-alt me-1"></i> خروج
            </a>
        </div>
    </div>

    {{-- Content --}}
    <div class="student-content">
        <div class="page-title">@yield('page-title', 'بوابة الطالب')</div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>


    {{-- Jarvis Status --}}
    <div style="position:fixed; bottom:20px; right:20px; z-index:9999; width:280px;">
        <div id="jarvis-messages"
            style="background:#1e1e2e; border-radius:12px; padding:10px; width:100%; height:200px; overflow-y:auto; display:none; box-shadow: 0 4px 20px rgba(0,0,0,0.3); margin-bottom:8px;">
        </div>
        <div style="display:flex; justify-content:flex-end;">
            <div id="jarvis-status"
                style="font-size:12px; color:#555; background:rgba(0,0,0,0.1); padding:4px 10px; border-radius:20px;">
                Checking...
            </div>
        </div>
    </div>

    <script>
        let jarvisRunning = false;
        let isListening = false;
        let backgroundPoll = null;

        function addMessage(type, text) {
            const box = document.getElementById('jarvis-messages');
            box.style.display = 'block';
            const div = document.createElement('div');
            div.style.cssText = `
                margin: 4px 0;
                padding: 6px 10px;
                border-radius: 8px;
                font-size: 13px;
                color: white;
                font-family: 'Tajawal', sans-serif;
                background: ${type === 'user' ? '#4f46e5' : type === 'status' ? '#374151' : '#16a34a'};
                text-align: right;
                direction: rtl;
            `;
            div.innerText = text;
            box.appendChild(div);
            box.scrollTop = box.scrollHeight;
        }

        function clearMessages() {
            document.getElementById('jarvis-messages').innerHTML = '';
        }

        async function checkStatus() {
            try {
                const res = await fetch('/jarvis/status');
                const data = await res.json();
                jarvisRunning = data.running;
                document.getElementById('jarvis-status').innerText = data.running ? '🟢 Blueberry يعمل' :
                    '🔴 Blueberry متوقف';
            } catch (e) {
                document.getElementById('jarvis-status').innerText = '🔴 Blueberry متوقف';
                jarvisRunning = false;
            }
        }

        function handleResult(data) {
            isListening = false;

            if (data.query) {
                addMessage('user', '🗣️ ' + data.query);
            }

            if (data.route) {
                addMessage('assistant', '✅ جاري الانتقال...');
                setTimeout(() => {
                    window.location.href = data.route;
                }, 1000);
            } else if (data.query) {
                addMessage('assistant', '❌ لم يتم التعرف على الأمر');
            } else {
                addMessage('assistant', '❌ لم يتم سماع أي شيء، حاول مرة أخرى');
            }
        }

        function playBeep() {
            try {
                const ctx = new(window.AudioContext || window.webkitAudioContext)();
                const o1 = ctx.createOscillator();
                const g1 = ctx.createGain();
                o1.connect(g1);
                g1.connect(ctx.destination);
                o1.frequency.value = 880;
                g1.gain.setValueAtTime(0.3, ctx.currentTime);
                g1.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.2);
                o1.start(ctx.currentTime);
                o1.stop(ctx.currentTime + 0.2);

                const o2 = ctx.createOscillator();
                const g2 = ctx.createGain();
                o2.connect(g2);
                g2.connect(ctx.destination);
                o2.frequency.value = 1100;
                g2.gain.setValueAtTime(0.3, ctx.currentTime + 0.25);
                g2.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.45);
                o2.start(ctx.currentTime + 0.25);
                o2.stop(ctx.currentTime + 0.45);
            } catch (e) {}
        }

        function showHotwordNotification() {
            playBeep();

            const toast = document.createElement('div');
            toast.style.cssText = `
                position: fixed;
                top: 20px;
                left: 50%;
                transform: translateX(-50%);
                background: #1e3a5f;
                color: white;
                padding: 12px 24px;
                border-radius: 50px;
                font-family: 'Tajawal', sans-serif;
                font-size: 15px;
                z-index: 99999;
                box-shadow: 0 4px 20px rgba(0,0,0,0.3);
                transition: opacity 0.5s;
                direction: rtl;
            `;
            toast.innerHTML = '🎙️ تم سماع كلمة التفعيل — تحدث الآن';
            document.body.appendChild(toast);
            setTimeout(() => {
                toast.style.opacity = '0';
                setTimeout(() => toast.remove(), 500);
            }, 3000);
        }

        function startBackgroundPoll() {
            if (backgroundPoll) return;

            let wasListening = false; // ← track previous state

            backgroundPoll = setInterval(async () => {
                try {
                    const res = await fetch('http://127.0.0.1:5000/result');
                    const data = await res.json();

                    // Trigger listen on hotword
                    if (data.hotword_detected && !isListening) {
                        isListening = true;
                        wasListening = true;
                        fetch('http://127.0.0.1:5000/listen?role=student').catch(() => {});
                        showHotwordNotification();
                        clearMessages();
                        addMessage('status', '🎙️ جاري الاستماع...');
                        return;
                    }

                    // ← KEY FIX: detect the moment listening STOPS (transition: was listening → not listening)
                    const justFinished = wasListening && !data.listening && !data.processing;
                    wasListening = data.listening || data.processing;

                    if (!justFinished) return; // nothing new to process
                    isListening = false;

                    if (data.query) {
                        addMessage('user', '🗣️ ' + data.query);
                    }

                    if (window.__extraVoiceActions && window.__extraVoiceActions(data)) return;

                    if (data.action === 'help') {
                        addMessage('assistant', '🆘 جاري قراءة الأوامر المتاحة...');

                    } else if (data.action === 'open_exam') {
                        addMessage('assistant', '📝 جاري فتح الامتحان...');
                        setTimeout(() => {
                            window.location.href = data.route;
                        }, 1000);

                    } else if (data.action === 'next_question') {
                        const newIdx = data.action_data?.question_index;
                        addMessage('assistant', `➡️ السؤال ${newIdx + 1}`);
                        if (data.action_data?.question_id && data.action_data?.answer) {
                            selectAnswer(data.action_data.question_id, data.action_data.answer);
                        }
                        focusQuestion(newIdx);

                    } else if (data.action === 'select_answer') {
                        selectAnswer(data.action_data?.question_id, data.action_data?.answer);
                        addMessage('assistant', `✅ تم اختيار ${data.action_data?.answer}`);

                    } else if (data.action === 'essay_answer') {
                        // ← NEW: fill textarea
                        const qid = data.action_data?.question_id;
                        const answer = data.action_data?.answer;
                        const textarea = document.querySelector(`textarea[name="question_${qid}"]`);
                        if (textarea) {
                            textarea.value = answer;
                            textarea.style.background = '#d1fae5';
                            addMessage('assistant', `✅ تم تسجيل الإجابة`);
                        }

                    } else if (data.action === 'read_timer') {
                        const secs = typeof window.examRemainingSeconds !== 'undefined'
                            ? window.examRemainingSeconds : null;
                        if (secs === null || secs <= 0) {
                            fetch('http://127.0.0.1:5000/speak-arabic', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json' },
                                body: JSON.stringify({ text: 'لا يوجد عداد وقت لهذا الامتحان' })
                            }).catch(() => {});
                            addMessage('assistant', '⏱️ لا يوجد عداد وقت');
                        } else {
                            const h = Math.floor(secs / 3600);
                            const m = Math.floor((secs % 3600) / 60);
                            const s = secs % 60;
                            let timeText = '';
                            if (h > 0) timeText += `${h} ساعة و`;
                            if (m > 0) timeText += `${m} دقيقة و`;
                            if (s > 0 || (h === 0 && m === 0)) timeText += `${s} ثانية`;
                            timeText = timeText.replace(/ و$/, '');
                            fetch('http://127.0.0.1:5000/speak-arabic', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json' },
                                body: JSON.stringify({ text: `الوقت المتبقي: ${timeText}` })
                            }).catch(() => {});
                            addMessage('assistant', `⏱️ الوقت المتبقي: ${timeText}`);
                        }

                    } else if (data.action === 'read_question') {
                        addMessage('assistant', '📖 جاري قراءة السؤال...');
                        focusQuestion(data.action_data?.question_index ?? 0);

                    } else if (data.action === 'prev_question') {
                        const prevIdx = data.action_data?.question_index;
                        addMessage('assistant', `⬅️ السؤال ${prevIdx + 1}`);
                        focusQuestion(prevIdx);

                    } else if (data.action === 'submit_confirm') {
                        addMessage('assistant',
                            `⚠️ أجبت على ${data.action_data?.answered} من ${data.action_data?.total}. قل سلم مرة أخرى للتأكيد`
                        );

                    } else if (data.action === 'submit_exam') {
                        addMessage('assistant', '✅ جاري تسليم الامتحان...');
                        setTimeout(() => {
                            const form = document.querySelector('form');
                            if (form) form.submit();
                        }, 1500);

                    } else if (data.action === 'read_review') {
                        addMessage('assistant', '📖 جاري قراءة المراجعة...');
                        fetch('http://127.0.0.1:5000/results/detail/read', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({})
                        }).catch(() => {});

                    } else if (data.route) {
                        addMessage('assistant', '✅ جاري الانتقال...');
                        setTimeout(() => {
                            window.location.href = data.route;
                        }, 1000);

                    } else if (data.query) {
                        addMessage('assistant', '❌ لم يتم التعرف على الأمر');
                    }

                } catch (e) {}
            }, 1000);
        }

        // ── Scroll to a question card by its 0-based index ────────────────────────
        function focusQuestion(index) {
            const questions = window.bbQuestions;
            if (!questions || index < 0 || index >= questions.length) return;

            const qid = questions[index].id;
            const card = document.getElementById('question-card-' + qid);
            if (!card) return;

            // Remove highlight from all cards
            document.querySelectorAll('[id^="question-card-"]').forEach(c => {
                c.style.outline = '';
                c.style.boxShadow = '';
            });

            // Highlight + scroll
            card.style.outline = '3px solid #2d6a9f';
            card.style.boxShadow = '0 0 0 6px rgba(45,106,159,0.15)';
            card.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        // ← extract shared helper so both poll handlers use it
        function selectAnswer(qid, answer) {
            const input = document.querySelector(`input[name="question_${qid}"][value="${answer}"]`);
            if (input) {
                input.checked = true;
                const formCheck = input.closest('.form-check');
                if (formCheck) {
                    formCheck.style.background = '#d1fae5';
                    formCheck.style.borderRadius = '8px';
                    formCheck.style.padding = '4px 8px';
                }
            }
        }

        // ── Blueberry helpers callable from any page ──────────────────────────────

        window.startBlueberryExam = function(questions, title) {
            fetch('http://127.0.0.1:5000/exam/start', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ questions: questions, title: title })
            }).catch(() => {});
        };

        window.readCurrentQuestion = function() {
            fetch('http://127.0.0.1:5000/exam/read-current', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({})
            }).catch(() => {});
        };

        window.startBlueberryReview = function(reviewData) {
            fetch('http://127.0.0.1:5000/results/detail/read', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({})
            }).catch(() => {});
        };

        window.startBlueberryReadScores = function(scores) {
            if (!scores || scores.length === 0) {
                fetch('http://127.0.0.1:5000/speak-arabic', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ text: 'لا توجد نتائج حتى الآن' })
                }).catch(() => {});
                return;
            }
            const text = scores.map(s =>
                `${s.exam_name}: ${s.score} من ${s.max_score}`
            ).join('، ');
            fetch('http://127.0.0.1:5000/speak-arabic', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ text: `نتائجك: ${text}` })
            }).catch(() => {});
        };

        // Flash messages spoken aloud for blind users
        @if(session('success'))
        window.__flashSuccess = @json(session('success'));
        @endif
        @if(session('error'))
        window.__flashError = @json(session('error'));
        @endif

        window.addEventListener('load', () => {
            fetch('http://127.0.0.1:5000/set-role', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ role: 'student' })
            }).catch(() => {});

            // Read flash messages aloud
            if (window.__flashSuccess) {
                setTimeout(() => {
                    fetch('http://127.0.0.1:5000/page/announce', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ page: 'flash_success', message: window.__flashSuccess })
                    }).catch(() => {});
                }, 800);
            }
            if (window.__flashError) {
                setTimeout(() => {
                    fetch('http://127.0.0.1:5000/page/announce', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ page: 'flash_error', message: window.__flashError })
                    }).catch(() => {});
                }, 800);
            }

            checkStatus();
            setInterval(checkStatus, 5000);
            startBackgroundPoll();
        });

        // Stop all Blueberry states on page navigation
        window.addEventListener('beforeunload', () => {
            navigator.sendBeacon('http://127.0.0.1:5000/exam/stop');
            navigator.sendBeacon('http://127.0.0.1:5000/exam/list/stop');
            navigator.sendBeacon('http://127.0.0.1:5000/results/list/stop');
            navigator.sendBeacon('http://127.0.0.1:5000/results/detail/stop');
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
    @stack('scripts')
</body>

</html>
