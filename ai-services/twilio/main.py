from fastapi import FastAPI, Request, Response
from twilio.twiml.voice_response import VoiceResponse
from twilio.rest import Client
import os
import requests

app = FastAPI()
twilio_client = Client(os.getenv("TWILIO_ACCOUNT_SID"), os.getenv("TWILIO_AUTH_TOKEN"))

@app.post("/voice")
async def handle_incoming_call(request: Request):
    form = await request.form()
    caller = form.get('From')
    response = VoiceResponse()
    # Gather speech input
    gather = response.gather(input='speech', timeout=3, speechTimeout='auto', action='/voice/transcribe')
    gather.say("Welcome to Nepal Tourism AI. What would you like to know?")
    return Response(content=str(response), media_type="application/xml")

@app.post("/voice/transcribe")
async def transcribe_and_respond(request: Request):
    form = await request.form()
    speech_result = form.get('SpeechResult')
    if not speech_result:
        return Response(content="<Response><Say>Sorry, I didn't catch that.</Say></Response>", media_type="application/xml")
    # Call your chat API
    chat_response = requests.post("http://chatbot:8000/chat", json={"message": speech_result})
    answer = chat_response.json().get("answer", "I couldn't answer that.")
    response = VoiceResponse()
    response.say(answer, voice='Polly.Joanna')
    # Allow follow-up
    gather = response.gather(input='speech', timeout=3, action='/voice/transcribe')
    gather.say("Anything else?")
    return Response(content=str(response), media_type="application/xml")

# Twilio webhook endpoint for SMS (optional)
@app.post("/sms")
async def handle_sms(request: Request):
    form = await request.form()
    body = form.get('Body')
    chat_response = requests.post("http://chatbot:8000/chat", json={"message": body})
    answer = chat_response.json().get("answer", "Sorry, no answer.")
    twilio_client.messages.create(
        body=answer[:1600],
        from_=os.getenv("TWILIO_PHONE_NUMBER"),
        to=form.get('From')
    )
    return Response(content="", media_type="application/xml")
