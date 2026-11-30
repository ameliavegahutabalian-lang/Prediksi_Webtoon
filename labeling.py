import traceback
import mysql.connector

try:

    print("=" * 60)
    print("PELABELAN SENTIMEN")
    print("=" * 60)

    db = mysql.connector.connect(
        host="localhost",
        user="root",
        password="",
        database="webtoon"
    )

    print("Database :", db.database)
    
    cursor = db.cursor()
    
    cursor.execute("SELECT DATABASE()")
    
    print("Database aktif :", cursor.fetchone())
    
    cursor.execute("SELECT COUNT(*) FROM sentimen")
    
    print("Isi sentimen sebelum insert :", cursor.fetchone())

    cursor = db.cursor()

    db.autocommit = False

    cursor.execute("""
    SELECT
        preprocessing.dataset_id,
        dataset.rating
    FROM preprocessing
    JOIN dataset
    ON preprocessing.dataset_id = dataset.id
    """)

    rows = cursor.fetchall()

    total = len(rows)

    print("Jumlah Data :", total)

    # Hapus data lama
    cursor.execute("DELETE FROM sentimen")

    for dataset_id, rating in rows:

        if rating >= 4:
            label = "Positif"
        else:
            label = "Negatif"

        cursor.execute("""
            INSERT INTO sentimen(dataset_id, label, rating)
            VALUES (%s, %s, %s)
        """, (dataset_id, label, rating))

        print(cursor.rowcount)

    db.commit()

    cursor.execute("SELECT COUNT(*) FROM sentimen")
    
    print("Isi sentimen setelah insert :", cursor.fetchone())

    print("=" * 60)
    print("PELABELAN BERHASIL")
    print("=" * 60)
    print("Jumlah Data :", total)

    cursor.close()
    db.close()

except Exception as e:

    print("=" * 60)
    print("TERJADI ERROR")
    print("=" * 60)

    print(e)

    traceback.print_exc()