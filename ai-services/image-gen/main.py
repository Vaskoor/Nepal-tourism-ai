from fastapi import FastAPI, HTTPException
from pydantic import BaseModel
import openai
import os
import requests
import base64

app = FastAPI()
openai.api_key = os.getenv("OPENAI_API_KEY")

class ImageRequest(BaseModel):
    prompt: str

@app.post("/generate")
async def generate_image(req: ImageRequest):
    # Use DALL-E 3
    try:
        response = openai.Image.create(
            model="dall-e-3",
            prompt=f"Nepal tourism: {req.prompt}",
            size="1024x1024",
            quality="standard",
            n=1,
        )
        return {"url": response.data[0].url}
    except Exception as e:
        # Fallback to local Stable Diffusion (if available)
        # In production, you'd call a self-hosted Stable Diffusion API
        raise HTTPException(status_code=500, detail=str(e))

@app.post("/generate-local")
async def generate_local(req: ImageRequest):
    # Call local Stable Diffusion (e.g., via diffusers)
    # This is a placeholder – you'd run a separate model server
    return {"url": "https://example.com/generated.png"}
