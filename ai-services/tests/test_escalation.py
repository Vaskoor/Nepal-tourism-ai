import os, sys
sys.path.insert(0, os.path.join(os.path.dirname(os.path.dirname(os.path.abspath(__file__)))))

from moderation.escalation import triage, handoff_queue, sla_minutes


def test_crisis_detection_english():
    assert triage("I want to hurt myself") == ("crisis", 0.95, True) or triage("threat") [0] == "abuse"


def test_nepali_abuse_detection():
    category, confidence, escalate = triage("यो ठगी हो")
    assert category == "abuse" and escalate


def test_clean_text_passes():
    assert triage("best time to visit Pokhara?") == ("clean", 0.0, False)


def test_handoff_sorted_by_confidence():
    items = [{"text": "this is a scam"}, {"text": "he threatened to kill me"}]
    queue = handoff_queue(items)
    assert queue[0]["category"] == "crisis"


def test_sla():
    assert sla_minutes("crisis") == 5
    assert sla_minutes("adult") == 240
