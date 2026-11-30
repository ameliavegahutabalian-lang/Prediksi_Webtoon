import re
import string
import time
import sys
import mysql.connector

from Sastrawi.Stemmer.StemmerFactory import StemmerFactory
from Sastrawi.StopWordRemover.StopWordRemoverFactory import StopWordRemoverFactory

sys.stdout.reconfigure(encoding="utf-8")

# =====================================================
# MULAI HITUNG WAKTU
# =====================================================

start_time = time.time()

print("=" * 60)
print("PREPROCESSING DATASET WEBTOON")
print("=" * 60)

# =====================================================
# KONEKSI DATABASE
# =====================================================

try:

    db = mysql.connector.connect(
        host="localhost",
        user="root",
        password="",
        database="webtoon",
        autocommit=False
    )

    cursor = db.cursor(prepared=True)

    print("[OK] Database terkoneksi")

except Exception as e:

    print("[ERROR] Database gagal terkoneksi")
    print(e)
    exit()

# =====================================================
# MEMBUAT STEMMER
# =====================================================

factory = StemmerFactory()
stemmer = factory.create_stemmer()

# Cache stemming agar lebih cepat
stem_cache = {}

# =====================================================
# MEMBUAT STOPWORD
# =====================================================

stop_factory = StopWordRemoverFactory()

# Menggunakan SET supaya pencarian lebih cepat
stopwords = set(stop_factory.get_stop_words())

# Tambahkan stopword sendiri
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

print("[OK] Jumlah Stopword :", len(stopwords))

# Debug
#print("yang :", "yang" in stopwords)
#print("aku  :", "aku" in stopwords)
#print("ini  :", "ini" in stopwords)
#print("dan  :", "dan" in stopwords)
#print("di   :", "di" in stopwords)
#print("ke   :", "ke" in stopwords)
#print("nya  :", "nya" in stopwords)
#print("mau  :", "mau" in stopwords)
#print("kan  :", "kan" in stopwords)
#print("gitu :", "gitu" in stopwords)
#print("tidak :", "tidak" in stopwords)

# =====================================================
# NORMALISASI KATA
# =====================================================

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

hapus_karakter = str.maketrans(
    '',
    '',
    string.punctuation + '0123456789'
)
# =====================================================
# NORMALISASI HURUF BERULANG
# =====================================================

def normalisasi_huruf(teks):
    return re.sub(r'(.)\1+', r'\1', teks)

# =====================================================
# AMBIL DATASET
# =====================================================

cursor.execute("""
SELECT
    id,
    ulasan
FROM dataset
ORDER BY id ASC
""")

rows = cursor.fetchall()

total = len(rows)

print("[OK] Total Dataset :", total)

if total == 0:

    print("Dataset kosong.")

    cursor.close()
    db.close()

    exit()

# =====================================================
# HAPUS HASIL PREPROCESSING LAMA
# =====================================================

print("[INFO] Menghapus data preprocessing lama...")

cursor.execute("DELETE FROM preprocessing")

db.commit()

print("[OK] Data preprocessing lama berhasil dihapus")

# =====================================================
# QUERY INSERT
# =====================================================

sql = """
INSERT INTO preprocessing
(
    dataset_id,
    cleaning,
    casefolding,
    tokenizing,
    stopword,
    stemming
)
VALUES
(
    %s,
    %s,
    %s,
    %s,
    %s,
    %s
)
"""

# List untuk batch insert
data_insert = []

print("=" * 60)
print("MEMULAI PREPROCESSING")
print("=" * 60)

# =====================================================
# PREPROCESSING
# =====================================================

for i, row in enumerate(rows):

    dataset_id = row[0]
    teks_asli = row[1]

    if teks_asli is None:
        teks_asli = ""

    # =================================================
    # CLEANING
    # =================================================

    cleaning = teks_asli

    # Hapus URL
    cleaning = url_pattern.sub(" ", cleaning)

    # Hapus mention
    cleaning = mention_pattern.sub(" ", cleaning)

    # Hapus hashtag
    cleaning = hashtag_pattern.sub(" ", cleaning)

    # Hapus angka
    cleaning = number_pattern.sub(" ", cleaning)

    # Hapus emoji
    cleaning = emoji_pattern.sub(" ", cleaning)

    # Hapus tanda baca
    cleaning = cleaning.translate(
    str.maketrans("", "", string.punctuation)
    )

    # Rapikan spasi
    cleaning = " ".join(cleaning.split())

    # Normalisasi huruf berulang
    cleaning = normalisasi_huruf(cleaning)

    # =================================================
    # CASE FOLDING
    # =================================================

    casefolding = cleaning.lower()
    #print("CASEFOLDING :", casefolding)

    # =================================================
    # TOKENIZING
    # =================================================

    tokens = casefolding.split()

    # =====================================================
    # NORMALISASI KATA
    # =====================================================
    
    tokens_normal = []
    
    for kata in tokens:
        kata = normalisasi_kata.get(kata, kata)
        tokens_normal.append(kata)

    # Tampilkan hanya data pertama untuk pengecekan
    #if "yg" in tokens:
    #    print("=" * 60)
    #    print("TOKEN ASLI   :", tokens)
    #    print("TOKEN NORMAL :", tokens_normal)
    #    print("=" * 60)
    # Simpan hasil tokenizing (setelah normalisasi)
    tokenizing = " ".join(tokens_normal)
    
    # =================================================
    # STOPWORD REMOVAL
    # =================================================

    tokens_stop = []

    for kata in tokens_normal:

        if kata not in stopwords:
            tokens_stop.append(kata)

    stopword = " ".join(tokens_stop)

    #print("="*50)
    #print("TOKEN STOP :", tokens_stop)
    #print("="*50)

    # =====================================================
    # STEMMING
    # =====================================================
    
    stemming_tokens = []
    
    for kata in tokens_stop:
        
        # Menggunakan cache agar proses lebih cepat
        if kata in stem_cache:
            hasil = stem_cache[kata]
        else:
            hasil = stemmer.stem(kata)
            stem_cache[kata] = hasil
        
        stemming_tokens.append(hasil)
    
    stemming = " ".join(stemming_tokens)

    # =================================================
    # MASUKKAN KE LIST
    # =================================================

    data_insert.append(
    
    (
    
    dataset_id,
    cleaning,
    casefolding,
    tokenizing,
    stopword,
    stemming

    )
    )


    # =================================================
    # PROGRESS
    # =================================================

    if (i + 1) % 100 == 0 or (i + 1) == total:

        persen = ((i + 1) / total) * 100

        print(f"Progress : {persen:.1f}% ({i+1}/{total})")
    
    # =====================================================
    # BATCH INSERT KE DATABASE
    # =====================================================

    if len(data_insert) >= 1000:

        cursor.executemany(sql, data_insert)

        db.commit()

        data_insert.clear()

# =====================================================
# INSERT SISA DATA
# =====================================================

if len(data_insert) > 0:

    cursor.executemany(sql, data_insert)

    db.commit()

    data_insert.clear()

# =====================================================
# TUTUP KONEKSI DATABASE
# =====================================================

cursor.close()

db.close()

# =====================================================
# HITUNG WAKTU PROSES
# =====================================================

end_time = time.time()

lama_proses = round(end_time - start_time, 2)

print("")
print("=" * 60)
print("PREPROCESSING BERHASIL")
print("=" * 60)
print("Jumlah Dataset      :", total)
print("Jumlah Diproses     :", total)
print("Waktu Proses        :", lama_proses, "detik")
print("=" * 60)