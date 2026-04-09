import pyttsx3

engine = pyttsx3.init("sapi5")
voices = engine.getProperty("voices")

print("All voices:")
for v in voices:
    print(f"  {v.name} — {v.id}")

print("\nTesting Arabic voice...")
for v in voices:
    if 'Naayf' in v.name or 'Hoda' in v.name:
        engine.setProperty("voice", v.id)
        engine.setProperty("rate", 140)
        engine.say("مرحبا، أنا بلوبيري، كيف أستطيع مساعدتك؟")
        engine.runAndWait()
        print(f"✅ Used voice: {v.name}")
        break
