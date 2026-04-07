# engine/command.py
import pyttsx3
import speech_recognition as sr
import time

messages = []

# Current user role — set by Flask when listen is triggered
current_role = 'admin'

# ===== ADMIN ROUTES =====
ADMIN_ROUTES = {
    'المعلمين': '/teachers',
    'ادارة المعلمين': '/teachers',
    'اضافة معلم': '/teachers/create',
    'تعيين معلم': '/teachers/create',

    'الطلاب': '/students',
    'ادارة الطلاب': '/students',
    'اضافة طالب': '/students/create',
    'تسجيل طالب': '/students/create',

    'المواد': '/subjects',
    'ادارة المواد': '/subjects',
    'المواد الدراسية': '/subjects',
    'اضافة مادة': '/subjects/create',

    'الرئيسية': '/',
    'لوحة التحكم': '/',
    'الصفحة الرئيسية': '/',

    'الفصول': '/classes',
    'ادارة الفصول': '/classes',
    'الصفوف': '/classes',
    'الصفوف الدراسية': '/classes',

    'الدرجات': '/grades',
    'ادارة الدرجات': '/grades',

    'التقارير': '/reports/students',
    'تقارير الطلاب': '/reports/students',
    'تقارير الدرجات': '/reports/grades',
    'احصاءات': '/reports/semesters',

    'التقييمات': '/evaluations',
    'ادارة التقييمات': '/evaluations',

    'المقررات': '/courses',
    'ادارة المقررات': '/courses',
    'الدورات': '/courses',

    'الفصول الدراسية': '/semesters',

    'الاختبارات': '/teacher/exams',
    'ادارة الاختبارات': '/teacher/exams',
    'اضافة اختبار': '/teacher/exams/create',
    'انشاء اختبار': '/teacher/exams/create',

    'الاوراق': '/papers',
    'الاوراق والتقارير': '/papers',
}

# ===== STUDENT ROUTES =====
STUDENT_ROUTES = {
    'الامتحانات': '/student/exams',
    'امتحاناتي': '/student/exams',
    'الاختبارات': '/student/exams',
    'اختباراتي': '/student/exams',
    'حل امتحان': '/student/exams',
    'ابدا الامتحان': '/student/exams',

    'النتائج': '/student/results',
    'نتائجي': '/student/results',
    'درجاتي': '/student/results',
    'اظهر نتائجي': '/student/results',
    'عرض النتائج': '/student/results',

    'الرئيسية': '/student/exams',
    'الصفحة الرئيسية': '/student/exams',
}

# Words to strip before matching
NAV_WORDS = [
    'اذهب', 'اذهب إلى', 'اذهب الى',
    'افتح', 'افتح صفحة', 'افتح قسم',
    'انتقل', 'انتقل إلى', 'انتقل الى',
    'روح', 'روح إلى', 'روح الى',
    'عرض', 'اعرض', 'اظهر',
    'ابدأ', 'ابدا',
    'إلى', 'الى',
    'صفحة', 'قسم',
    'اريد', 'ارني',
]

def clean_query(query):
    cleaned = query.strip()
    for word in NAV_WORDS:
        cleaned = cleaned.replace(word, '').strip()
    return cleaned.strip()

def get_routes():
    """Return routes based on current user role"""
    if current_role == 'student':
        return STUDENT_ROUTES
    return ADMIN_ROUTES

def match_arabic_route(query):
    query = query.strip()
    print(f"Original query: {query} | Role: {current_role}")

    routes = get_routes()

    # Exact match first
    if query in routes:
        return routes[query]

    # Partial match
    for phrase, route in routes.items():
        if phrase in query:
            return route

    # Try after removing navigation words
    cleaned = clean_query(query)
    print(f"Cleaned query: {cleaned}")

    if cleaned in routes:
        return routes[cleaned]

    for phrase, route in routes.items():
        if phrase in cleaned or cleaned in phrase:
            return route

    return None

def speak(text):
    messages.append({'type': 'assistant', 'text': text})
    try:
        engine = pyttsx3.init("sapi5")
        voices = engine.getProperty("voices")
        engine.setProperty("voice", voices[0].id)
        engine.setProperty("rate", 150)
        engine.say(text)
        engine.runAndWait()
    except Exception as e:
        print(f"Speech error: {e}")

def takecommand():
    r = sr.Recognizer()
    try:
        with sr.Microphone() as source:
            print("Listening...")
            messages.append({'type': 'status', 'text': '🎙️ Listening...'})
            r.pause_threshold = 1
            r.adjust_for_ambient_noise(source)
            audio = r.listen(source, 10, 6)

        print("Recognizing...")
        messages.append({'type': 'status', 'text': '⏳ Recognizing...'})
        query = r.recognize_google(audio, language="ar-SA")
        print(f"User said: {query}")
        messages.append({'type': 'user', 'text': query})
        return query

    except sr.UnknownValueError:
        print("Could not understand audio")
        messages.append({'type': 'assistant', 'text': '❌ Could not understand, try again'})
        return ""
    except sr.RequestError as e:
        print(f"Google API error: {e}")
        messages.append({'type': 'assistant', 'text': '❌ Internet connection error'})
        return ""
    except Exception as e:
        print(f"Error in takecommand: {e}")
        return ""

def allCommands(message=None):
    if message is None:
        query = takecommand()
    else:
        query = message
        messages.append({'type': 'user', 'text': query})

    if not query:
        return {'query': '', 'route': None}

    try:
        route = match_arabic_route(query)
        if route:
            speak("Navigating now")
            return {'query': query, 'route': route}

        if "open" in query:
            from engine.feature import openCommand
            openCommand(query)
        elif "on youtube" in query:
            from engine.feature import openYoutube
            openYoutube(query)
        else:
            speak("Sorry, I did not understand that command")

    except Exception as e:
        print(f"Error in allCommands: {e}")

    return {'query': query, 'route': None}
