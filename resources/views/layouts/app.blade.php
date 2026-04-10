<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة المدرسة</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">

    <!-- App CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <!-- تحسين الخط -->
    <style>
        body {
            font-family: 'Tajawal', sans-serif;
            background-color: #f5f7fb;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            right: 0;
            top: 0;
            background: linear-gradient(180deg, #0f172a, #1e293b);
            color: white;
            padding-top: 20px;
        }

        .sidebar a,
        .sidebar button {
            display: block;
            width: 100%;
            padding: 12px 20px;
            color: #e2e8f0;
            text-decoration: none;
            border: none;
            background: none;
            text-align: right;
            transition: 0.3s;
        }

        .sidebar a:hover,
        .sidebar button:hover {
            background-color: rgba(255, 255, 255, 0.08);
            color: #fff;
        }

        .sidebar-header {
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 10px;
            padding-bottom: 10px;
        }

        .main-content {
            margin-right: 260px;
            padding: 25px;
        }

        .page-header {
            margin-bottom: 20px;
        }

        .dropdown-content {
            display: none;
            background: rgba(255, 255, 255, 0.05);
        }

        .dropdown-content a {
            padding-right: 35px;
        }

        .card {
            border-radius: 12px;
        }
    </style>
</head>

<body>

    @php
        $role = auth()->user()->role ?? null;
    @endphp

    <!-- Sidebar -->
    <div class="sidebar">

        <div class="sidebar-header text-center">
            <h5 class="text-white">
                <i class="fas fa-school me-1"></i>
                نظام المدرسة الذكي
            </h5>
        </div>

        <ul class="sidebar-menu list-unstyled">

            <!-- الرئيسية -->
            <li>
                @if($role == 'admin')
                    <a href="/dashboard"><i class="fas fa-home"></i> الرئيسية</a>
                @elseif($role == 'teacher')
                    <a href="/teacher/dashboard"><i class="fas fa-home"></i> الرئيسية</a>
                @elseif($role == 'student')
                    <a href="/student/dashboard"><i class="fas fa-home"></i> الرئيسية</a>
                @endif
            </li>

            <!-- Admin -->
            @if($role == 'admin')

                <li class="dropdown">
                    <button onclick="toggleDropdown('studentsDropdown')">
                        <i class="fas fa-users"></i> إدارة الطلاب
                    </button>
                    <div id="studentsDropdown" class="dropdown-content">
                        <a href="{{ route('students.index') }}">عرض الطلاب</a>
                        <a href="{{ route('students.create') }}">إضافة طالب</a>
                    </div>
                </li>

                <li class="dropdown">
                    <button onclick="toggleDropdown('teachersDropdown')">
                        <i class="fas fa-chalkboard-teacher"></i> إدارة المعلمين
                    </button>
                    <div id="teachersDropdown" class="dropdown-content">
                        <a href="{{ route('teachers.index') }}">عرض المعلمين</a>
                        <a href="{{ route('teachers.create') }}">إضافة معلم</a>
                    </div>
                </li>

                <li>
                    <a href="{{ route('subjects.index') }}">
                        <i class="fas fa-book"></i> المواد
                    </a>
                </li>

                <li>
                    <a href="{{ route('reports.students') }}">
                        <i class="fas fa-chart-bar"></i> التقارير
                    </a>
                </li>

            @endif

            <!-- Teacher -->
            @if($role == 'teacher')

                <li>
                    <a href="{{ route('teacher.exams.index') }}">
                        <i class="fas fa-file-alt"></i> إدارة الامتحانات
                    </a>
                </li>

                <li>
                    <a href="{{ route('teacher.students') }}">
                        <i class="fas fa-users"></i> الطلاب
                    </a>
                </li>

                <li>
                    <a href="{{ route('teacher.reports') }}">
                        <i class="fas fa-chart-line"></i> تقارير الطلاب
                    </a>
                </li>

                <li>
                    <a href="{{ route('teacher.essays.index') }}">
                        <i class="fas fa-pen-alt"></i> مراجعة المقالية
                    </a>
                </li>

            @endif

            <!-- Student -->
            @if($role == 'student')

                <li>
                    <a href="{{ route('student.dashboard') }}">
                        <i class="fas fa-user"></i> صفحتي
                    </a>
                </li>

                <li>
                    <a href="{{ route('student.exams.index') }}">
                        <i class="fas fa-file-alt"></i> الامتحانات
                    </a>
                </li>

                <li>
                    <a href="{{ route('student.results') }}">
                        <i class="fas fa-chart-line"></i> نتائجي
                    </a>
                </li>

            @endif

            <!-- Logout -->
            <li class="mt-3">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">
                        <i class="fas fa-sign-out-alt"></i> تسجيل الخروج
                    </button>
                </form>
            </li>

        </ul>

    </div>

    <!-- Main -->
    <div class="main-content">

        <div class="page-header">
            <h3>@yield('page-title', 'لوحة التحكم')</h3>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @yield('content')

    </div>

    <!-- JS -->
    <script src="{{ asset('js/app.js') }}"></script>

    <!-- Dropdown Script -->
    <script>
        function toggleDropdown(id) {
            let el = document.getElementById(id);
            el.style.display = (el.style.display === 'block') ? 'none' : 'block';
        }
    </script>

    @yield('scripts')

</body>

</html>