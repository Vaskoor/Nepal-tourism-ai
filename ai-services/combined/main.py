import sys
import os
sys.path.insert(0, os.path.dirname(os.path.dirname(os.path.abspath(__file__))))
from fastapi import FastAPI
from chat import main as chat_app
from ingestion import main as ingestion_app

app = FastAPI(title="Nepal Tourism AI - Combined")

app.mount("/chat", chat_app.app)
app.mount("/ingest", ingestion_app.app)

@app.get("/health")
async def health():
    return {"status": "ok", "services": "chat+ingestion"}
