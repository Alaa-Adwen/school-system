import threading
from main import start
from engine.feature import hotword

def startJarvis():
    print("Starting Flask...")
    start()

def listenHotword():
    print("Starting Hotword...")
    hotword()

if __name__ == '__main__':
    t = threading.Thread(target=listenHotword, daemon=True)
    t.start()
    startJarvis()
