import pickle
import sys
import os
import warnings

# 🔥 إخفاء التحذيرات
warnings.filterwarnings("ignore")

base_dir = os.path.dirname(__file__)

model_level = pickle.load(open(os.path.join(base_dir, "model_level.pkl"), "rb"))
model_disability = pickle.load(open(os.path.join(base_dir, "model_disability.pkl"), "rb"))

response_time = float(sys.argv[1])
accuracy = float(sys.argv[2])
error_rate = float(sys.argv[3])

data = [[response_time, accuracy, error_rate]]

level = model_level.predict(data)[0]
disability = model_disability.predict(data)[0]

print(level + "," + disability)