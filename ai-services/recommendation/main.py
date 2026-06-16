from fastapi import FastAPI, HTTPException
from pydantic import BaseModel
from typing import List, Optional
import numpy as np
import asyncpg
import os

app = FastAPI(title="Recommendation Service")

class RecRequest(BaseModel):
    user_id: Optional[int]
    query: str
    lat: Optional[float]
    lng: Optional[float]
    limit: int = 20

class RecResponse(BaseModel):
    items: List[dict]

@app.post("/recommend", response_model=RecResponse)
async def recommend(req: RecRequest):
    # Placeholder – actual logic uses pgvector and hybrid search
    # In production, this would call the database directly
    return RecResponse(items=[])

@app.get("/health")
async def health():
    return {"status": "ok"}
