import os
import joblib
import pandas as pd
import mysql.connector
import matplotlib.pyplot as plt

from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.model_selection import train_test_split
from sklearn.tree import DecisionTreeClassifier, plot_tree

from sklearn.metrics import accuracy_score
from sklearn.metrics import precision_score
from sklearn.metrics import recall_score
from sklearn.metrics import f1_score
from sklearn.metrics import confusion_matrix
print("=" * 70)
print("TRAINING DECISION TREE")
print("=" * 70)

# =====================================================
# KONEKSI DATABASE
# =====================================================

db = mysql.connector.connect(
    host="localhost",
    user="root",
    password="",
    database="webtoon"
)

cursor = db.cursor()

print("[OK] Database terkoneksi")

# =====================================================
# AMBIL DATA STEMMING DAN LABEL
# =====================================================

cursor.execute("""
SELECT
    p.dataset_id,
    p.stemming,
    s.label
FROM preprocessing p
INNER JOIN sentimen s
ON p.dataset_id = s.dataset_id
ORDER BY p.dataset_id ASC
""")

rows = cursor.fetchall()

print("[OK] Jumlah Data :", len(rows))

# =====================================================
# MASUKKAN KE DATAFRAME
# =====================================================

data = pd.DataFrame(rows, columns=[
    "dataset_id",
    "stemming",
    "label"
])

# Mengubah list token menjadi string
data["stemming"] = data["stemming"].astype(str)

# =====================================================
# TF-IDF
# =====================================================

print("=" * 70)
print("MEMBENTUK TF-IDF")
print("=" * 70)

vectorizer = TfidfVectorizer()

X = vectorizer.fit_transform(data["stemming"])

y = data["label"]

print("\nJumlah tiap label")
print(y.value_counts())

print("\nLabel kosong :", y.isnull().sum())

print("[OK] Jumlah Fitur :", X.shape[1])

# =====================================================
# SPLIT DATA
# =====================================================

print("=" * 70)
print("MEMBAGI DATA TRAINING DAN TESTING")
print("=" * 70)

X_train, X_test, y_train, y_test = train_test_split(
    X,
    y,
    test_size=0.20,
    random_state=42,
    stratify=y
)

print("Training :", X_train.shape[0])
print("Testing  :", X_test.shape[0])

# =====================================================
# TRAINING DECISION TREE
# =====================================================

print("=" * 70)
print("MELATIH MODEL")
print("=" * 70)

model = DecisionTreeClassifier(
    criterion="gini",
    random_state=42,
    class_weight="balanced"
)

model.fit(X_train, y_train)

print("[OK] Training selesai")

# =====================================================
# SIMPAN GAMBAR DECISION TREE
# =====================================================

folder_gambar = os.path.join(
    os.path.dirname(__file__),
    "..",
    "gambar"
)

os.makedirs(folder_gambar, exist_ok=True)

plt.figure(figsize=(20,10))

plot_tree(
    model,
    filled=True,
    feature_names=vectorizer.get_feature_names_out(),
    class_names=model.classes_,
    rounded=True,
    fontsize=8,
    max_depth=3
)

plt.savefig(
    os.path.join(folder_gambar, "decision_tree.png"),
    dpi=300,
    bbox_inches="tight"
)

plt.close()

print("[OK] Gambar Decision Tree disimpan")


jumlah_node = int(model.tree_.node_count)
kedalaman = int(model.tree_.max_depth)
jumlah_leaf = int(model.get_n_leaves())

print("Jumlah Node :", jumlah_node)
print("Kedalaman   :", kedalaman)
print("Jumlah Leaf :", jumlah_leaf)

# =====================================================
# PREDIKSI
# =====================================================

y_pred = model.predict(X_test)

# =====================================================
# EVALUASI MODEL
# =====================================================

print("=" * 70)
print("MENGHITUNG EVALUASI")
print("=" * 70)

accuracy = accuracy_score(y_test, y_pred)

precision = precision_score(
    y_test,
    y_pred,
    average="weighted",
    zero_division=0
)

recall = recall_score(
    y_test,
    y_pred,
    average="weighted",
    zero_division=0
)

f1 = f1_score(
    y_test,
    y_pred,
    average="weighted",
    zero_division=0
)

cm = confusion_matrix(y_test, y_pred)

tn = int(cm[0][0])
fp = int(cm[0][1])
fn = int(cm[1][0])
tp = int(cm[1][1])

print("Accuracy :", round(accuracy,4))
print("Precision:", round(precision,4))
print("Recall   :", round(recall,4))
print("F1 Score :", round(f1,4))

print("\nConfusion Matrix")
print(cm)

# =====================================================
# SIMPAN MODEL
# =====================================================

print("=" * 70)
print("MENYIMPAN MODEL")
print("=" * 70)

folder_model = os.path.join(
    os.path.dirname(__file__),
    "..",
    "model"
)

os.makedirs(folder_model, exist_ok=True)

model_path = os.path.join(
    folder_model,
    "decision_tree_model.pkl"
)

joblib.dump(
    {
        "model": model,
        "vectorizer": vectorizer
    },
    model_path
)

print("[OK] Model disimpan")
print(model_path)

# =====================================================
# SIMPAN HASIL KE DATABASE
# =====================================================

cursor.execute("DELETE FROM model")

cursor.execute("""
SELECT MAX(id)
FROM dataset
""")

dataset_id = cursor.fetchone()[0]

print("dataset_id =", dataset_id)

dataset_id = int(dataset_id)

tn = int(tn)
fp = int(fp)
fn = int(fn)
tp = int(tp)

jumlah_node = int(jumlah_node)
kedalaman = int(kedalaman)
jumlah_leaf = int(jumlah_leaf)

cursor.execute("""
INSERT INTO model
(
dataset_id,
accuracy,
precision_score,
recall_score,
f1_score,
tn,
fp,
fn,
tp,
jumlah_node,
kedalaman,
jumlah_leaf,
created_at
)
VALUES
(
%s,
%s,
%s,
%s,
%s,
%s,
%s,
%s,
%s,
%s,
%s,
%s,
NOW()
)
""",
(
dataset_id,
float(accuracy),
float(precision),
float(recall),
float(f1),
tn,
fp,
fn,
tp,
jumlah_node,
kedalaman,
jumlah_leaf
))

db.commit()

print("[OK] Hasil evaluasi disimpan ke database")

# =====================================================
# SELESAI
# =====================================================

print("=" * 70)
print("TRAINING BERHASIL")
print("=" * 70)

cursor.close()
db.close()