from flask import Flask, jsonify, request
from flask_cors import CORS
from engine.feature import playAssistantSound, openCommand
from engine.command import speak, speak_arabic, speak_ready, allCommands, messages, exam_state, _read_question_text
import engine.command as cmd
import engine.feature as feature_module
import threading
import time

app = Flask(__name__)
CORS(app)

state = {
    'listening': False,
    'processing': False,
    'last_query': '',
    'last_route': None,
    'hotword_detected': False,
    'last_action': None,
    'last_action_data': None,
}

current_user_role = {'role': 'admin'}


@app.route('/hotword-detected', methods=['POST'])
def hotword_detected():
    if not state['listening']:
        state['hotword_detected'] = True
        print("✅ Hotword flag set")
    else:
        print("⚠️ Hotword ignored — currently listening for command")
    return jsonify({'status': 'ok'})


@app.route('/current-role', methods=['GET'])
def get_current_role():
    return jsonify({'role': current_user_role['role']})


@app.route('/set-role', methods=['POST'])
def set_role():
    data = request.get_json()
    current_user_role['role'] = data.get('role', 'admin')
    cmd.current_role = current_user_role['role']
    print(f"Role set to: {current_user_role['role']}")
    return jsonify({'status': 'ok', 'role': current_user_role['role']})


@app.route('/ping', methods=['GET'])
def ping():
    return jsonify({'status': 'ok'})


@app.route('/listen', methods=['GET'])
def listen():
    if state['listening'] or state['processing']:
        return jsonify({'status': 'already_listening'})

    role = request.args.get('role', 'admin')
    cmd.current_role = role
    print(f"Listening as role: {role}")

    def run_listen():
        feature_module.hotword_paused = True

        state['hotword_detected'] = False
        state['listening'] = True
        state['processing'] = True
        state['last_route'] = None
        state['last_query'] = ''
        state['last_action'] = None
        state['last_action_data'] = None

        speak_ready()
        time.sleep(0.8)

        result = allCommands(None)
        state['last_query'] = result.get('query', '')
        state['last_route'] = result.get('route', None)
        state['last_action'] = result.get('action', None)
        state['last_action_data'] = {
            k: v for k, v in result.items()
            if k not in ['query', 'route', 'action']
        }

        state['listening'] = False
        state['processing'] = False
        state['hotword_detected'] = False

        time.sleep(2.0)
        feature_module.hotword_paused = False

    threading.Thread(target=run_listen, daemon=True).start()
    return jsonify({'status': 'listening_started'})


@app.route('/result', methods=['GET'])
def get_result():
    return jsonify({
        'listening': state['listening'],
        'processing': state['processing'],
        'query': state['last_query'],
        'route': state['last_route'],
        'hotword_detected': state['hotword_detected'],
        'action': state['last_action'],
        'action_data': state['last_action_data'],
    })


@app.route('/messages', methods=['GET'])
def get_messages():
    return jsonify({'messages': messages})


@app.route('/speak/<text>', methods=['GET'])
def speak_text(text):
    speak(text)
    return jsonify({'status': 'speaking', 'text': text})


@app.route('/speak-arabic', methods=['POST'])
def speak_arabic_route():
    data = request.get_json()
    text = data.get('text', '')
    threading.Thread(target=speak_arabic, args=(text,), daemon=True).start()
    return jsonify({'status': 'speaking', 'text': text})


@app.route('/command', methods=['POST'])
def command():
    data = request.get_json()
    text = data.get('text', None)
    role = data.get('role', 'admin')
    cmd.current_role = role
    result = allCommands(text)
    return jsonify({
        'status': 'ok',
        'query': result.get('query', ''),
        'route': result.get('route', None)
    })


@app.route('/exam/start', methods=['POST'])
def exam_start():
    data = request.get_json()
    was_already_active = exam_state['active']
    exam_state['active'] = True
    exam_state['questions'] = data.get('questions', [])
    exam_state['current_index'] = 0
    exam_state['answers'] = {}
    print(f"Exam started with {len(exam_state['questions'])} questions")

    if not was_already_active:
        def announce_and_read():
            questions = exam_state['questions']
            count = len(questions)
            speak_arabic(
                f"تم تفعيل وضع الامتحان. يوجد {count} سؤال. "
                f"سأقرأ السؤال الأول الآن."
            )
            if questions:
                speak_arabic(_read_question_text(questions[0], 1))
                speak_arabic("قل بلوبيري واختر أ أو ب أو ج أو د للإجابة")

        threading.Thread(target=announce_and_read, daemon=True).start()

    return jsonify({'status': 'exam_started'})


@app.route('/exam/stop', methods=['POST'])
def exam_stop():
    exam_state['active'] = False
    exam_state['questions'] = []
    exam_state['answers'] = {}
    return jsonify({'status': 'exam_stopped'})


@app.route('/exam/answers', methods=['GET'])
def exam_answers():
    return jsonify({'answers': exam_state['answers']})


@app.route('/exam/list', methods=['POST'])
def exam_list():
    data = request.get_json()
    exams = data.get('exams', [])
    was_already_on_list = exam_state['on_exam_list']
    exam_state['on_exam_list'] = True
    exam_state['active'] = False
    exam_state['available_exams'] = exams
    print(f"✅ Exam list — {len(exams)} exams | was_on_list: {was_already_on_list}")

    if not was_already_on_list:
        def announce():
            if exams:
                titles = "، ".join([e['title'] for e in exams])
                speak_arabic(
                    f"أنت في صفحة الامتحانات. "
                    f"يوجد {len(exams)} امتحان: {titles}. "
                    f"قل بلوبيري وافتح الامتحان الأول للبدء"
                )
            else:
                speak_arabic("أنت في صفحة الامتحانات. لا توجد امتحانات متاحة حالياً")
        threading.Thread(target=announce, daemon=True).start()

    return jsonify({'status': 'exam_list_registered'})


@app.route('/exam/list/stop', methods=['POST'])
def exam_list_stop():
    exam_state['on_exam_list'] = False
    exam_state['available_exams'] = []
    return jsonify({'status': 'ok'})

@app.route('/results/list', methods=['POST'])
def results_list():
    from engine.command import results_state
    data = request.get_json()
    results = data.get('results', [])
    was_already = results_state['on_results_list']
    results_state['on_results_list'] = True
    results_state['available_results'] = results
    print(f"✅ Results list — {len(results)} results")

    if not was_already:
        def announce():
            if results:
                titles = "، ".join([r['title'] for r in results])
                speak_arabic(
                    f"أنت في صفحة النتائج. "
                    f"يوجد {len(results)} نتيجة: {titles}. "
                    f"قل بلوبيري وافتح النتيجة الأولى أو قل اسم الامتحان"
                )
            else:
                speak_arabic("أنت في صفحة النتائج. لا توجد نتائج حتى الآن")
        threading.Thread(target=announce, daemon=True).start()

    return jsonify({'status': 'results_list_registered'})


@app.route('/results/list/stop', methods=['POST'])
def results_list_stop():
    from engine.command import results_state
    results_state['on_results_list'] = False
    results_state['available_results'] = []
    return jsonify({'status': 'ok'})


def start():
    playAssistantSound()
    app.run(port=5000, debug=False, use_reloader=False)


if __name__ == '__main__':
    start()
