<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام التعلم الذكي - تسجيل الدخول</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #4e73df, #1cc88a);
            font-family: 'Tajawal', sans-serif;
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        .login-card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            width: 100%;
            max-width: 420px;
            background: white;
            z-index: 2;
        }

        .login-header {
            background: linear-gradient(135deg, #4e73df, #224abe);
            color: white;
            padding: 2rem;
            text-align: center;
        }

        .login-body {
            padding: 2rem;
        }

        .form-control {
            border-radius: 0.5rem;
        }

        .btn-login {
            background-color: #4e73df;
            border: none;
            padding: 0.75rem;
            font-weight: bold;
        }

        .btn-login:hover {
            background-color: #2e59d9;
        }

        .side-text {
            position: absolute;
            right: 8%;
            top: 50%;
            transform: translateY(-50%);
            color: white;
            max-width: 350px;
        }

        .side-text h2 {
            font-weight: bold;
        }
    </style>
</head>

<body>

    <!-- 🎓 النص الجانبي (يظهر فقط على الشاشات الكبيرة) -->
    <div class="side-text d-none d-lg-block">
        <h2>🎓 نظام التعلم الذكي</h2>
        <p>
            منصة تعليمية حديثة تساعد الطلاب، وخاصة ذوي الاحتياجات الخاصة،
            على التعلم بطريقة تفاعلية ومتطورة.
        </p>
    </div>

    <!-- 🔐 Login Card -->
    <div class="login-card">

        <div class="login-header">
            <div style="font-size:40px;">🤖</div>
            <h4>نظام التعلم الذكي</h4>
            <p>منصة تعليمية لذوي الاحتياجات الخاصة</p>
        </div>

        <div class="login-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}"> @csrf

                <div class="mb-3">
                    <input type="email" name="email" class="form-control" placeholder="📧 البريد الإلكتروني" required>
                </div>

                <div class="mb-3">
                    <input type="password" name="password" class="form-control" placeholder="🔒 كلمة المرور" required>
                </div>

                <button type="submit" class="btn btn-login w-100">
                    تسجيل الدخول
                </button>
                <p class="text-center mt-3 text-muted" style="font-size:13px;">
                    نظام يدعم التعلم التفاعلي لذوي الاحتياجات الخاصة
                </p>

                <div class="text-center mt-4">
                    <small>© 2026 مشروع التخرج - نظام التعلم الذكي</small>
                </div>

            </form>
        </div>
    </div>


</body>

</html>