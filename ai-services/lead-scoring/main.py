from fastapi import FastAPI
from pydantic import BaseModel
from typing import List

app = FastAPI(title="Lead Scoring")

class LeadRequest(BaseModel):
    leads: List[dict]

class LeadScoreResponse(BaseModel):
    scored_leads: List[dict]

@app.post("/score", response_model=LeadScoreResponse)
async def score_leads(req: LeadRequest):
    scored = []
    for lead in req.leads:
        score = 0.0
        if lead.get('budget', 0) > 5000:
            score += 0.4
        if lead.get('group_size', 1) > 2:
            score += 0.2
        if lead.get('travel_start'):
            score += 0.2
        scored.append({**lead, "score": score})
    return LeadScoreResponse(scored_leads=scored)
