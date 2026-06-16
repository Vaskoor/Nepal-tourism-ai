import os, sys
sys.path.append(os.path.dirname(os.path.dirname(os.path.abspath(__file__))))
from fastapi import FastAPI
from chat import main as chat
from ingestion import main as ingestion

app = FastAPI(title="Nepal Tourism AI - Chat+Ingestion")
app.include_router(chat.app, prefix="/chat", tags=["chat"])
app.include_router(ingestion.app, prefix="/ingest", tags=["ingestion"])

@app.get("/health")
async def health():
    return {"status": "ok", "services": "chat+ingestion"}
