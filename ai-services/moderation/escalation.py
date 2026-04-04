# Escalation engine for the moderation service: multilingual keyword
# triage with a confidence ladder and human-handoff queue.

import re

RULES = [
    (re.compile(r"(kill|harm|threat|suicide)", re.I), "crisis", 0.95),
    (re.compile(r"(hate|scam|fraud|blackmail)", re.I), "abuse", 0.9),
    (re.compile(r"(हत्या|धम्की|आत्महत्या)"), "crisis", 0.9),
    (re.compile(r"(घृणा|ठगी|फ्रड)"), "abuse", 0.85),
    (re.compile(r"(naked|porn|escort)", re.I), "adult", 0.9),
]


def triage(text):
    # Return (category, confidence, escalate: bool).
    worst = ("clean", 0.0, False)
    for pattern, category, confidence in RULES:
        if pattern.search(text or ""):
            if confidence > worst[1]:
                escalate = category in ("crisis", "abuse")
                worst = (category, confidence, escalate)
    return worst


def handoff_queue(items):
    # items: [{text, ...}] -> only the ones a human must read, worst first.
    queue = []
    for item in items:
        category, confidence, escalate = triage(item.get("text", ""))
        if escalate:
            queue.append({**item, "category": category, "confidence": confidence})
    queue.sort(key=lambda q: -q["confidence"])
    return queue


def sla_minutes(category):
    return {"crisis": 5, "abuse": 60, "adult": 240}.get(category, 1440)
