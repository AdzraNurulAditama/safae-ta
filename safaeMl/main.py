import os
from contextlib import asynccontextmanager
from types import SimpleNamespace

import joblib
import pandas as pd
from fastapi import FastAPI, HTTPException
from pydantic import BaseModel, Field
from sqlalchemy import text

import predict_batch as pb

MODEL_PATH = os.getenv("SAFAE_MODEL", "models/model.joblib")
ENV_PATH = os.getenv("SAFAE_ENV")          # path .env Laravel (atau pakai SAFAE_DB_URL)
DB_URL = os.getenv("SAFAE_DB_URL")
DURASI_BAGI = float(os.getenv("SAFAE_DURASI_BAGI", "1"))   # 60 kalau duration di DB dalam detik

state = {}


@asynccontextmanager
async def lifespan(app: FastAPI):
    # dijalankan sekali saat service start: model di-load ke memori dan dipakai ulang tiap request.
    # Setelah retrain (train_model.py), service ini HARUS di-restart supaya memakai model baru.
    if not (ENV_PATH or DB_URL):
        raise RuntimeError("Isi SAFAE_ENV (path .env Laravel) atau SAFAE_DB_URL sebelum menjalankan service.")
    state["bundle"] = joblib.load(MODEL_PATH)
    state["engine"] = pb.make_engine(SimpleNamespace(env=ENV_PATH, db_url=DB_URL))
    yield
    state["engine"].dispose()


app = FastAPI(title="Safae Recommendation API", lifespan=lifespan)


class RecommendRequest(BaseModel):
    user_id: int
    top_n: int = Field(1000, ge=1, le=5000)


def pilih_strategi(engine, user_id: int):
    """Tentukan kondisi pengguna: 'model' | 'jurusan' | 'onboarding'. None kalau user tidak ada.
    'Punya riwayat' = ada di reading_histories ATAU reading_progress (sama dengan definisi di predict_batch.py).
    Aturan keputusannya ada di pb.tentukan_strategi supaya mode batch dan API selalu konsisten."""
    with engine.connect() as conn:
        user = conn.execute(
            text("SELECT jurusan, semester FROM users WHERE id = :uid"),
            {"uid": user_id},
        ).mappings().first()
        if user is None:
            return None
        punya_riwayat = conn.execute(
            text("""SELECT 1 FROM reading_histories WHERE user_id = :uid
                    UNION
                    SELECT 1 FROM reading_progress WHERE user_id = :uid
                    LIMIT 1"""),
            {"uid": user_id},
        ).first() is not None

    semester = pd.to_numeric(user["semester"], errors="coerce")
    return pb.tentukan_strategi(user["jurusan"], semester, punya_riwayat)


@app.post("/recommend")
def recommend(req: RecommendRequest):
    """Hitung ulang rekomendasi satu pengguna dan simpan ke book_recommendations.
    Strategi mengikuti kondisi pengguna:
      model      -> punya riwayat baca            : skor model ML
      jurusan    -> profil lengkap, tanpa riwayat : populer di antara pengguna sejurusan
      onboarding -> profil kosong, tanpa riwayat  : tidak ada yang disimpan (Laravel mengarahkan ke /onboarding)
    Dibuat `def` (bukan `async def`) supaya FastAPI menjalankannya di threadpool dan tidak memblokir service."""
    try:
        strategi = pilih_strategi(state["engine"], req.user_id)
        if strategi is None:
            raise HTTPException(status_code=404, detail=f"user_id {req.user_id} tidak ditemukan")

        if strategi == "onboarding":
            return {"status": "ok", "user_id": req.user_id,
                    "strategi": "onboarding", "jumlah_rekomendasi": 0}

        if strategi == "jurusan":
            jumlah = pb.refresh_pengguna_jurusan(
                state["engine"], req.user_id,
                top_n=req.top_n, durasi_bagi=DURASI_BAGI,
            )
        else:  # "model"
            jumlah = pb.refresh_pengguna(
                state["engine"], state["bundle"], req.user_id,
                top_n=req.top_n, durasi_bagi=DURASI_BAGI,
            )
    except HTTPException:
        raise
    except Exception as ex:
        raise HTTPException(status_code=500, detail=f"Gagal menghitung rekomendasi: {ex}")

    if jumlah is None:
        raise HTTPException(status_code=404, detail=f"user_id {req.user_id} tidak ditemukan")
    return {"status": "ok", "user_id": req.user_id,
            "strategi": strategi, "jumlah_rekomendasi": jumlah}


@app.get("/health")
def health():
    b = state.get("bundle", {})
    return {"status": "ok", "model": b.get("model_name"), "dilatih_pada": b.get("dilatih_pada")}