import pandas as pd
from sklearn.tree import DecisionTreeClassifier
import joblib

# Load data
df = pd.read_csv('data_demand.csv')
X = df[['rasio_korban', 'skala_permintaan', 'kategori_encoded']]
y = df['urgensi']

# Inisialisasi dan Training
clf = DecisionTreeClassifier(max_depth=5)
clf.fit(X, y)

# Ekspor model
joblib.dump(clf, 'urgency_model.joblib')
print("Model berhasil disimpan sebagai urgency_model.joblib")