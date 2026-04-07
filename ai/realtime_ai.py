import sys

# قراءة القيم
time = float(sys.argv[1])
answers = int(sys.argv[2])

# 🧠 تحليل ذكي
if time > 30:
    print("hint,💡 أنت بطيء قليلاً، حاول التركيز")
elif answers > 5:
    print("harder,🔥 ممتاز! لنرفع مستوى التحدي")
else:
    print("none,")