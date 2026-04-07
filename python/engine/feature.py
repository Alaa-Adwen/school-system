import webbrowser
import sqlite3
import pygame
import os

from engine.config import ASSISTANT_NAME
from engine.command import speak
import pywhatkit as kit
from engine.helper import extract_yt_term

conn = sqlite3.connect('ai.db')
cursor = conn.cursor()

pygame.mixer.init()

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
                        speak("Application not found on your system.")
        except Exception as e:
            speak("An error occurred while trying to open the application.")
            print(f"Error in openCommand: {e}")

def openYoutube(query):
    search_term = extract_yt_term(query)
    speak(f"Opening YouTube and searching for {search_term}")
    kit.playonyt(search_term)

def hotword():
    import speech_recognition as sr
    r = sr.Recognizer()

    print("Hotword detection active — say 'Blueberry' or 'Jarvis'")

    while True:
        try:
            with sr.Microphone() as source:
                r.adjust_for_ambient_noise(source, duration=0.5)
                audio = r.listen(source, timeout=5, phrase_time_limit=3)

            try:
                text = r.recognize_google(audio, language="en-US").lower()
                print(f"Heard: {text}")

                if "blueberry" in text or "jarvis" in text:
                    print("Hotword detected — activating Jarvis")
                    import requests
                    try:
                        requests.get("http://127.0.0.1:5000/listen", timeout=2)
                        print("Listening started via Flask")
                    except Exception as e:
                        print(f"Failed to trigger listen: {e}")

            except sr.UnknownValueError:
                pass  # Nothing heard — keep listening
            except sr.RequestError as e:
                print(f"Google API error: {e}")

        except sr.WaitTimeoutError:
            pass  # Timeout — keep listening
        except Exception as e:
            print(f"Hotword error: {e}")
