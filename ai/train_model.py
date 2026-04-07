import pandas as pd
from sklearn.tree import DecisionTreeClassifier
import pickle

data = {
    "response_time": [1.0, 2.5, 0.8, 3.2, 1.5, 2.8, 0.7, 3.5],
    "accuracy": [90, 60, 95, 50, 80, 55, 92, 45],
    "error_rate": [10, 40, 5, 50, 20, 45, 8, 55],
    "learning_level": ["easy", "hard", "easy", "hard", "medium", "hard", "easy", "hard"],
    "disability_type": ["visual", "learning", "visual", "learning", "visual", "learning", "visual", "learning"]
}

df = pd.DataFrame(data)

X = df[["response_time", "accuracy", "error_rate"]]

y_level = df["learning_level"]
y_disability = df["disability_type"]

model_level = DecisionTreeClassifier()
model_disability = DecisionTreeClassifier()

model_level.fit(X, y_level)
model_disability.fit(X, y_disability)

with open("model_level.pkl", "wb") as f:
    pickle.dump(model_level, f)

with open("model_disability.pkl", "wb") as f:
    pickle.dump(model_disability, f)

print("✅ تم تدريب النموذج")