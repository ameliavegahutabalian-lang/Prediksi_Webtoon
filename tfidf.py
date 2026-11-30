import mysql.connector
import ast
import json

from sklearn.feature_extraction.text import TfidfVectorizer

print("=" * 70)
print("PERHITUNGAN TF-IDF")
print("=" * 70)

# =====================================================
# KONEKSI DATABASE
# =====================================================

db = mysql.connector.connect(
    host="localhost",
    user="root",
    password="",
    database="webtoon",
    autocommit=False
)

cursor = db.cursor(dictionary=True)

print("[OK] Database terkoneksi")

# =====================================================
# AMBIL DATA STEMMING
# =====================================================

cursor.execute("""
SELECT
    dataset_id,
    stemming
FROM preprocessing
ORDER BY dataset_id ASC
""")

rows = cursor.fetchall()

print("[OK] Jumlah Data :", len(rows))

if len(rows) == 0:
    print("Data preprocessing kosong.")
    exit()

# =====================================================
# HAPUS DATA TF-IDF LAMA
# =====================================================

print("[INFO] Menghapus data TF-IDF lama...")

cursor.execute("DELETE FROM tfidf")

db.commit()

print("[OK] Data lama dihapus")

# =====================================================
# SIAPKAN DOKUMEN
# =====================================================

dokumen = []
dataset_ids = []

for row in rows:

    dataset_ids.append(row["dataset_id"])

    teks = row["stemming"]

    try:
        token = ast.literal_eval(teks)

        if isinstance(token, list):
            dokumen.append(" ".join(token))
        else:
            dokumen.append(str(token))

    except:
        dokumen.append(teks)

# =====================================================
# TF-IDF
# =====================================================

print("=" * 70)
print("MENGHITUNG TF-IDF")
print("=" * 70)

vectorizer = TfidfVectorizer()

matrix = vectorizer.fit_transform(dokumen)

fitur = vectorizer.get_feature_names_out()

print("[OK] Jumlah Kata :", len(fitur))

# =====================================================
# SIMPAN KE DATABASE
# =====================================================

sql = """
INSERT INTO tfidf
(dataset_id, hasil)
VALUES (%s,%s)
"""

data_insert = []

for i in range(matrix.shape[0]):

    nilai = matrix[i].toarray()[0]

    hasil = {}

    for j in range(len(fitur)):

        if nilai[j] > 0:

            hasil[fitur[j]] = round(float(nilai[j]), 6)

    data_insert.append(

        (
            dataset_ids[i],
            json.dumps(hasil, ensure_ascii=False)
        )

    )

cursor.executemany(sql, data_insert)

db.commit()

print("=" * 70)
print("TFIDF BERHASIL")
print("=" * 70)

print("Jumlah Data :", len(data_insert))

cursor.close()
db.close()