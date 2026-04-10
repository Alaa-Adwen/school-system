import pyttsx3
import speech_recognition as sr
import time
import os

messages = []
current_role = 'admin'
is_speaking = False

exam_state = {
    'active': False,
    'questions': [],
    'current_index': 0,
    'answers': {},
    'available_exams': [],
    'on_exam_list': False,
    'pending_submit_confirm': False,
}

results_state = {
    'on_results_list': False,
    'available_results': [],
}

results_detail_state = {
    'active': False,
    'review_data': None,
}

ADMIN_ROUTES = {
    'المعلمين': '/teachers',
    'اداره المعلمين': '/teachers',
    'اضافه معلم': '/teachers/create',
    'تعيين معلم': '/teachers/create',
    'الطلاب': '/students',
    'اداره الطلاب': '/students',
    'اضافه طالب': '/students/create',
    'تسجيل طالب': '/students/create',
    'المواد': '/subjects',
    'اداره المواد': '/subjects',
    'المواد الدراسيه': '/subjects',
    'اضافه ماده': '/subjects/create',
    'الرئيسيه': '/',
    'لوحه التحكم': '/',
    'الصفحه الرئيسيه': '/',
    'الفصول': '/classes',
    'اداره الفصول': '/classes',
    'الصفوف': '/classes',
    'الصفوف الدراسيه': '/classes',
    'الدرجات': '/grades',
    'اداره الدرجات': '/grades',
    'التقارير': '/reports/students',
    'تقارير الطلاب': '/reports/students',
    'تقارير الدرجات': '/reports/grades',
    'احصاءات': '/reports/semesters',
    'التقييمات': '/evaluations',
    'اداره التقييمات': '/evaluations',
    'المقررات': '/courses',
    'اداره المقررات': '/courses',
    'الدورات': '/courses',
    'الفصول الدراسيه': '/semesters',
    'الاختبارات': '/teacher/exams',
    'اداره الاختبارات': '/teacher/exams',
    'اضافه اختبار': '/teacher/exams/create',
    'انشاء اختبار': '/teacher/exams/create',
    'الاوراق': '/papers',
    'الاوراق والتقارير': '/papers',
}

STUDENT_ROUTES = {
    # ── Dashboard ──────────────────────────────────────────────────────────
    'الرئيسيه': '/student/dashboard',
    'الصفحه الرئيسيه': '/student/dashboard',
    'لوحه التحكم': '/student/dashboard',
    'لوحتي': '/student/dashboard',
    'الداشبورد': '/student/dashboard',
    'الصفحه الرئيسيه للطالب': '/student/dashboard',

    # ── Exams list ─────────────────────────────────────────────────────────
    'الامتحانات': '/student/exams',
    'امتحاناتي': '/student/exams',
    'الاختبارات': '/student/exams',
    'اختباراتي': '/student/exams',
    'قائمه الامتحانات': '/student/exams',
    'قائمة الاختبارات': '/student/exams',
    'قائمه الاختبارات': '/student/exams',
    'اختبارات': '/student/exams',

    # ── Results list ───────────────────────────────────────────────────────
    'النتائج': '/student/results',
    'نتائجي': '/student/results',
    'درجاتي': '/student/results',
    'اظهر نتائجي': '/student/results',
    'عرض النتائج': '/student/results',
    'نتائج': '/student/results',
    'درجات': '/student/results',
    'اشوف نتائجي': '/student/results',
}

# Context-aware back navigation
BACK_FROM_RESULT_DETAIL = '/student/results'
BACK_FROM_RESULTS_LIST  = '/student/exams'
BACK_FROM_EXAM_LIST     = '/student/exams'

ROUTE_NAMES = {
    '/student/dashboard': 'لوحة التحكم',
    '/student/exams':     'صفحة الامتحانات',
    '/student/results':   'صفحة النتائج',
    '/':                  'الصفحة الرئيسية',
}

PAGE_HELP = {
    'dashboard': (
        "أنت في لوحة التحكم. "
        "الأوامر المتاحة: "
        "قل الامتحانات للذهاب إلى الامتحانات، "
        "قل النتائج لعرض نتائجك، "
        "قل مساعدة لسماع هذه الأوامر مرة أخرى."
    ),
    'exam_list': (
        "أنت في صفحة الامتحانات. "
        "قل افتح الامتحان الأول أو الثاني أو قل اسم الامتحان لفتحه. "
        "قل النتائج للذهاب إلى النتائج. "
        "قل الرئيسية للعودة للوحة التحكم."
    ),
    'exam': (
        "أنت داخل امتحان. "
        "قل اقرأ السؤال لسماع السؤال الحالي. "
        "قل أ أو ب أو ج أو د للإجابة على سؤال اختياري. "
        "قل صح أو خطأ لسؤال صح وخطأ. "
        "تحدث بإجابتك مباشرة للأسئلة المقالية. "
        "قل التالي أو السابق للتنقل. "
        "قل سلم لتسليم الامتحان. "
        "قل أين أنا لمعرفة رقم السؤال الحالي. "
        "قل كم الوقت المتبقي لمعرفة الوقت."
    ),
    'results_list': (
        "أنت في صفحة النتائج. "
        "قل افتح النتيجة الأولى أو الثانية أو قل اسم الامتحان لفتح مراجعته. "
        "قل الامتحانات للذهاب إلى الامتحانات."
    ),
    'result_detail': (
        "أنت في صفحة مراجعة الامتحان. "
        "قل اقرأ لسماع نتيجتك والأسئلة الخاطئة. "
        "قل النتائج للعودة إلى قائمة النتائج."
    ),
}

NAV_WORDS = [
    'اذهب', 'اذهب إلى', 'اذهب الى',
    'افتح', 'افتح صفحه', 'افتح قسم',
    'انتقل', 'انتقل إلى', 'انتقل الى',
    'روح', 'روح إلى', 'روح الى',
    'عرض', 'اعرض', 'اظهر',
    'ابدا', 'إلى', 'الى',
    'صفحه', 'قسم', 'اريد', 'ارني',
    'قائمه', 'قائمة',
]

ARABIC_VOICE_ID = None


def _init_arabic_voice():
    global ARABIC_VOICE_ID
    try:
        engine = pyttsx3.init("sapi5")
        voices = engine.getProperty("voices")
        for v in voices:
            if any(x in v.name for x in ['Naayf', 'Hoda', 'Arabic']):
                ARABIC_VOICE_ID = v.id
                print(f"✅ Arabic voice: {v.name}")
                return
        if voices:
            ARABIC_VOICE_ID = voices[0].id
            print(f"⚠️ No Arabic voice — using: {voices[0].name}")
    except Exception as e:
        print(f"Voice init error: {e}")


_init_arabic_voice()


def _normalize_arabic_for_tts(text):
    replacements = {'MCQ': 'اختيار من متعدد'}
    for old, new in replacements.items():
        text = text.replace(old, new)
    return text


def speak_arabic(text):
    global is_speaking
    text = _normalize_arabic_for_tts(text)
    messages.append({'type': 'assistant', 'text': text})
    while is_speaking:
        time.sleep(0.05)
    is_speaking = True
    try:
        engine = pyttsx3.init("sapi5")
        if ARABIC_VOICE_ID:
            engine.setProperty("voice", ARABIC_VOICE_ID)
        engine.setProperty("rate", 130)
        engine.say(text)
        engine.runAndWait()
    except Exception as e:
        print(f"Arabic TTS error: {e}")
    finally:
        is_speaking = False


def speak(text):
    global is_speaking
    messages.append({'type': 'assistant', 'text': text})
    while is_speaking:
        time.sleep(0.05)
    is_speaking = True
    try:
        engine = pyttsx3.init("sapi5")
        if ARABIC_VOICE_ID:
            engine.setProperty("voice", ARABIC_VOICE_ID)
        engine.setProperty("rate", 150)
        engine.say(text)
        engine.runAndWait()
    except Exception as e:
        print(f"TTS error: {e}")
    finally:
        is_speaking = False


def speak_ready():
    global is_speaking
    while is_speaking:
        time.sleep(0.05)
    is_speaking = True
    try:
        engine = pyttsx3.init("sapi5")
        if ARABIC_VOICE_ID:
            engine.setProperty("voice", ARABIC_VOICE_ID)
        engine.setProperty("rate", 160)
        engine.say("نعم")
        engine.runAndWait()
    except Exception as e:
        print(f"Ready speech error: {e}")
    finally:
        is_speaking = False


def _read_question_text(q, number):
    text = f"السؤال {number}: {q['text']}"
    if q['type'] == 'mcq' and q.get('options'):
        opts = q['options']
        labels = ['أ', 'ب', 'ج', 'د', 'هـ']
        if isinstance(opts, list):
            for i, val in enumerate(opts):
                label = labels[i] if i < len(labels) else str(i + 1)
                text += f"، {label}: {val}"
        elif isinstance(opts, dict):
            arabic_labels = {'A': 'أ', 'B': 'ب', 'C': 'ج', 'D': 'د', 'E': 'هـ'}
            for key, val in opts.items():
                label = arabic_labels.get(key.upper(), key)
                text += f"، {label}: {val}"
    elif q['type'] == 'true_false':
        text += "، الخيارات: صح أو خطأ"
    elif q['type'] in ('essay', 'open'):
        text += "، هذا سؤال مقالي، تحدث بإجابتك"
    return text


def clean_query(query):
    cleaned = query.strip()
    for word in NAV_WORDS:
        cleaned = cleaned.replace(word, '').strip()
    return cleaned.strip()


def get_routes():
    if current_role == 'student':
        return STUDENT_ROUTES
    return ADMIN_ROUTES


def match_arabic_route(query):
    query = query.strip()
    print(f"Original query: {query} | Role: {current_role}")
    routes = get_routes()

    if query in routes:
        return routes[query]
    for phrase, route in routes.items():
        if phrase in query:
            return route

    cleaned = clean_query(query)
    print(f"Cleaned query: {cleaned}")

    if cleaned in routes:
        return routes[cleaned]
    for phrase, route in routes.items():
        if phrase in cleaned or cleaned in phrase:
            return route

    return None


def takecommand():
    r = sr.Recognizer()
    r.energy_threshold = 600
    r.dynamic_energy_threshold = False
    r.pause_threshold = 0.6

    try:
        with sr.Microphone() as source:
            print("Listening for command...")
            messages.append({'type': 'status', 'text': '🎙️ Listening...'})
            r.adjust_for_ambient_noise(source, duration=0.3)
            audio = r.listen(source, timeout=5, phrase_time_limit=5)

        print("Recognizing...")
        query = r.recognize_google(audio, language="ar-SA")
        print(f"User said: {query}")
        messages.append({'type': 'user', 'text': query})
        return query

    except sr.WaitTimeoutError:
        speak_arabic("لم اسمع شيئاً")
        return ""
    except sr.UnknownValueError:
        speak_arabic("لم افهم، حاول مره اخرى")
        return ""
    except sr.RequestError:
        speak_arabic("خطا في الاتصال بالإنترنت")
        return ""
    except Exception as e:
        print(f"Error in takecommand: {e}")
        return ""


def _select_answer(current_q, letter, idx, questions, query):
    exam_state['pending_submit_confirm'] = False
    qid = current_q['id']

    # Radio values are the option keys (A/B/C/D) which match correct_answer in DB
    actual_answer = letter
    exam_state['answers'][qid] = actual_answer
    speak_arabic(f"تم اختيار {letter}")

    if idx + 1 < len(questions):
        exam_state['current_index'] += 1
        new_idx = exam_state['current_index']
        speak_arabic(_read_question_text(questions[new_idx], new_idx + 1))
        return {
            'query': query, 'route': None,
            'action': 'next_question',
            'question_id': qid, 'answer': actual_answer,
            'question_index': new_idx
        }
    else:
        speak_arabic("أجبت على آخر سؤال. قل سلم لتسليم الامتحان")
        return {
            'query': query, 'route': None,
            'action': 'select_answer',
            'question_id': qid, 'answer': actual_answer,
            'question_index': idx
        }


def handle_exam_list_command(query, available_exams):
    q = query.strip()

    if not available_exams:
        speak_arabic("لا توجد امتحانات متاحه")
        return {'query': query, 'route': None, 'action': None}

    # ── Ordinal number matching — runs FIRST ────────────────────────────
    number_map = {
        'الاول': 0, 'الاولى': 0, 'اول': 0, 'الأول': 0,
        'الثاني': 1, 'الثانيه': 1, 'ثاني': 1, 'الثانية': 1,
        'الثالث': 2, 'الثالثه': 2, 'ثالث': 2, 'الثالثة': 2,
        'الرابع': 3, 'الرابعه': 3, 'رابع': 3, 'الرابعة': 3,
        'الخامس': 4, 'الخامسه': 4, 'خامس': 4, 'الخامسة': 4,
        'السادس': 5, 'سادس': 5,
        'السابع': 6, 'سابع': 6,
    }
    for word, idx in number_map.items():
        if word in q and idx < len(available_exams):
            exam = available_exams[idx]
            speak_arabic(f"جاري فتح امتحان {exam['title']}")
            return {'query': query, 'route': f"/student/exams/{exam['id']}", 'action': 'open_exam'}

    # ── Title match ─────────────────────────────────────────────────────
    for exam in available_exams:
        title_words = [w for w in exam['title'].split() if len(w) > 2]
        if exam['title'].lower() in q or any(word in q for word in title_words):
            speak_arabic(f"جاري فتح امتحان {exam['title']}")
            return {'query': query, 'route': f"/student/exams/{exam['id']}", 'action': 'open_exam'}

    # ── Generic open/start with no ordinal → open first ─────────────────
    # Only reaches here if no number and no title matched
    generic_open = ['افتح', 'ابدا', 'ابدأ', 'الامتحان الاول', 'اول امتحان']
    if any(k in q for k in generic_open):
        exam = available_exams[0]
        speak_arabic(f"جاري فتح امتحان {exam['title']}")
        return {'query': query, 'route': f"/student/exams/{exam['id']}", 'action': 'open_exam'}

    # ── List available exams ─────────────────────────────────────────────
    list_keywords = ['ماذا', 'ما هي', 'اعرض', 'كم', 'الامتحانات المتاحه', 'الامتحانات']
    if any(k in q for k in list_keywords):
        titles = "، ".join([e['title'] for e in available_exams])
        speak_arabic(f"الامتحانات المتاحه: {titles}")
        return {'query': query, 'route': None, 'action': None}

    return None


def handle_results_list_command(query, available_results):
    q = query.strip()

    if not available_results:
        speak_arabic("لا توجد نتائج متاحة")
        return {'query': query, 'route': None, 'action': None}

    # ── Ordinal number matching — runs FIRST ────────────────────────────
    number_map = {
        'الاول': 0, 'الاولى': 0, 'اول': 0, 'الأول': 0,
        'الثاني': 1, 'الثانيه': 1, 'ثاني': 1, 'الثانية': 1,
        'الثالث': 2, 'الثالثه': 2, 'ثالث': 2, 'الثالثة': 2,
        'الرابع': 3, 'الرابعه': 3, 'رابع': 3, 'الرابعة': 3,
        'الخامس': 4, 'الخامسه': 4, 'خامس': 4, 'الخامسة': 4,
        'السادس': 5, 'سادس': 5,
        'السابع': 6, 'سابع': 6,
    }
    for word, idx in number_map.items():
        if word in q and idx < len(available_results):
            r = available_results[idx]
            speak_arabic(f"جاري فتح نتيجة {r['title']}")
            return {'query': query, 'route': f"/student/exams/{r['id']}/review", 'action': 'open_result'}

    # ── Title match ─────────────────────────────────────────────────────
    for r in available_results:
        title_words = [w for w in r['title'].split() if len(w) > 2]
        if r['title'].lower() in q or any(word in q for word in title_words):
            speak_arabic(f"جاري فتح نتيجة {r['title']}")
            return {'query': query, 'route': f"/student/exams/{r['id']}/review", 'action': 'open_result'}

    # ── Generic open with no ordinal → open first ────────────────────────
    generic_open = ['افتح', 'ابدا', 'ابدأ', 'اول نتيجة', 'النتيجة الاولى']
    if any(k in q for k in generic_open):
        r = available_results[0]
        speak_arabic(f"جاري فتح نتيجة {r['title']}")
        return {'query': query, 'route': f"/student/exams/{r['id']}/review", 'action': 'open_result'}

    # ── List available results ───────────────────────────────────────────
    list_keywords = ['ماذا', 'ما هي', 'اعرض', 'كم', 'النتائج المتاحه', 'كل النتائج']
    if any(k in q for k in list_keywords):
        titles = "، ".join([r['title'] for r in available_results])
        speak_arabic(f"نتائجك: {titles}")
        return {'query': query, 'route': None, 'action': None}

    return None

def handle_exam_command(query):
    q = query.strip()
    print(f"🎯 Exam command: '{q}'")
    questions = exam_state['questions']
    idx = exam_state['current_index']

    if not questions:
        speak_arabic("لا يوجد امتحان نشط")
        return {'query': query, 'route': None, 'action': None}

    current_q = questions[idx] if idx < len(questions) else None

    help_keywords = ['مساعده', 'ماذا اقول', 'كيف', 'الاوامر']
    if any(k in q for k in help_keywords):
        speak_arabic(
            "الاوامر المتاحه: قل اقرا السؤال لسماع السؤال. "
            "قل اختر الف او باء او جيم او دال للإجابه. "
            "قل التالي للسؤال التالي. "
            "قل السابق للسؤال السابق. "
            "قل اين انا لمعرفه رقم السؤال. "
            "قل سلم لتسليم الامتحان."
        )
        return {'query': query, 'route': None, 'action': None}

    timer_keywords = ['الوقت', 'كم الوقت', 'كم وقت', 'الوقت المتبقي', 'كم باقي',
                      'كم دقيقه', 'كم دقيقة', 'باقي كم', 'متى ينتهي', 'الوقت المتبقي']
    if any(k in q for k in timer_keywords):
        return {'query': query, 'route': None, 'action': 'read_timer'}

    where_keywords = ['رقم السؤال', 'كم سؤال', 'اين انا', 'السؤال الحالي', 'وين انا']
    if any(k in q for k in where_keywords):
        total = len(questions)
        answered = len(exam_state['answers'])
        speak_arabic(f"انت في السؤال {idx + 1} من {total}. اجبت على {answered} سؤال حتى الآن.")
        return {'query': query, 'route': None, 'action': None}

    read_keywords = ['اقرا', 'اعد', 'كرر', 'السؤال', 'ماذا', 'اسمع']
    if any(k in q for k in read_keywords):
        if current_q:
            speak_arabic(_read_question_text(current_q, idx + 1))
            return {'query': query, 'route': None, 'action': 'read_question', 'question_index': idx}

    next_keywords = ['التالي', 'السؤال التالي', 'انتقل للتالي', 'التاليه', 'بعده']
    if any(k in q for k in next_keywords):
        exam_state['pending_submit_confirm'] = False
        if idx + 1 < len(questions):
            exam_state['current_index'] += 1
            new_idx = exam_state['current_index']
            speak_arabic(_read_question_text(questions[new_idx], new_idx + 1))
            return {'query': query, 'route': None, 'action': 'next_question', 'question_index': new_idx}
        else:
            speak_arabic(f"هذا هو آخر سؤال. اجبت على {len(exam_state['answers'])} من {len(questions)} اسئله. قل سلم لتسليم الامتحان.")
            return {'query': query, 'route': None, 'action': None}

    prev_keywords = ['السابق', 'السؤال السابق', 'السابقه', 'قبله', 'الي قبله']
    if any(k in q for k in prev_keywords):
        exam_state['pending_submit_confirm'] = False
        if idx - 1 >= 0:
            exam_state['current_index'] -= 1
            new_idx = exam_state['current_index']
            speak_arabic(_read_question_text(questions[new_idx], new_idx + 1))
            return {'query': query, 'route': None, 'action': 'prev_question', 'question_index': new_idx}
        else:
            speak_arabic("هذا هو اول سؤال، لا يوجد سؤال قبله")
            return {'query': query, 'route': None, 'action': None}

    submit_keywords = ['سلم', 'تسليم', 'انهاء', 'انهيت', 'خلصت', 'ارسل']
    if any(k in q for k in submit_keywords):
        answered = len(exam_state['answers'])
        total = len(questions)
        if exam_state['pending_submit_confirm']:
            exam_state['pending_submit_confirm'] = False
            speak_arabic("سيتم تسليم الامتحان الآن. شكراً")
            return {'query': query, 'route': None, 'action': 'submit_exam', 'answers': exam_state['answers']}
        if answered < total:
            exam_state['pending_submit_confirm'] = True
            speak_arabic(f"اجبت على {answered} من {total} اسئله فقط. قل سلم مره اخرى للتاكيد، او قل التالي لمتابعه الإجابه")
            return {'query': query, 'route': None, 'action': 'submit_confirm', 'answered': answered, 'total': total}
        exam_state['pending_submit_confirm'] = False
        speak_arabic("سيتم تسليم الامتحان الآن. شكراً")
        return {'query': query, 'route': None, 'action': 'submit_exam', 'answers': exam_state['answers']}

    if current_q and current_q['type'] == 'mcq':
        answer_map = {
            'الف': 'A', 'ألف': 'A', 'الاولى': 'A', 'اولى': 'A',
            'خيار الف': 'A', 'خيار ا': 'A', 'الاول': 'A',
            'باء': 'B', 'با': 'B', 'الثانيه': 'B', 'ثانيه': 'B', 'الثاني': 'B',
            'خيار باء': 'B', 'خيار ب': 'B',
            'جيم': 'C', 'الثالثه': 'C', 'ثالثه': 'C', 'الثالث': 'C',
            'خيار جيم': 'C', 'خيار ج': 'C',
            'دال': 'D', 'الرابعه': 'D', 'رابعه': 'D', 'الرابع': 'D',
            'خيار دال': 'D', 'خيار د': 'D',
        }
        select_keywords = ['اختر', 'اختار', 'حدد', 'اجابتي', 'اجابه']
        has_select = any(k in q for k in select_keywords)
        if has_select:
            letter = None
            if 'الف' in q or 'ألف' in q or q.endswith(' ا') or q.endswith(' أ'):
                letter = 'A'
            elif 'باء' in q or 'با' in q or q.endswith(' ب'):
                letter = 'B'
            elif 'جيم' in q or q.endswith(' ج'):
                letter = 'C'
            elif 'دال' in q or q.endswith(' د'):
                letter = 'D'
            if letter:
                return _select_answer(current_q, letter, idx, questions, query)
        for arabic, letter in answer_map.items():
            if arabic in q:
                return _select_answer(current_q, letter, idx, questions, query)

    if current_q and current_q['type'] == 'true_false':
        answer = None
        if 'صح' in q or 'صحيح' in q or 'صواب' in q:
            answer = 'true'
        elif 'خطا' in q or 'غلط' in q:
            answer = 'false'
        if answer:
            return _select_answer(current_q, answer, idx, questions, query)

    if current_q and current_q['type'] == 'essay':
        non_command_keywords = (
            read_keywords + next_keywords + prev_keywords +
            submit_keywords + help_keywords + where_keywords
        )
        is_command = any(k in q for k in non_command_keywords)
        if not is_command and len(q) > 3:
            qid = current_q['id']
            exam_state['answers'][qid] = q
            speak_arabic(f"تم تسجيل إجابتك: {q}")
            if idx + 1 < len(questions):
                exam_state['current_index'] += 1
                new_idx = exam_state['current_index']
                speak_arabic(_read_question_text(questions[new_idx], new_idx + 1))
                return {
                    'query': query, 'route': None,
                    'action': 'essay_answer',
                    'question_id': qid, 'answer': q,
                    'question_index': new_idx
                }
            else:
                speak_arabic("احسنت، اجبت على جميع الاسئله. قل سلم لتسليم الامتحان")
                return {
                    'query': query, 'route': None,
                    'action': 'essay_answer',
                    'question_id': qid, 'answer': q,
                    'question_index': idx
                }

    return None


def handle_result_detail_command(query):
    q = query.strip()
    read_keywords = ['اقرا', 'اعد', 'كرر', 'اسمع', 'اقرأ', 'المراجعة', 'النتيجة', 'اعد القراءة', 'اشرح']
    if any(k in q for k in read_keywords):
        speak_arabic("جاري قراءة المراجعة")
        return {'query': query, 'route': None, 'action': 'read_review'}
    return None


def allCommands(message=None):
    if message is None:
        query = takecommand()
    else:
        query = message
        messages.append({'type': 'user', 'text': query})

    if not query:
        return {'query': '', 'route': None}

    try:
        q = query.strip()
        print(
            f"allCommands | role={current_role} | "
            f"on_exam_list={exam_state['on_exam_list']} | "
            f"active={exam_state['active']} | "
            f"on_results_list={results_state['on_results_list']} | "
            f"query='{q}'"
        )

        # ── 0. Global help — works everywhere ───────────────────────────
        help_keywords = ['مساعدة', 'مساعده', 'ماذا تعرف', 'الاوامر', 'الأوامر', 'ماذا اقول', 'كيف']
        if any(k in q for k in help_keywords):
            if exam_state['active']:
                speak_arabic(PAGE_HELP['exam'])
            elif exam_state['on_exam_list']:
                speak_arabic(PAGE_HELP['exam_list'])
            elif results_state['on_results_list']:
                speak_arabic(PAGE_HELP['results_list'])
            elif results_detail_state['active']:
                speak_arabic(PAGE_HELP['result_detail'])
            else:
                speak_arabic(PAGE_HELP['dashboard'])
            return {'query': query, 'route': None, 'action': 'help'}

        # ── 1. Context-aware back navigation (highest priority) ─────────
        back_keywords = ['ارجع', 'رجوع', 'عود', 'الرجوع']
        if any(k in q for k in back_keywords) and current_role == 'student':
            if results_state['on_results_list']:
                speak_arabic("جاري الرجوع إلى الامتحانات")
                return {'query': query, 'route': BACK_FROM_RESULTS_LIST}
            elif not exam_state['on_exam_list'] and not exam_state['active']:
                # On result detail page
                speak_arabic("جاري الرجوع إلى النتائج")
                return {'query': query, 'route': BACK_FROM_RESULT_DETAIL}
            else:
                # On exam list or inside exam — go to exams page
                speak_arabic("جاري الرجوع")
                return {'query': query, 'route': BACK_FROM_EXAM_LIST}

        # ── 2. General navigation commands — handle FIRST for students ──
        if current_role == 'student' and not exam_state['active']:
            route = match_arabic_route(q)
            if route:
                if route == '/student/results':
                    results_state['on_results_list'] = False
                    results_state['available_results'] = []
                if route == '/student/exams':
                    exam_state['on_exam_list'] = False
                dest_name = ROUTE_NAMES.get(route, 'الصفحة المطلوبة')
                speak_arabic(f"جاري الانتقال إلى {dest_name}")
                return {'query': query, 'route': route}

        # ── 3. Exam list page sub-navigation ────────────────────────────
        if current_role == 'student' and exam_state['on_exam_list']:
            result = handle_exam_list_command(query, exam_state['available_exams'])
            if result:
                return result
            speak_arabic("لم أفهم. قل افتح الامتحان الأول، أو قل اسم الامتحان، أو قل مساعدة لسماع الأوامر")
            return {'query': query, 'route': None, 'action': None}

        # ── 3.5. Result detail page (review) ────────────────────────────
        if current_role == 'student' and results_detail_state['active']:
            result = handle_result_detail_command(query)
            if result:
                return result

        # ── 4. Results list page sub-navigation ─────────────────────────
        if current_role == 'student' and results_state['on_results_list']:
            result_read_keywords = ['النتائج', 'نتائجي', 'اعرض النتائج']
            if any(k in q for k in result_read_keywords) and not any(
                k in q for k in ['افتح', 'اول', 'ثاني', 'ثالث', 'رابع', 'خامس']
            ):
                if results_state['available_results']:
                    titles = "، ".join([r['title'] for r in results_state['available_results']])
                    speak_arabic(f"نتائجك: {titles}. قل اسم الامتحان أو رقمه للفتح")
                else:
                    speak_arabic("لا توجد نتائج متاحة")
                return {'query': query, 'route': None, 'action': None}

            result = handle_results_list_command(query, results_state['available_results'])
            if result:
                return result
            speak_arabic("لم أفهم. قل افتح النتيجة الأولى، أو قل اسم الامتحان، أو قل مساعدة لسماع الأوامر")
            return {'query': query, 'route': None, 'action': None}

        # ── 5. Active exam commands ──────────────────────────────────────
        if current_role == 'student' and exam_state['active']:
            result = handle_exam_command(query)
            if result:
                return result
            speak_arabic("لم أفهم. قل اقرأ السؤال، أو أ ب ج د للإجابة، أو التالي، أو السابق، أو سلم، أو مساعدة")
            return {'query': query, 'route': None, 'action': None}

        # ── 6. Admin / fallback navigation ───────────────────────────────
        route = match_arabic_route(q)
        if route:
            dest_name = ROUTE_NAMES.get(route, 'الصفحة المطلوبة')
            speak_arabic(f"جاري الانتقال إلى {dest_name}")
            return {'query': query, 'route': route}

        speak_arabic("لم أفهم الأمر. قل مساعدة لسماع الأوامر المتاحة")

    except Exception as e:
        print(f"Error in allCommands: {e}")
        speak_arabic("حدث خطا، حاول مره اخرى")

    return {'query': query, 'route': None}
