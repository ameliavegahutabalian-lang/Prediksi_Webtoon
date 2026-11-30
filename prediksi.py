import re
import os
import sys
import string
import joblib
import mysql.connector

from Sastrawi.Stemmer.StemmerFactory import StemmerFactory
from Sastrawi.StopWordRemover.StopWordRemoverFactory import StopWordRemoverFactory

sys.stdout.reconfigure(encoding="utf-8")

print("=" * 70)
print("PREDIKSI KEPUASAN PENGGUNA")
print("=" * 70)

# =====================================================
# LOAD MODEL
# =====================================================

model_path = os.path.join(
    os.path.dirname(__file__),
    "..",
    "model",
    "decision_tree_model.pkl"
)

if not os.path.exists(model_path):
    print("[ERROR] Model tidak ditemukan")
    exit()

data_model = joblib.load(model_path)

model = data_model["model"]
vectorizer = data_model["vectorizer"]

print("[OK] Model berhasil dimuat")

print("jelek ada di vocabulary :", "jelek" in vectorizer.vocabulary_)
print("bagus ada di vocabulary :", "bagus" in vectorizer.vocabulary_)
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
# MEMBACA INPUT
# =====================================================

file_input = os.path.join(
    os.path.dirname(__file__),
    "..",
    "temp_prediksi.txt"
)

with open(file_input, "r", encoding="utf-8") as f:
    ulasan = f.read()

print("[OK] Input berhasil dibaca")

# =====================================================
# STEMMER
# =====================================================

factory = StemmerFactory()
stemmer = factory.create_stemmer()

stem_cache = {}

# =====================================================
# STOPWORD
# =====================================================

stop_factory = StopWordRemoverFactory()

stopwords = set(stop_factory.get_stop_words())

stopwords.update({

    "aku",
    "nya",
    "nih",
    "deh",
    "dah",
    "dong",
    "kan",
    "kok",
    "ya",
    "lah",
    "tuh",
    "aja",
    "saja",
    "mau",
    "yg",
    "yang",
    "udah",
    "sudah",
    "jadi",
    "gitu",
    "sih",
    "nih",
    "hm",
    "cuma",
    "minta",
    "makasih",
    "bukan",
    "anjir",
    "cuan",
    "nyet",
    "coy",
    "xd",
    "mk",
    "anj",
    "weh",
    "euy"

})

print("[OK] Stopword :", len(stopwords))

# =====================================================
# NORMALISASI KATA
# =====================================================

# Gunakan kamus normalisasi yang SAMA PERSIS
# seperti preprocessing.py milikmu

normalisasi_kata = {

    "apk": "aplikasi",
    "apknya": "aplikasinya",
    "app": "aplikasi",
    "bgt": "banget",
    "gk": "tidak",
    "g": "tidak",
    "ga": "tidak",
    "ngak": "tidak",
    "gak": "tidak",
    "nggak": "tidak",
    "tp": "tapi",
    "yg": "yang",
    "krn": "karena",
    "dgn": "dengan",
    "dr": "dari",
    "udh": "sudah",
    "blm": "belum",
    "jg": "juga",
    "trs": "terus",
    "sm": "sama",
    "klo": "kalau",
    "kl": "kalau",
    "jd": "jadi",
    "kasi": "kasih",
    "mksi": "makasih",
    "makasih": "terimakasih",
    "sdh": "sudah",
    "mc": "main character",
    "mksh": "makasih",
    "bngt": "banget",
    "atw": "atau",
    "yng": "yang",
    "aj": "saja",
    "b": "biasa",
    "sangatta": "sangat",
    "sangata": "sangat",
    "sngt": "sangat",
    "sngat": "sangat",
    "b5": "biasa",
    "maf": "maaf",
    "ank": "anak",
    "ep": "episode",
    "eps": "episode",
    "bli": "beli",
    "debes": "the best",
    "broser": "browser",
    "fav": "favorit",
    "wlwpun": "walaupun",
    "mresahkan": "meresahkan",
    "webton": "webtoon",
    "emng": "memang",
    "bbrapa": "berapa",
    "brp": "berapa",
    "pke": "pake",
    "pls": "please",
    "plis": "please",
    "lma": "lama",
    "cogan": "cowok ganteng",
    "mager": "males gerak",
    "gw": "aku",
    "bnyk": "banyak",
    "bnyak": "banyak",
    "mantab": "mantap",
    "ni": "ini",
    "ap": "aplikasi",
    "manwah": "manhwa",
    "tpi": "tapi",
    "jamkos": "jam kosong",
    "cintan": "cinta",
    "muahal": "mahal",
    "lucuseru": "lucu seru",
    "mod" : "mood",
    "web ton": "webtoon",
    "ny": "nya",
    "jan": "jangan",
    "god": "good",
    "agk": "agak",
    "gausahn": "gausah",
    "ajah": "saja",
    "komikomedi": "komik komedi",
    "senitu": "senitu",
    "dev": "developer",
    "thanks ful":"terimakasih banyak",
    "ingris": "inggris",
    "coin": "koin",
    "kedepanya": "kedepannya",
    "filmanime": "film anime",
    "de": "the",
    "pokok": "pokok",
    "trkadang": "terkadang",
    "kelaman": "kelamaan",
    "asplikasi": "aplikasi",
    "keten": "keren",
    "mnatp": "mantap",
    "mayan": "lumayan",
    "bgs": "bagus",
    "kain": "koin",
    "bngetcocok": "banget cocok",
    "recom": "recommended",
    "bagush": "bagus",
    "bgd": "banget",
    "mengangu": "mengganggu",
    "mon": "moon",
    "blod": "blood",
    "cuka": "suka",
    "sukak": "suka",
    "bagu": "bagus",
    "gp": "tidak apa",
    "bet": "banget",
    "bacanyalur": "baca alurnya",
    "admin": "adminnya",
    "manyap": "mantap",
    "bgus": "bagus",
    "lai": "lain",
    "webron": "webtoon",
    "lopek": "love",
    "aga": "agak",
    "gerat": "gratis",
    "debest": "the best",
    "gerasa": "kerasa",
    "donlot": "download",
    "kuwh": "ku",
    "pokonya": "pokoknya",
    "gods": "good",

}

# =====================================================
# REGEX CLEANING
# =====================================================

url_pattern = re.compile(r"http\S+|www\S+")
mention_pattern = re.compile(r"@\w+")
hashtag_pattern = re.compile(r"#\w+")
number_pattern = re.compile(r"\d+")

emoji_pattern = re.compile(
    "["
    "\U0001F600-\U0001F64F"
    "\U0001F300-\U0001F5FF"
    "\U0001F680-\U0001F6FF"
    "\U0001F1E0-\U0001F1FF"
    "\U00002500-\U00002BEF"
    "\U00002702-\U000027B0"
    "\U000024C2-\U0001F251"
    "\U0001F926-\U0001F937"
    "\U00010000-\U0010FFFF"
    "\u2640-\u2642"
    "\u2600-\u2B55"
    "\u200D"
    "\u23CF"
    "\u23E9"
    "\u231A"
    "\uFE0F"
    "\u3030"
    "]+",
    flags=re.UNICODE
)

# =====================================================
# NORMALISASI HURUF BERULANG
# =====================================================

def normalisasi_huruf(teks):
    return re.sub(r'(.)\1+', r'\1', teks)

# =====================================================
# CLEANING
# =====================================================

cleaning = ulasan

cleaning = url_pattern.sub("", cleaning)
cleaning = mention_pattern.sub("", cleaning)
cleaning = hashtag_pattern.sub("", cleaning)
cleaning = number_pattern.sub("", cleaning)
cleaning = emoji_pattern.sub("", cleaning)

cleaning = cleaning.translate(
    str.maketrans("", "", string.punctuation)
)

cleaning = re.sub(r"\s+", " ", cleaning).strip()

cleaning = normalisasi_huruf(cleaning)

print("="*60)
print("CLEANING")
print(cleaning)

# =====================================================
# CASE FOLDING
# =====================================================

casefolding = cleaning.lower()

print("="*60)
print("CASE FOLDING")
print(casefolding)

# =====================================================
# TOKENIZING
# =====================================================

tokens = casefolding.split()

print("="*60)
print("TOKEN")
print(tokens)

# =====================================================
# NORMALISASI KATA
# =====================================================

tokens_normal = []

for kata in tokens:

    kata = normalisasi_kata.get(kata, kata)

    tokens_normal.append(kata)

print("="*60)
print("NORMALISASI")
print(tokens_normal)

# =====================================================
# STOPWORD REMOVAL
# =====================================================

tokens_stop = []

for kata in tokens_normal:

    if kata not in stopwords:

        tokens_stop.append(kata)

print("="*60)
print("STOPWORD")
print(tokens_stop)

# =====================================================
# STEMMING
# =====================================================

stemming_tokens = []

for kata in tokens_stop:

    if kata in stem_cache:

        hasil = stem_cache[kata]

    else:

        hasil = stemmer.stem(kata)

        stem_cache[kata] = hasil

    stemming_tokens.append(hasil)

print("="*60)
print("STEMMING")
print(stemming_tokens)
print("Hasil stemming :", stemming_tokens)

# =====================================================
# GABUNGKAN HASIL STEMMING
# =====================================================

stemming = " ".join(stemming_tokens)

print("="*60)
print("HASIL STEMMING")
print(stemming)

# =====================================================
# TF-IDF
# =====================================================

print("=" * 60)
print("MEMBENTUK TF-IDF")
print("=" * 60)

X = vectorizer.transform([stemming])

print("Stemming :", stemming)

print("Jumlah fitur aktif :", X.nnz)

fitur = vectorizer.get_feature_names_out()

for index in X.nonzero()[1]:
    print(fitur[index], X[0, index])

print("[OK] TF-IDF berhasil")

# =====================================================
# PREDIKSI
# =====================================================
print("jelek ada :", "jelek" in vectorizer.vocabulary_)
print("bagus ada :", "bagus" in vectorizer.vocabulary_)
print("buruk ada :", "buruk" in vectorizer.vocabulary_)
print("bagus sekali ada :", "sekali" in vectorizer.vocabulary_)
print(model.classes_)

hasil = model.predict(X)[0]

print("=" * 60)
print("HASIL PREDIKSI")
print("=" * 60)
print(hasil)

# =====================================================
# SIMPAN KE DATABASE
# =====================================================

cursor.execute("""
INSERT INTO prediksi
(
    ulasan,
    hasil,
    created_at
)
VALUES
(
    %s,
    %s,
    NOW()
)
""",
(
    ulasan,
    hasil
))

db.commit()

print("[OK] Hasil prediksi disimpan")

# =====================================================
# SELESAI
# =====================================================

cursor.close()
db.close()

print("=" * 60)
print("PREDIKSI BERHASIL")
print("=" * 60)