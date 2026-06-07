from fastapi import FastAPI, HTTPException
from pydantic import BaseModel
import joblib
import pandas as pd
import logging

# Inisialisasi API dan Logging
app = FastAPI(title="Logistik Bencana ML API")
logging.basicConfig(level=logging.INFO)

# Load model secara global saat startup agar tidak membebani setiap request
try:
    model = joblib.load('urgency_model.joblib')
except FileNotFoundError:
    logging.error("Model urgency_model.joblib tidak ditemukan. Pastikan Tahap 2 sudah dieksekusi.")

class DemandRequest(BaseModel):
    rasio_korban: float
    skala_permintaan: int
    kategori_encoded: int

@app.post("/predict-urgency")
def predict(data: DemandRequest):
    try:
        # Konversi payload menjadi DataFrame satu baris
        df = pd.DataFrame([data.dict()])
        
        # Eksekusi prediksi
        prediction = model.predict(df)[0]
        
        # Pemetaan label (0: Rendah, 1: Sedang, 2: Tinggi)
        label_map = {0: 'Rendah', 1: 'Sedang', 2: 'Tinggi'}
        
        return {"urgensi": label_map[prediction]}
    except Exception as e:
        raise HTTPException(status_code=500, detail=str(e))

# Cara menjalankan di terminal:
# uvicorn app:app --host 0.0.0.0 --port 8000