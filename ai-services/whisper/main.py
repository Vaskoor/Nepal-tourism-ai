from fastapi import FastAPI, UploadFile, File
import openai
import os

app = FastAPI()
openai.api_key = os.getenv("OPENAI_API_KEY")

@app.post("/transcribe")
async def transcribe(file: UploadFile = File(...)):
    # OpenAI Whisper API
    audio = await file.read()
    # Save temporarily
    with open("/tmp/audio.webm", "wb") as f:
        f.write(audio)
    with open("/tmp/audio.webm", "rb") as f:
        transcript = openai.Audio.transcribe("whisper-1", f)
    return {"text": transcript.text}
