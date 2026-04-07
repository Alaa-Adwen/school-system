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
            <a href="{{ route('student.exams.index') }}">
                <i class="fas fa-file-alt me-1"></i> الامتحانات
            </a>
            <a href="{{ route('student.results') }}">
                <i class="fas fa-chart-bar me-1"></i> النتائج
            </a>
        </div>

        <div class="user-info">
            <span><i class="fas fa-user-circle me-1"></i> {{ Auth::user()->name }}</span>
            <a href="{{ route('admin.login') }}"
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

            backgroundPoll = setInterval(async () => {
                try {
                    const res = await fetch('http://127.0.0.1:5000/result');
                    const data = await res.json();

                    if (data.hotword_detected && !isListening) {
                        isListening = true;
                        // ✅ Pass role=student
                        fetch('http://127.0.0.1:5000/listen?role=student').catch(() => {});
                        showHotwordNotification();
                        clearMessages();
                        addMessage('status', '🎙️ تم اكتشاف كلمة التفعيل — جاري الاستماع...');
                    }

                    if (!data.listening && !data.processing && isListening) {
                        handleResult(data);
                    }

                } catch (e) {}
            }, 1000);
        }

        window.addEventListener('load', () => {
            checkStatus();
            setInterval(checkStatus, 5000);
            startBackgroundPoll();
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
    @stack('scripts')
</body>

</html>
