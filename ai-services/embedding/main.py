from fastapi import FastAPI, HTTPException
from pydantic import BaseModel
from sentence_transformers import SentenceTransformer
import numpy as np
import os

app = FastAPI(title="Embedding Service")
model = SentenceTransformer('all-MiniLM-L6-v2')

class EmbedRequest(BaseModel):
    text: str

class EmbedResponse(BaseModel):
    embedding: list

@app.post("/embed", response_model=EmbedResponse)
async def embed(req: EmbedRequest):
    embedding = model.encode(req.text).tolist()
    return EmbedResponse(embedding=embedding)

@app.get("/health")
async def health():
    return {"status": "ok"}
