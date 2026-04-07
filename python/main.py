from flask import Flask, jsonify, request
from flask_cors import CORS
from engine.feature import playAssistantSound, openCommand, openYoutube
from engine.command import speak, allCommands, messages
import engine.command as cmd
import threading
import time

app = Flask(__name__)
CORS(app)

# Shared state
state = {
    'listening': False,
    'processing': False,
    'last_query': '',
    'last_route': None,
    'hotword_detected': False,
}

@app.route('/ping', methods=['GET'])
def ping():
    return jsonify({'status': 'ok'})

@app.route('/listen', methods=['GET'])
def listen():
    if state['listening'] or state['processing']:
        return jsonify({'status': 'already_listening'})

    # ✅ Get role from query param — default to admin
    role = request.args.get('role', 'admin')
    cmd.current_role = role
    print(f"Listening as role: {role}")

    def run_listen():
        state['hotword_detected'] = True
        state['listening'] = True
        state['processing'] = True
        state['last_route'] = None
        state['last_query'] = ''

        speak("Hi, I am Blueberry. How can I help you?")
        time.sleep(0.5)

        result = allCommands(None)
        state['last_query'] = result.get('query', '')
        state['last_route'] = result.get('route', None)

        state['listening'] = False
        state['hotword_detected'] = False
        time.sleep(2)
        state['processing'] = False

    threading.Thread(target=run_listen, daemon=True).start()
    return jsonify({'status': 'listening_started'})

@app.route('/result', methods=['GET'])
def result():
    return jsonify({
        'listening': state['listening'],
        'processing': state['processing'],
        'query': state['last_query'],
        'route': state['last_route'],
        'hotword_detected': state['hotword_detected'],
    })

@app.route('/messages', methods=['GET'])
def get_messages():
    return jsonify({'messages': messages})

@app.route('/speak/<text>', methods=['GET'])
def speak_text(text):
    speak(text)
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

def start():
    playAssistantSound()
    app.run(port=5000, debug=False, use_reloader=False)

if __name__ == '__main__':
    start()
