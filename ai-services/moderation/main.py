from fastapi import FastAPI
from pydantic import BaseModel
import re

app = FastAPI(title="Moderation")

class ReviewRequest(BaseModel):
    text: str

class ModerationResponse(BaseModel):
    flagged: bool
    reason: str

@app.post("/moderate", response_model=ModerationResponse)
async def moderate(req: ReviewRequest):
    # Simple profanity filter (extendable)
    bad_words = ['spam', 'offensive', 'hate']
    for word in bad_words:
        if word in req.text.lower():
            return ModerationResponse(flagged=True, reason=f"Contains '{word}'")
    return ModerationResponse(flagged=False, reason="")
