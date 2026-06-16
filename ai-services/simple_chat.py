from fastapi import FastAPI, Request
import requests
import os
import json

app = FastAPI()

@app.post("/chat")
async def chat(request: Request):
    data = await request.json()
    message = data.get('message', '')
    # Echo back - you can replace with DeepSeek later
    return {"answer": f"You said: {message}", "sources": []}

@app.get("/health")
async def health():
    return {"status": "ok", "port": 8002}
