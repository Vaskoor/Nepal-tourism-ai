from fastapi import FastAPI, HTTPException
from pydantic import BaseModel
from typing import List, Optional
import os, json, requests
from icalendar import Calendar, Event
from datetime import datetime, timedelta
from reportlab.lib.pagesizes import letter
from reportlab.pdfgen import canvas
import io
from fastapi.responses import Response

app = FastAPI()

class ItineraryRequest(BaseModel):
    days: int
    budget: str
    travel_style: str
    interests: List[str]
    season: str
    group_size: int
    destination: str

def call_llm(prompt):
    api_key = os.getenv("DEEPSEEK_API_KEY")
    resp = requests.post("https://api.deepseek.com/v1/chat/completions",
        headers={"Authorization": f"Bearer {api_key}"},
        json={"model": "deepseek-chat", "messages": [{"role": "user", "content": prompt}]})
    return resp.json()["choices"][0]["message"]["content"]

@app.post("/generate-itinerary")
async def generate(req: ItineraryRequest):
    prompt = f"""Generate a {req.days}-day itinerary for {req.destination}, Nepal.
Budget: {req.budget}, Style: {req.travel_style}, Interests: {', '.join(req.interests)}.
Return as JSON with fields: days (array of objects with morning, afternoon, evening), total_cost_estimate (float), tips (array)."""
    text = call_llm(prompt)
    # Extract JSON from LLM response (simplified)
    json_start = text.find('{')
    json_end = text.rfind('}') + 1
    itinerary = json.loads(text[json_start:json_end])
    return itinerary

@app.post("/export-pdf")
async def export_pdf(itinerary: dict):
    buffer = io.BytesIO()
    c = canvas.Canvas(buffer, pagesize=letter)
    c.drawString(100, 750, "Your Nepal Itinerary")
    y = 700
    for day in itinerary.get('days', []):
        c.drawString(100, y, f"Day {day.get('day', '')}: {day.get('morning', '')}")
        y -= 20
        c.drawString(120, y, f"Afternoon: {day.get('afternoon', '')}")
        y -= 20
        c.drawString(120, y, f"Evening: {day.get('evening', '')}")
        y -= 30
        if y < 100:
            c.showPage()
            y = 750
    c.save()
    buffer.seek(0)
    return Response(content=buffer.getvalue(), media_type='application/pdf', headers={"Content-Disposition": "attachment; filename=itinerary.pdf"})

@app.post("/export-ical")
async def export_ical(itinerary: dict):
    cal = Calendar()
    for day in itinerary.get('days', []):
        event = Event()
        event.add('summary', day.get('morning', ''))
        start = datetime.now() + timedelta(days=day.get('day', 1)-1)
        event.add('dtstart', start)
        event.add('dtend', start + timedelta(hours=8))
        cal.add_component(event)
    return Response(content=cal.to_ical(), media_type='text/calendar', headers={"Content-Disposition": "attachment; filename=itinerary.ics"})
