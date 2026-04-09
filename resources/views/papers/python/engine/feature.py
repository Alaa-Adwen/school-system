# engine/feature.py
import webbrowser
import sqlite3
import pygame
import os
import threading
import time

from engine.config import ASSISTANT_NAME
from engine.command import speak

conn = sqlite3.connect('ai.db')
cursor = conn.cursor()
pygame.mixer.init()

# ✅ Shared flag — pause hotword when command is being listened
hotword_paused = False

def playAssistantSound():
    base_dir = os.path.dirname(os.path.abspath(__file__))
    music_dir = os.path.join(base_dir, "..", "www", "assets", "audio", "start_sound.mp3")
    music_dir = os.path.abspath(music_dir)
    try:
        pygame.mixer.music.load(music_dir)
        pygame.mixer.music.play()
        while pygame.mixer.music.get_busy():
            pygame.time.Clock().tick(10)
    except Exception as e:
        print(f"Error playing sound: {e}")

def openCommand(query):
    query = query.replace(ASSISTANT_NAME, "")
    query = query.replace("open", "")
    app_name = query.strip().lower()
    if app_name != "":
        try:
            cursor.execute("SELECT path FROM sys_command WHERE name IN (?)", (app_name,))
            results = cursor.fetchall()
            if results:
                speak("opening " + app_name)
                os.startfile(results[0][0])
            else:
                cursor.execute("SELECT url FROM web_command WHERE name IN (?)", (app_name,))
                results = cursor.fetchall()
                if results:
                    speak("opening " + app_name)
                    webbrowser.open(results[0][0])
                else:
                    speak("opening " + app_name)
                    try:
                        os.system('start ' + app_name)
                    except:
                        speak("Application not found.")
        except Exception as e:
            print(f"Error in openCommand: {e}")

def hotword():
    import speech_recognition as sr
    import requests
    global hotword_paused

    r = sr.Recognizer()
    r.pause_threshold = 0.8
    r.dynamic_energy_threshold = False

    print("Hotword detection active — say 'Blueberry'")

    with sr.Microphone() as source:
        print("Calibrating microphone...")
        r.adjust_for_ambient_noise(source, duration=1)

        if r.energy_threshold > 1200:
            r.energy_threshold = 1200
        if r.energy_threshold < 200:
            r.energy_threshold = 200

        print(f"Ready — threshold: {r.energy_threshold}")

        while True:
            try:
                # ✅ Pause hotword mic when command is being listened
                if hotword_paused:
                    time.sleep(0.2)
                    continue

                audio = r.listen(source, timeout=3, phrase_time_limit=2)

                def recognize_and_check(audio_data):
                    if hotword_paused:
                        return
                    try:
                        text = r.recognize_google(audio_data, language="en-US").lower()
                        print(f"Heard: {text}")
                        if "blueberry" in text or "jarvis" in text:
                            print("✅ Hotword detected!")
                            try:
                                requests.post(
                                    "http://127.0.0.1:5000/hotword-detected",
                                    timeout=1
                                )
                            except Exception as e:
                                print(f"Failed: {e}")
                    except sr.UnknownValueError:
                        pass
                    except sr.RequestError as e:
                        print(f"Google API error: {e}")

                threading.Thread(
                    target=recognize_and_check,
                    args=(audio,),
                    daemon=True
                ).start()

            except sr.WaitTimeoutError:
                pass
            except Exception as e:
                print(f"Hotword error: {e}")
