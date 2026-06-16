from fastapi import FastAPI
from pydantic import BaseModel
from typing import List
import random

app = FastAPI(title="Ad Service")

class AdRequest(BaseModel):
    query: str
    category: str
    limit: int = 3

class AdResponse(BaseModel):
    ads: List[dict]

@app.post("/get-ads", response_model=AdResponse)
async def get_ads(req: AdRequest):
    # Simulate ad selection – in production, query from DB
    ads = []
    for i in range(req.limit):
        ads.append({
            "id": i+1,
            "business_name": f"Sponsored Business {i+1}",
            "score": random.random()
        })
    return AdResponse(ads=ads)

@app.get("/health")
async def health():
    return {"status": "ok"}
