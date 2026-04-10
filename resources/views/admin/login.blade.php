<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام التعلم الذكي — تسجيل الدخول</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Tajawal', sans-serif;
            min-height: 100vh;
            display: flex;
            background: #f0f2f5;
        }

        /* ── Left panel (branding) ── */
        .brand-panel {
            width: 45%;
            background: linear-gradient(160deg, #1e3a5f 0%, #2d6a9f 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
            padding: 4rem 3.5rem;
            color: white;
        }

        .brand-panel .logo-mark {
            width: 56px;
            height: 56px;
            background: rgba(255,255,255,0.15);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin-bottom: 2rem;
            color: white;
        }

        .brand-panel h1 {
            font-size: 1.9rem;
            font-weight: 700;
            line-height: 1.4;
            margin-bottom: 1rem;
        }

        .brand-panel p {
            font-size: 1rem;
            font-weight: 300;
            opacity: 0.85;
            line-height: 1.8;
            max-width: 340px;
        }

        .brand-panel .feature-list {
            margin-top: 2.5rem;
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .brand-panel .feature-list li {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .brand-panel .feature-list li i {
            width: 20px;
            text-align: center;
            opacity: 0.7;
        }

        /* ── Right panel (form) ── */
        .form-panel {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 3rem 2rem;
            background: #fff;
        }

        .form-inner {
            width: 100%;
            max-width: 400px;
        }

        .form-inner h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1e3a5f;
            margin-bottom: 0.4rem;
        }

        .form-inner .subtitle {
            font-size: 0.9rem;
            color: #6b7280;
            margin-bottom: 2rem;
        }

        .form-label {
            font-size: 0.875rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.4rem;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 15px;
            pointer-events: none;
        }

        .input-wrapper input {
            padding-right: 2.8rem;
            height: 48px;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            font-family: 'Tajawal', sans-serif;
            font-size: 0.95rem;
            color: #111827;
            transition: border-color .2s, box-shadow .2s;
            width: 100%;
        }

        .input-wrapper input:focus {
            outline: none;
            border-color: #2d6a9f;
            box-shadow: 0 0 0 3px rgba(45,106,159,0.12);
        }

        .btn-signin {
            width: 100%;
            height: 48px;
            background: linear-gradient(135deg, #1e3a5f, #2d6a9f);
            color: white;
            border: none;
            border-radius: 10px;
            font-family: 'Tajawal', sans-serif;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: opacity .2s, transform .1s;
            margin-top: 0.5rem;
        }

        .btn-signin:hover  { opacity: 0.93; }
        .btn-signin:active { transform: scale(0.99); }

        .alert-danger {
            border-radius: 10px;
            font-size: 0.9rem;
            padding: 0.75rem 1rem;
            margin-bottom: 1.25rem;
        }

        .footer-note {
            margin-top: 2.5rem;
            font-size: 0.78rem;
            color: #9ca3af;
            text-align: center;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .brand-panel { display: none; }
            .form-panel  { background: #f0f2f5; }
            .form-inner  { background: white; border-radius: 16px; padding: 2rem; box-shadow: 0 4px 24px rgba(0,0,0,0.08); }
        }
    </style>
</head>

<body>

    <!-- Brand panel -->
    <div class="brand-panel d-none d-md-flex">
        <div class="logo-mark">
            <i class="fas fa-graduation-cap"></i>
        </div>
        <h1>نظام التعلم<br>الذكي</h1>
        <p>منصة تعليمية متكاملة مصممة لدعم الطلاب، وخاصة ذوي الاحتياجات الخاصة، بأدوات تفاعلية وذكاء اصطناعي.</p>
        <ul class="feature-list">
            <li><i class="fas fa-brain"></i> تحليل أداء الطلاب بالذكاء الاصطناعي</li>
            <li><i class="fas fa-microphone-alt"></i> مساعد صوتي تفاعلي بالعربية</li>
            <li><i class="fas fa-file-alt"></i> إدارة الامتحانات والنتائج</li>
            <li><i class="fas fa-users"></i> بيئة تعاونية بين المعلم والطالب</li>
        </ul>
    </div>

    <!-- Form panel -->
    <div class="form-panel">
        <div class="form-inner">

            <h2>تسجيل الدخول</h2>
            <p class="subtitle">أدخل بياناتك للوصول إلى حسابك</p>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}">
                @csrf

                <div class="mb-4">
                    <label class="form-label">اسم المستخدم</label>
                    <div class="input-wrapper">
                        <i class="fas fa-user"></i>
                        <input type="text" name="email"
                               placeholder="الرقم الأكاديمي أو رقم الهوية"
                               autocomplete="username" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">كلمة المرور</label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password"
                               placeholder="أدخل كلمة المرور"
                               autocomplete="current-password" required>
                    </div>
                </div>

                <button type="submit" class="btn-signin">دخول</button>

            </form>

            <p class="footer-note">
                &copy; {{ date('Y') }} نظام التعلم الذكي &mdash; جميع الحقوق محفوظة
            </p>
        </div>
    </div>

</body>
</html>
