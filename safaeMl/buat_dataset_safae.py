
import os
import random
from pathlib import Path
from datetime import datetime

import numpy as np
import pandas as pd
import pymysql
from dotenv import load_dotenv


# ============================================================
# 1. KONFIGURASI
# ============================================================

BASE_DIR = Path(__file__).resolve().parent

ENV_PATH = BASE_DIR.parent / "safaeLaravel" / ".env"

if ENV_PATH.exists():
    load_dotenv(ENV_PATH, override=False)
else:
    load_dotenv()

JUMLAH_PENGGUNA_DUMMY = 200
JUMLAH_DATA_PER_PENGGUNA = 10

PERSEN_PROFIL_KOSONG = 0.10
PERSEN_PROFIL_TANPA_AKTIVITAS = 0.20

RANDOM_STATE = 42

random.seed(RANDOM_STATE)
np.random.seed(RANDOM_STATE)


# ============================================================
# 2. KOLOM DATASET
# ============================================================

KOLOM_DATASET = [
    "user_id",
    "book_id",
    "jurusan",
    "semester",
    "jenis_buku",
    "kategori_topik",
    "tipe_konten",
    "jumlah_halaman",
    "status_premium",
    "rata_durasi_lain",
    "rasio_favorit_lain",
    "jumlah_buku_lain",
    "porsi_genre_dibaca",
    "porsi_jenis_dibaca",
    "rata_durasi_genre_lain",
    "rasio_selesai",
    "total_menit_dibaca",
    "cocok_genre_onboarding",
    "pengguna_baru",
    "topik_sesuai_kurikulum",
    "umpan_balik",
    "sumber_data"
]

KOLOM_FITUR = [
    kolom for kolom in KOLOM_DATASET
    if kolom not in [
        "user_id",
        "book_id",
        "umpan_balik",
        "sumber_data"
    ]
]

KOLOM_BUKU_WAJIB = [
    "id",
    "genre",
    "jenis_buku",
    "tipe_konten",
    "jumlah_halaman",
    "is_premium"
]


# ============================================================
# 3. KONEKSI DATABASE
# ============================================================

def koneksi_database():

    konfigurasi = {
        "host": os.getenv("DB_HOST", "127.0.0.1"),
        "port": int(os.getenv("DB_PORT", 3306)),
        "user": os.getenv("DB_USERNAME", "root"),
        "password": os.getenv("DB_PASSWORD", ""),
        "database": os.getenv("DB_DATABASE", "safae"),
        "charset": "utf8mb4",
        "cursorclass": pymysql.cursors.DictCursor
    }

    return pymysql.connect(**konfigurasi)


def ambil_tabel(cursor, nama_tabel):

    cursor.execute(f"SELECT * FROM `{nama_tabel}`")

    return pd.DataFrame(cursor.fetchall())


# ============================================================
# 4. FUNGSI BANTUAN
# ============================================================

def nilai_aman(data, kolom, default=None):

    if kolom not in data:
        return default

    return data[kolom]


def angka_aman(nilai, default=0):

    try:
        if pd.isna(nilai):
            return default

        return float(nilai)

    except (ValueError, TypeError):
        return default


def normalisasi_id(data, kolom):

    if not data.empty and kolom in data.columns:

        data[kolom] = pd.to_numeric(
            data[kolom],
            errors="coerce"
        )

    return data


def filter_berdasarkan_waktu(
    data,
    tanggal,
    kolom_waktu="created_at",
    inklusif=False
):
    """
    Mengambil aktivitas yang terjadi sebelum feedback.

    inklusif=False -> memakai < (waktu sama dengan feedback dibuang)
    inklusif=True  -> memakai <= (waktu sama dengan feedback ikut dihitung)
    """

    if data.empty:
        return data.copy()

    if kolom_waktu not in data.columns:
        raise ValueError(
            f"Kolom waktu '{kolom_waktu}' tidak ditemukan."
        )

    batas = pd.to_datetime(
        tanggal,
        errors="coerce"
    )

    if pd.isna(batas):
        raise ValueError(
            "Tanggal feedback tidak valid."
        )

    hasil = data.copy()

    hasil[kolom_waktu] = pd.to_datetime(
        hasil[kolom_waktu],
        errors="coerce"
    )

    if inklusif:
        kondisi_waktu = hasil[kolom_waktu] <= batas
    else:
        kondisi_waktu = hasil[kolom_waktu] < batas

    hasil = hasil[
        hasil[kolom_waktu].notna() & kondisi_waktu
    ].copy()

    return hasil

    if data.empty:
        return data.copy()

    if kolom_waktu not in data.columns:
        raise ValueError(
            f"Kolom waktu '{kolom_waktu}' tidak ditemukan."
        )

    batas = pd.to_datetime(
        tanggal,
        errors="coerce"
    )

    if pd.isna(batas):
        raise ValueError(
            "Tanggal feedback tidak valid."
        )

    hasil = data.copy()

    hasil[kolom_waktu] = pd.to_datetime(
        hasil[kolom_waktu],
        errors="coerce"
    )

    hasil = hasil[
        hasil[kolom_waktu].notna()
        & (hasil[kolom_waktu] < batas)
    ].copy()

    return hasil


def genre_sama(genre_a, genre_b):

    if pd.isna(genre_a) or pd.isna(genre_b):
        return False

    return (
        str(genre_a).strip().lower()
        == str(genre_b).strip().lower()
    )


def nilai_teks_sama(nilai_a, nilai_b):

    if pd.isna(nilai_a) or pd.isna(nilai_b):
        return False

    return (
        str(nilai_a).strip().lower()
        == str(nilai_b).strip().lower()
    )


def validasi_kolom(data, nama_tabel, daftar_kolom):

    for kolom in daftar_kolom:

        if kolom not in data.columns:

            raise ValueError(
                f"Kolom '{kolom}' tidak ditemukan "
                f"pada tabel '{nama_tabel}'."
            )


# ============================================================
# 5. MENGAMBIL DATA DARI DATABASE
# ============================================================

def ambil_data_database():

    koneksi = koneksi_database()

    try:

        with koneksi.cursor() as cursor:

            print("Mengambil data dari database...")

            users = ambil_tabel(cursor, "users")
            books = ambil_tabel(cursor, "books")
            feedback = ambil_tabel(cursor, "book_feedbacks")
            histories = ambil_tabel(cursor, "reading_histories")
            sessions = ambil_tabel(cursor, "reading_sessions")
            favorites = ambil_tabel(cursor, "favorite_books")
            user_genres = ambil_tabel(cursor, "user_genres")

    finally:

        koneksi.close()

    # --------------------------------------------------------
    # Validasi struktur tabel
    # --------------------------------------------------------

    validasi_kolom(
        users,
        "users",
        ["id", "role", "jurusan", "semester"]
    )

    validasi_kolom(
        books,
        "books",
        KOLOM_BUKU_WAJIB
    )

    validasi_kolom(
        feedback,
        "book_feedbacks",
        ["user_id", "book_id", "cocok", "updated_at"]
    )

    validasi_kolom(
        histories,
        "reading_histories",
        [
            "user_id",
            "book_id",
            "progress_percentage",
            "created_at",
            "updated_at"
        ]
    )

    validasi_kolom(
    sessions,
    "reading_sessions",
    [
        "user_id",
        "book_id",
        "duration_minutes",
        "duration_seconds",
        "created_at"
    ]
    )
    validasi_kolom(
        favorites,
        "favorite_books",
        ["user_id", "book_id", "created_at"]
    )

    validasi_kolom(
        user_genres,
        "user_genres",
        ["user_id", "genre", "created_at"]
    )

    # --------------------------------------------------------
    # Mengambil pengguna biasa, bukan admin
    # --------------------------------------------------------

    users = users[
        users["role"]
        .fillna("")
        .astype(str)
        .str.strip()
        .str.lower()
        .eq("user")
    ].copy()

    # --------------------------------------------------------
    # Normalisasi ID
    # --------------------------------------------------------

    tabel = [
        users,
        books,
        feedback,
        histories,
        sessions,
        favorites,
        user_genres
    ]

    for data_tabel in tabel:

        for kolom in ["id", "user_id", "book_id"]:

            normalisasi_id(
                data_tabel,
                kolom
            )

    daftar_user = set(
        users["id"].dropna().tolist()
    )

    # --------------------------------------------------------
    # Mengecualikan aktivitas milik admin
    # --------------------------------------------------------

    feedback = feedback[
        feedback["user_id"].isin(daftar_user)
    ].copy()

    histories = histories[
        histories["user_id"].isin(daftar_user)
    ].copy()

    sessions = sessions[
        sessions["user_id"].isin(daftar_user)
    ].copy()

    favorites = favorites[
        favorites["user_id"].isin(daftar_user)
    ].copy()

    user_genres = user_genres[
        user_genres["user_id"].isin(daftar_user)
    ].copy()

    # --------------------------------------------------------
    # Normalisasi nilai numerik
    # --------------------------------------------------------

    histories["progress_percentage"] = pd.to_numeric(
        histories["progress_percentage"],
        errors="coerce"
    ).fillna(0)

    sessions["duration_minutes"] = pd.to_numeric(
        sessions["duration_minutes"],
        errors="coerce"
    ).fillna(0)

    print("Data database berhasil diambil.")

    print(f"Jumlah pengguna biasa: {len(users)}")
    print(f"Jumlah buku: {len(books)}")
    print(f"Jumlah feedback pengguna: {len(feedback)}")
    print(f"Jumlah riwayat membaca: {len(histories)}")
    print(f"Jumlah sesi membaca: {len(sessions)}")
    print(f"Jumlah buku favorit: {len(favorites)}")
    print(f"Jumlah genre onboarding: {len(user_genres)}")

    return {
        "users": users,
        "books": books,
        "feedback": feedback,
        "histories": histories,
        "sessions": sessions,
        "favorites": favorites,
        "user_genres": user_genres
    }


# ============================================================
# 6. DATA KURIKULUM
# ============================================================

def cek_kesesuaian_kurikulum(
    jurusan,
    semester,
    genre
):

    if pd.isna(jurusan) or pd.isna(semester):
        return 0

    if pd.isna(genre):
        return 0

    try:

        from predict_batch import genre_kurikulum

        daftar_genre = genre_kurikulum(
            str(jurusan),
            int(semester)
        )

        if not daftar_genre:
            return 0

        daftar_genre = [
            str(item).strip().lower()
            for item in daftar_genre
        ]

        return int(
            str(genre).strip().lower()
            in daftar_genre
        )

    except (
        ImportError,
        AttributeError,
        TypeError,
        ValueError
    ):

        return 0


# ============================================================
# 7. MENGHITUNG FITUR UNTUK SATU UMPAN BALIK
# ============================================================

def hitung_fitur_pengguna(
    user_id,
    book_id,
    tanggal_feedback,
    data
):

    users = data["users"]
    books = data["books"]
    histories = data["histories"]
    sessions = data["sessions"]
    favorites = data["favorites"]
    user_genres = data["user_genres"]

    # --------------------------------------------------------
    # Mengambil profil pengguna
    # --------------------------------------------------------

    profil = users[
        users["id"] == user_id
    ]

    if profil.empty:
        return None

    profil = profil.iloc[0]

    jurusan = nilai_aman(profil, "jurusan")
    semester = nilai_aman(profil, "semester")

    # --------------------------------------------------------
    # Mengambil informasi buku target
    # --------------------------------------------------------

    buku_target = books[
        books["id"] == book_id
    ]

    if buku_target.empty:
        return None

    buku_target = buku_target.iloc[0]

    genre_target = nilai_aman(
        buku_target,
        "genre"
    )

    jenis_target = nilai_aman(
        buku_target,
        "jenis_buku"
    )

    tipe_konten = nilai_aman(
        buku_target,
        "tipe_konten"
    )

    jumlah_halaman = angka_aman(
        nilai_aman(buku_target, "jumlah_halaman")
    )

    status_premium = angka_aman(
        nilai_aman(buku_target, "is_premium")
    )

    # --------------------------------------------------------
    # Riwayat membaca
    # Menggunakan updated_at untuk melihat kondisi progress
    # yang sudah tercatat sebelum feedback.
    # --------------------------------------------------------

    riwayat_user = histories[
        histories["user_id"] == user_id
    ].copy()

    riwayat_user = filter_berdasarkan_waktu(
        riwayat_user,
        tanggal_feedback,
        kolom_waktu="created_at"
    )

    # Mengecualikan buku target
    riwayat_user = riwayat_user[
        riwayat_user["book_id"] != book_id
    ].copy()

    if not riwayat_user.empty:

        riwayat_user = (
            riwayat_user
            .groupby("book_id", as_index=False)
            .agg({
                "progress_percentage": "max"
            })
        )

    buku_dibaca = set(
        riwayat_user["book_id"].dropna().tolist()
    )

    jumlah_buku_lain = len(buku_dibaca)

    data_buku_lain = books[
        books["id"].isin(buku_dibaca)
    ].copy()

    # --------------------------------------------------------
    # Proporsi genre, jenis buku, dan penyelesaian
    # --------------------------------------------------------

    if jumlah_buku_lain > 0:

        jumlah_genre_sama = sum(
            genre_sama(genre, genre_target)
            for genre in data_buku_lain["genre"]
        )

        jumlah_jenis_sama = sum(
            nilai_teks_sama(jenis, jenis_target)
            for jenis in data_buku_lain["jenis_buku"]
        )

        porsi_genre_dibaca = (
            jumlah_genre_sama / jumlah_buku_lain
        )

        porsi_jenis_dibaca = (
            jumlah_jenis_sama / jumlah_buku_lain
        )

        jumlah_selesai = (
            riwayat_user["progress_percentage"] >= 100
        ).sum()

        rasio_selesai = (
            jumlah_selesai / jumlah_buku_lain
        )

    else:

        porsi_genre_dibaca = 0
        porsi_jenis_dibaca = 0
        rasio_selesai = 0



    # --------------------------------------------------------
    # SESI MEMBACA DAN PERHITUNGAN DURASI
    # --------------------------------------------------------

    # Ambil SEMUA sesi membaca milik pengguna
    # Tidak ada filter tanggal feedback
    semua_sesi_user = sessions[
        sessions["user_id"] == user_id
    ].copy()

    # Hilangkan sesi tanpa book_id
    semua_sesi_user = semua_sesi_user[
        semua_sesi_user["book_id"].notna()
    ].copy()

    # Pastikan durasi dalam detik berbentuk numerik
    durasi_detik = pd.to_numeric(
        semua_sesi_user["duration_seconds"],
        errors="coerce"
    ).fillna(0)

    # Jika duration_seconds kosong atau 0,
    # gunakan duration_minutes sebagai alternatif
    durasi_menit_db = pd.to_numeric(
        semua_sesi_user["duration_minutes"],
        errors="coerce"
    ).fillna(0)

    durasi_detik = durasi_detik.where(
        durasi_detik > 0,
        durasi_menit_db * 60
    )

    semua_sesi_user["duration_seconds"] = (
        durasi_detik.clip(lower=0)
    )

    # Konversi detik ke menit
    semua_sesi_user["duration_minutes"] = (
        semua_sesi_user["duration_seconds"] / 60
    )

    # --------------------------------------------------------
    # TOTAL DURASI SELURUH BUKU
    # --------------------------------------------------------

    total_menit_dibaca = (
        semua_sesi_user["duration_minutes"].sum()
    )

    # --------------------------------------------------------
    # DURASI BUKU LAIN (TANPA BUKU TARGET)
    # --------------------------------------------------------

    sesi_buku_lain = semua_sesi_user[
        semua_sesi_user["book_id"] != book_id
    ].copy()

    # Jumlahkan durasi seluruh sesi pada buku yang sama
    durasi_per_buku = (
        sesi_buku_lain
        .groupby("book_id")["duration_minutes"]
        .sum()
    )

    # Rata-rata durasi per buku lain
    rata_durasi_lain = (
        durasi_per_buku.mean()
        if not durasi_per_buku.empty
        else 0
    )

    # --------------------------------------------------------
    # RATA-RATA DURASI BUKU LAIN BERDASARKAN GENRE
    # --------------------------------------------------------

    buku_sesi_lain = books[
        books["id"].isin(durasi_per_buku.index)
    ][["id", "genre"]].copy()

    buku_genre_sama = set(
        buku_sesi_lain.loc[
            buku_sesi_lain["genre"].apply(
                lambda genre: genre_sama(
                    genre,
                    genre_target
                )
            ),
            "id"
        ].tolist()
    )

    durasi_genre = durasi_per_buku[
        durasi_per_buku.index.isin(buku_genre_sama)
    ]

    rata_durasi_genre_lain = (
        durasi_genre.mean()
        if not durasi_genre.empty
        else 0
    )

    # --------------------------------------------------------
    # PEMERIKSAAN DURASI
    # --------------------------------------------------------

    print(
        f"User {user_id} | "
        f"Jumlah sesi: {len(semua_sesi_user)} | "
        f"Total durasi: {total_menit_dibaca:.2f} menit"
    )


    # --------------------------------------------------------
    # BUKU FAVORIT
    # --------------------------------------------------------

    favorit_user = favorites[
        favorites["user_id"] == user_id
    ].copy()

    favorit_user = filter_berdasarkan_waktu(
        favorit_user,
        tanggal_feedback,
        kolom_waktu="created_at"
    )

    favorit_user = favorit_user[
        favorit_user["book_id"] != book_id
    ].copy()

    buku_difavoritkan = set(
        favorit_user["book_id"].dropna().tolist()
    )

    jumlah_buku_dan_favorit = len(
        buku_dibaca.union(buku_difavoritkan)
    )

    rasio_favorit_lain = (
        len(buku_difavoritkan)
        / jumlah_buku_dan_favorit
        if jumlah_buku_dan_favorit > 0
        else 0
    )

    # --------------------------------------------------------
    # GENRE PILIHAN ONBOARDING
    # --------------------------------------------------------
    genre_user = user_genres[
    user_genres["user_id"] == user_id
    ].copy()

    # created_at pada user_genres saat ini NULL,
    # sehingga tidak dilakukan filter berdasarkan waktu.

    daftar_genre_user = set(
        genre_user["genre"]
        .dropna()
        .astype(str)
        .str.strip()
        .str.lower()
        .tolist()
    )

    cocok_genre_onboarding = int(
        str(genre_target).strip().lower()
        in daftar_genre_user
        if pd.notna(genre_target)
        else False
    )

    # --------------------------------------------------------
    # STATUS PENGGUNA BARU
    # --------------------------------------------------------

    pengguna_baru = int(
        jumlah_buku_lain == 0
        and len(buku_difavoritkan) == 0
    )

    # --------------------------------------------------------
    # KESESUAIAN TOPIK DENGAN KURIKULUM
    # --------------------------------------------------------

    topik_sesuai_kurikulum = (
        cek_kesesuaian_kurikulum(
            jurusan,
            semester,
            genre_target
        )
    )

    # --------------------------------------------------------
    # MENGEMBALIKAN SELURUH FITUR
    # --------------------------------------------------------

    return {

        "user_id": user_id,
        "book_id": book_id,

        "jurusan": jurusan,
        "semester": semester,

        "jenis_buku": jenis_target,
        "kategori_topik": genre_target,
        "tipe_konten": tipe_konten,

        "jumlah_halaman": jumlah_halaman,
        "status_premium": status_premium,

        "rata_durasi_lain": rata_durasi_lain,
        "rasio_favorit_lain": rasio_favorit_lain,
        "jumlah_buku_lain": jumlah_buku_lain,

        "porsi_genre_dibaca": porsi_genre_dibaca,
        "porsi_jenis_dibaca": porsi_jenis_dibaca,

        "rata_durasi_genre_lain": rata_durasi_genre_lain,

        "rasio_selesai": rasio_selesai,

        "total_menit_dibaca": total_menit_dibaca,

        "cocok_genre_onboarding": cocok_genre_onboarding,

        "pengguna_baru": pengguna_baru,

        "topik_sesuai_kurikulum": topik_sesuai_kurikulum
    }


# ============================================================
# 8. MEMBENTUK DATA ASLI
# ============================================================

def buat_dataset_asli(data):

    feedback = data["feedback"]

    if feedback.empty:

        print("Belum ada data umpan balik.")

        return pd.DataFrame(
            columns=KOLOM_DATASET
        )

    hasil = []

    print("\nMembentuk dataset asli...")

    for _, baris in feedback.iterrows():

        user_id = baris["user_id"]
        book_id = baris["book_id"]

        tanggal_feedback = pd.to_datetime(
            nilai_aman(baris, "updated_at"),
            errors="coerce"
        )

        if pd.isna(tanggal_feedback):

            print(
                "Melewati feedback dengan tanggal tidak valid: "
                f"user_id={user_id}, book_id={book_id}"
            )

            continue

        label = pd.to_numeric(
            nilai_aman(baris, "cocok"),
            errors="coerce"
        )

        if pd.isna(label) or label not in [0, 1]:

            print(
                "Melewati feedback dengan label tidak valid: "
                f"user_id={user_id}, book_id={book_id}"
            )

            continue

        fitur = hitung_fitur_pengguna(
            user_id=user_id,
            book_id=book_id,
            tanggal_feedback=tanggal_feedback,
            data=data
        )

        if fitur is None:
            continue

        fitur["umpan_balik"] = int(label)
        fitur["sumber_data"] = "asli"

        hasil.append(fitur)

    dataset = pd.DataFrame(hasil)

    if dataset.empty:

        print("Tidak ada data asli yang berhasil diproses.")

        return pd.DataFrame(
            columns=KOLOM_DATASET
        )

    dataset = dataset[KOLOM_DATASET]

    print(
        f"Jumlah data asli berhasil dibuat: {len(dataset)}"
    )

    # Ringkasan durasi untuk pemeriksaan
    print("\nPemeriksaan fitur durasi data asli:")

    print(
        dataset[
            [
                "user_id",
                "book_id",
                "rata_durasi_lain",
                "rata_durasi_genre_lain",
                "total_menit_dibaca"
            ]
        ].head(10).to_string(index=False)
    )

    jumlah_data_dengan_durasi = (
        dataset["total_menit_dibaca"] > 0
    ).sum()

    print(
        "\nJumlah data asli dengan durasi membaca lebih dari 0: "
        f"{jumlah_data_dengan_durasi}"
    )

    return dataset


# ============================================================
# 9. MEMBENTUK PROFIL SINTETIS
# ============================================================

def buat_profil_pengguna(
    daftar_genre,
    daftar_jurusan
):

    profil_kosong = (
        random.random() < PERSEN_PROFIL_KOSONG
    )

    if profil_kosong:

        genre_favorit = []
        jurusan = None
        semester = None

    else:

        jumlah_genre = random.randint(
            1,
            min(3, len(daftar_genre))
        )

        genre_favorit = random.sample(
            daftar_genre,
            jumlah_genre
        )

        jurusan = (
            random.choice(daftar_jurusan)
            if daftar_jurusan
            else None
        )

        semester = random.randint(1, 8)

    tanpa_aktivitas = (
        False
        if profil_kosong
        else (
            random.random()
            < PERSEN_PROFIL_TANPA_AKTIVITAS
        )
    )

    return {

        "genre_favorit": genre_favorit,

        "jurusan": jurusan,

        "semester": semester,

        "profil_kosong": profil_kosong,

        "tanpa_aktivitas": tanpa_aktivitas
    }


# ============================================================
# 10. MEMBENTUK FITUR DATA SINTETIS
# ============================================================

def buat_fitur_sintetis(
    profil,
    buku
):

    genre_target = buku["genre"]
    jenis_target = buku["jenis_buku"]

    daftar_genre = profil["genre_favorit"]

    cocok_onboarding = int(
        genre_target in daftar_genre
    )

    pengguna_baru = int(
        profil["profil_kosong"]
        or profil["tanpa_aktivitas"]
    )

    # --------------------------------------------------------
    # Fitur aktivitas membaca
    # --------------------------------------------------------

    if pengguna_baru:

        jumlah_buku = 0
        rata_durasi = 0
        rasio_favorit = 0
        porsi_genre = 0
        porsi_jenis = 0
        rata_durasi_genre = 0
        rasio_selesai = 0
        total_menit = 0

    else:

        jumlah_buku = random.randint(1, 25)

        rata_durasi = random.uniform(0.2, 10)

        rasio_favorit = random.uniform(
            0.05,
            0.60
        )

        porsi_genre = (
            random.uniform(0.45, 0.95)
            if cocok_onboarding
            else random.uniform(0.05, 0.40)
        )

        porsi_jenis = random.uniform(
            0.10,
            0.90
        )

        rata_durasi_genre = random.uniform(
            0.2,
            12
        )

        rasio_selesai = random.uniform(
            0.20,
            0.95
        )

        total_menit = (
            rata_durasi * jumlah_buku
        )

    fitur = {

        "jurusan": profil["jurusan"],

        "semester": profil["semester"],

        "jenis_buku": jenis_target,

        "kategori_topik": genre_target,

        "tipe_konten": buku["tipe_konten"],

        "jumlah_halaman": angka_aman(
            buku["jumlah_halaman"]
        ),

        "status_premium": angka_aman(
            buku["is_premium"]
        ),

        "rata_durasi_lain": rata_durasi,

        "rasio_favorit_lain": rasio_favorit,

        "jumlah_buku_lain": jumlah_buku,

        "porsi_genre_dibaca": porsi_genre,

        "porsi_jenis_dibaca": porsi_jenis,

        "rata_durasi_genre_lain": rata_durasi_genre,

        "rasio_selesai": rasio_selesai,

        "total_menit_dibaca": total_menit,

        "cocok_genre_onboarding": cocok_onboarding,

        "pengguna_baru": pengguna_baru,

        "topik_sesuai_kurikulum": cek_kesesuaian_kurikulum(
            profil["jurusan"],
            profil["semester"],
            genre_target
        )
    }

    return fitur


# ============================================================
# 11. MENENTUKAN LABEL DATA SINTETIS
# ============================================================

def tentukan_label(fitur):

    skor = 0

    skor += (
        fitur["cocok_genre_onboarding"] * 2.0
    )

    skor += (
        fitur["porsi_genre_dibaca"] * 1.5
    )

    skor += (
        fitur["porsi_jenis_dibaca"] * 0.8
    )

    skor += (
        fitur["rasio_selesai"] * 0.8
    )

    if fitur["jumlah_buku_lain"] > 0:
        skor += 0.5

    skor += (
        fitur["topik_sesuai_kurikulum"] * 1.0
    )

    if fitur["pengguna_baru"] == 1:
        skor -= 0.5

    skor += random.uniform(-1.0, 1.0)

    probabilitas = 1 / (
        1 + np.exp(-skor + 2.5)
    )

    return int(
        random.random() < probabilitas
    )


# ============================================================
# 12. MEMBENTUK DATA SINTETIS
# ============================================================

def buat_dataset_sintetis(data):

    books = data["books"]
    users = data["users"]

    print("\nMembentuk data sintetis...")

    if books.empty:

        raise ValueError(
            "Katalog buku masih kosong."
        )

    validasi_kolom(
        books,
        "books",
        KOLOM_BUKU_WAJIB
    )

    books = books.dropna(
        subset=KOLOM_BUKU_WAJIB
    ).copy()

    if books.empty:

        raise ValueError(
            "Tidak ada buku dengan informasi fitur lengkap."
        )

    daftar_genre = (
        books["genre"]
        .astype(str)
        .str.strip()
        .unique()
        .tolist()
    )

    daftar_genre = [
        genre for genre in daftar_genre
        if genre
    ]

    if not daftar_genre:

        raise ValueError(
            "Katalog buku belum memiliki data genre."
        )

    daftar_jurusan = (
        users["jurusan"]
        .dropna()
        .astype(str)
        .unique()
        .tolist()
    )

    hasil = []

    for nomor_user in range(
        1,
        JUMLAH_PENGGUNA_DUMMY + 1
    ):

        user_id_dummy = -nomor_user

        profil = buat_profil_pengguna(
            daftar_genre,
            daftar_jurusan
        )

        for nomor_data in range(
            1,
            JUMLAH_DATA_PER_PENGGUNA + 1
        ):

            buku = books.sample(
                n=1
            ).iloc[0]

            fitur = buat_fitur_sintetis(
                profil,
                buku
            )

            fitur["user_id"] = user_id_dummy

            # ID buku sintetis dibuat unik
            fitur["book_id"] = -(
                nomor_user * 1000 + nomor_data
            )

            fitur["umpan_balik"] = tentukan_label(
                fitur
            )

            fitur["sumber_data"] = "sintetis"

            hasil.append(fitur)

    dataset = pd.DataFrame(hasil)

    dataset = dataset[KOLOM_DATASET]

    print(
        f"Jumlah data sintetis berhasil dibuat: {len(dataset)}"
    )

    return dataset


# ============================================================
# 13. MENGGABUNGKAN DATA
# ============================================================

def gabungkan_dataset(
    dataset_asli,
    dataset_sintetis
):

    dataset = pd.concat(
        [
            dataset_asli,
            dataset_sintetis
        ],
        ignore_index=True
    )

    kolom_numerik = [
        "semester",
        "jumlah_halaman",
        "status_premium",
        "rata_durasi_lain",
        "rasio_favorit_lain",
        "jumlah_buku_lain",
        "porsi_genre_dibaca",
        "porsi_jenis_dibaca",
        "rata_durasi_genre_lain",
        "rasio_selesai",
        "total_menit_dibaca",
        "cocok_genre_onboarding",
        "pengguna_baru",
        "topik_sesuai_kurikulum",
        "umpan_balik"
    ]

    for kolom in kolom_numerik:

        dataset[kolom] = pd.to_numeric(
            dataset[kolom],
            errors="coerce"
        )

    kolom_aktivitas = [
        "rata_durasi_lain",
        "rasio_favorit_lain",
        "jumlah_buku_lain",
        "porsi_genre_dibaca",
        "porsi_jenis_dibaca",
        "rata_durasi_genre_lain",
        "rasio_selesai",
        "total_menit_dibaca",
        "cocok_genre_onboarding",
        "pengguna_baru",
        "topik_sesuai_kurikulum"
    ]

    for kolom in kolom_aktivitas:

        dataset[kolom] = dataset[kolom].fillna(0)

    if dataset["umpan_balik"].isna().any():

        raise ValueError(
            "Masih terdapat label umpan balik yang kosong."
        )

    if not dataset["umpan_balik"].isin([0, 1]).all():

        raise ValueError(
            "Label umpan balik harus bernilai 0 atau 1."
        )

    dataset["umpan_balik"] = (
        dataset["umpan_balik"].astype(int)
    )

    return dataset[KOLOM_DATASET]


# ============================================================
# 14. VALIDASI HASIL DATASET
# ============================================================

def validasi_dataset(dataset):

    print("\nMemeriksa hasil dataset...")

    if dataset.empty:

        raise ValueError(
            "Dataset tidak memiliki data."
        )

    if list(dataset.columns) != KOLOM_DATASET:

        raise ValueError(
            "Susunan kolom dataset tidak sesuai."
        )

    if dataset["umpan_balik"].isna().any():

        raise ValueError(
            "Terdapat label yang kosong."
        )

    if not dataset["umpan_balik"].isin([0, 1]).all():

        raise ValueError(
            "Ditemukan label selain 0 dan 1."
        )

    if not dataset["sumber_data"].isin(
        ["asli", "sintetis"]
    ).all():

        raise ValueError(
            "Ditemukan sumber data yang tidak valid."
        )

    data_sintetis = dataset[
        dataset["sumber_data"] == "sintetis"
    ]

    if not (
        data_sintetis["user_id"] < 0
    ).all():

        raise ValueError(
            "ID pengguna sintetis tidak valid."
        )

    print("Validasi dataset berhasil.")


# ============================================================
# 15. MENYIMPAN DAN MENAMPILKAN HASIL
# ============================================================

def simpan_dataset(dataset):

    folder_output = BASE_DIR / "data"

    folder_output.mkdir(
        parents=True,
        exist_ok=True
    )

    lokasi_file = (
        folder_output / "dataset_safae_gabungan.csv"
    )

    try:

        dataset.to_csv(
            lokasi_file,
            index=False,
            encoding="utf-8-sig"
        )

    except PermissionError:

        print(
            "\nFile CSV utama sedang digunakan "
            "atau tidak dapat ditimpa."
        )

        nama_alternatif = (
            "dataset_safae_gabungan_"
            + datetime.now().strftime("%Y%m%d_%H%M%S")
            + ".csv"
        )

        lokasi_file = folder_output / nama_alternatif

        dataset.to_csv(
            lokasi_file,
            index=False,
            encoding="utf-8-sig"
        )

        print(
            "Dataset disimpan menggunakan nama alternatif."
        )

    jumlah_asli = (
        dataset["sumber_data"] == "asli"
    ).sum()

    jumlah_sintetis = (
        dataset["sumber_data"] == "sintetis"
    ).sum()

    jumlah_fitur = len(KOLOM_FITUR)

    print("\n====================================")
    print("DATASET SAFAE BERHASIL DIBUAT")
    print("====================================")

    print(f"Lokasi file: {lokasi_file}")

    print(
        f"\nJumlah seluruh data: {len(dataset)}"
    )

    print(
        f"Jumlah data asli: {jumlah_asli}"
    )

    print(
        f"Jumlah data sintetis: {jumlah_sintetis}"
    )

    print(
        f"Jumlah fitur prediksi: {jumlah_fitur}"
    )

    print("\nDistribusi sumber data:")

    print(
        dataset["sumber_data"].value_counts()
    )

    print("\nDistribusi umpan balik:")

    print(
        dataset["umpan_balik"].value_counts()
    )

    print("\nDistribusi umpan balik berdasarkan sumber:")

    print(
        pd.crosstab(
            dataset["sumber_data"],
            dataset["umpan_balik"]
        )
    )

    print("\nInformasi dataset:")

    dataset.info()

    print("\nContoh data:")

    print(dataset.head())


# ============================================================
# 16. MAIN PROGRAM
# ============================================================

def main():

    print("====================================")
    print("PEMBUATAN DATASET SAFAE")
    print("====================================")

    try:

        # Mengambil data dari database
        data = ambil_data_database()

        # Membentuk data asli
        dataset_asli = buat_dataset_asli(
            data
        )

        # Membentuk data sintetis
        dataset_sintetis = buat_dataset_sintetis(
            data
        )

        # Menggabungkan kedua sumber data
        dataset_gabungan = gabungkan_dataset(
            dataset_asli,
            dataset_sintetis
        )

        # Memvalidasi hasil
        validasi_dataset(
            dataset_gabungan
        )

        # Menyimpan hasil
        simpan_dataset(
            dataset_gabungan
        )

    except Exception as error:

        print("\nTerjadi kesalahan:")
        print(error)

        raise


if __name__ == "__main__":
    main()
