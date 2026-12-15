
import argparse
import os
from datetime import datetime
from pathlib import Path

import joblib
import numpy as np
import pandas as pd

from sklearn.compose import ColumnTransformer
from sklearn.impute import SimpleImputer
from sklearn.metrics import (
    accuracy_score,
    precision_score,
    recall_score,
    f1_score
)
from sklearn.model_selection import GroupKFold
from sklearn.pipeline import Pipeline
from sklearn.preprocessing import OneHotEncoder, StandardScaler
from sklearn.tree import DecisionTreeClassifier
from sklearn.svm import SVC


# ==========================================
# KONFIGURASI
# ==========================================

RANDOM_STATE = 42

LABEL = "umpan_balik"

ID_COLS = [
    "user_id",
    "book_id"
]

CAT_COLS = [
    "jurusan",
    "jenis_buku",
    "kategori_topik",
    "tipe_konten"
]

K_BLEND = 5
MIN_USERS_GROUP = 10


# ==========================================
# MEMBUAT MODEL
# ==========================================

def buat_model(algo, fitur_kategorikal, fitur_numerik):

    preprocessor = ColumnTransformer([
        (
            "kat",
            Pipeline([
                (
                    "imp",
                    SimpleImputer(
                        strategy="constant",
                        fill_value="kosong"
                    )
                ),
                (
                    "ohe",
                    OneHotEncoder(
                        handle_unknown="ignore"
                    )
                )
            ]),
            fitur_kategorikal
        ),
        (
            "num",
            Pipeline([
                (
                    "imp",
                    SimpleImputer(
                        strategy="constant",
                        fill_value=0
                    )
                ),
                (
                    "sc",
                    StandardScaler()
                )
            ]),
            fitur_numerik
        )
    ])

    if algo == "dt":

        classifier = DecisionTreeClassifier(
            max_depth=8,
            random_state=RANDOM_STATE
        )

    else:

        classifier = SVC(
            kernel="rbf",
            probability=True,
            random_state=RANDOM_STATE
        )

    return Pipeline([
        ("pre", preprocessor),
        ("clf", classifier)
    ])


# ==========================================
# MENGHITUNG METRIK
# ==========================================

def hitung_metrik(y_asli, y_prediksi):

    return {
        "accuracy": accuracy_score(
            y_asli,
            y_prediksi
        ),

        "precision": precision_score(
            y_asli,
            y_prediksi,
            zero_division=0
        ),

        "recall": recall_score(
            y_asli,
            y_prediksi,
            zero_division=0
        ),

        "f1": f1_score(
            y_asli,
            y_prediksi,
            zero_division=0
        )
    }


# ==========================================
# MAIN PROGRAM
# ==========================================

def main():

    parser = argparse.ArgumentParser()

    parser.add_argument(
        "--data",
        default="data/dataset_safae_gabungan.csv"
    )

    parser.add_argument(
        "--out",
        default="models"
    )

    args = parser.parse_args()

    # ======================================
    # MEMBACA DATASET
    # ======================================

    print("====================================")
    print("TRAINING MODEL REKOMENDASI SAFAE")
    print("====================================")

    if not os.path.exists(args.data):
        raise SystemExit(
            f"Dataset tidak ditemukan: {args.data}"
        )

    df = pd.read_csv(args.data)

    print(f"\nDataset       : {args.data}")
    print(f"Jumlah data   : {len(df)}")

    # ======================================
    # MENENTUKAN FITUR
    # ======================================

    kolom_dikecualikan = (
        ID_COLS
        + [LABEL, "sumber_data"]
    )

    FITUR = [
        kolom
        for kolom in df.columns
        if kolom not in kolom_dikecualikan
    ]

    fitur_kategorikal = [
        kolom
        for kolom in CAT_COLS
        if kolom in FITUR
    ]

    fitur_numerik = [
        kolom
        for kolom in FITUR
        if kolom not in fitur_kategorikal
    ]

    kolom_wajib = (
        ID_COLS
        + [LABEL, "sumber_data"]
        + CAT_COLS
    )

    kolom_hilang = [
        kolom
        for kolom in kolom_wajib
        if kolom not in df.columns
    ]

    if kolom_hilang:
        raise SystemExit(
            f"Kolom dataset tidak ditemukan: {kolom_hilang}"
        )

    if df[fitur_numerik].empty:
        raise SystemExit(
            "Fitur numerik tidak ditemukan."
        )

    print("\nFitur kategorikal:")
    print(fitur_kategorikal)

    print("\nFitur numerik:")
    print(fitur_numerik)

    # ======================================
    # VALIDASI DATASET
    # ======================================

    if df[LABEL].isna().any():
        raise SystemExit(
            "Kolom umpan_balik memiliki nilai kosong."
        )

    df[LABEL] = df[LABEL].astype(int)

    if not set(df[LABEL].unique()).issubset({0, 1}):
        raise SystemExit(
            "Label umpan_balik hanya boleh berisi 0 dan 1."
        )

    if df[LABEL].nunique() < 2:
        raise SystemExit(
            "Dataset harus memiliki label 0 dan 1."
        )

    if df["user_id"].isna().any():
        raise SystemExit(
            "Kolom user_id memiliki nilai kosong."
        )

    # ======================================
    # MEMISAHKAN DATA ASLI DAN SINTETIS
    # ======================================

    asli = (
        df[df["sumber_data"] == "asli"]
        .reset_index(drop=True)
    )

    sintetis = (
        df[df["sumber_data"] == "sintetis"]
        .copy()
    )

    if asli.empty:
        raise SystemExit(
            "Data asli tidak ditemukan."
        )

    if sintetis.empty:
        raise SystemExit(
            "Data sintetis tidak ditemukan."
        )

    jumlah_pengguna = asli["user_id"].nunique()

    if jumlah_pengguna < 5:
        raise SystemExit(
            "GroupKFold 5 fold membutuhkan minimal "
            "5 pengguna berbeda pada data asli."
        )

    print("\n====================================")
    print("PEMBAGIAN DATA")
    print("====================================")

    print(f"Jumlah data asli     : {len(asli)}")
    print(f"Jumlah data sintetis : {len(sintetis)}")
    print(f"Jumlah pengguna asli : {jumlah_pengguna}")

    print("\nDistribusi label data asli:")
    print(asli[LABEL].value_counts().sort_index())

    # ======================================
    # EVALUASI DECISION TREE DAN SVM
    # ======================================

    hasil_semua_model = []

    gkf = GroupKFold(n_splits=5)

    for algo in ["dt", "svm"]:

        print("\n====================================")
        print(f"EVALUASI MODEL {algo.upper()}")
        print("====================================")

        hasil_fold = []

        for nomor_fold, (tr, te) in enumerate(
            gkf.split(
                asli,
                asli[LABEL],
                groups=asli["user_id"]
            ),
            start=1
        ):

            # Data latih terdiri dari seluruh data sintetis
            # ditambah bagian data asli untuk training
            data_latih = pd.concat(
                [
                    sintetis,
                    asli.iloc[tr]
                ],
                ignore_index=True
            )

            # Data uji hanya menggunakan data asli
            data_uji = asli.iloc[te]

            X_train = data_latih[FITUR]
            y_train = data_latih[LABEL]

            X_test = data_uji[FITUR]
            y_test = data_uji[LABEL]

            if y_train.nunique() < 2:
                raise SystemExit(
                    f"Fold {nomor_fold} {algo.upper()} "
                    "hanya memiliki satu kelas pada data latih."
                )

            model = buat_model(
                algo,
                fitur_kategorikal,
                fitur_numerik
            )

            model.fit(
                X_train,
                y_train
            )

            prediksi = model.predict(X_test)

            metrik = hitung_metrik(
                y_test,
                prediksi
            )

            hasil_fold.append(metrik)

            print(f"\nFold {nomor_fold}")
            print(f"Data latih : {len(data_latih)}")
            print(f"Data uji   : {len(data_uji)}")

            print(
                pd.Series(metrik)
                .round(3)
                .to_dict()
            )

        # Rata-rata hasil dari 5 fold
        rata_rata = (
            pd.DataFrame(hasil_fold)
            .mean()
            .round(3)
            .to_dict()
        )

        print("\nRata-rata hasil evaluasi:")
        print(rata_rata)

        hasil_semua_model.append({
            "model": algo.upper(),
            **rata_rata
        })

    # ======================================
    # PERBANDINGAN HASIL MODEL
    # ======================================

    hasil_df = pd.DataFrame(
        hasil_semua_model
    )

    print("\n====================================")
    print("PERBANDINGAN MODEL")
    print("====================================")

    print(
        hasil_df.to_string(index=False)
    )

    # ======================================
    # MELATIH MODEL FINAL
    # ======================================

    print("\n====================================")
    print("TRAINING MODEL FINAL")
    print("====================================")

    Path(args.out).mkdir(
        parents=True,
        exist_ok=True
    )

    model_final = {}

    for algo in ["dt", "svm"]:

        print(
            f"\nMelatih model final {algo.upper()}..."
        )

        model = buat_model(
            algo,
            fitur_kategorikal,
            fitur_numerik
        )

        # Model final dilatih menggunakan seluruh dataset
        model.fit(
            df[FITUR],
            df[LABEL]
        )

        model_final[algo] = model

        # Simpan masing-masing model
        joblib.dump(
            model,
            os.path.join(
                args.out,
                f"model_{algo}.joblib"
            )
        )

        print(
            f"Model {algo.upper()} berhasil disimpan."
        )


    # ==========================================
    # MENYIMPAN MODEL UNTUK FASTAPI
    # ==========================================

    # Decision Tree dipilih sebagai model utama
    # berdasarkan hasil evaluasi GroupKFold.

    model_terpilih = model_final["dt"]

    paket_model = {
        "model": model_terpilih,
        "model_name": "Decision Tree",
        "cat_cols": fitur_kategorikal,
        "num_cols": fitur_numerik,
        "k_blend": K_BLEND,
        "min_users_group": MIN_USERS_GROUP,
        "dilatih_pada": datetime.now().isoformat(
            timespec="seconds"
        ),
        "jumlah_baris_latih": len(df),
        "dataset": args.data
    }

    model_path = os.path.join(
        args.out,
        "model.joblib"
    )

    joblib.dump(
        paket_model,
        model_path
    )

    # ======================================
    # MENYIMPAN HASIL EVALUASI
    # ======================================

    hasil_path = os.path.join(
        args.out,
        "hasil_evaluasi.csv"
    )

    hasil_df.to_csv(
        hasil_path,
        index=False
    )

    print("\n====================================")
    print("TRAINING SELESAI")
    print("====================================")

    print("\nModel tersimpan:")
    print(f"- {args.out}/model_dt.joblib")
    print(f"- {args.out}/model_svm.joblib")
    print(f"- {model_path}")

    print(f"\nHasil evaluasi: {hasil_path}")


if __name__ == "__main__":
    main()
