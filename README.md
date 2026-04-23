# Nepal Tourism AI

AI services and a Laravel backend for tourism in Nepal: itineraries, chat,
RAG over destination content, image generation, moderation, multilingual
embeddings, lead scoring and Twilio integration.

## AI services

- `chat`, `simple_chat`, `advanced-rag` — retrieval-backed conversations
- `itinerary` — multi-day plan generation
- `recommendation`, `lead-scoring`, `advertisement`
- `moderation` — content triage with sentiment
- `whisper` — audio transcription; `image-gen` — visuals
- `multilingual_embed` — Nepali/English embeddings

## Moderation escalation (this release)

- **Escalation engine** (`ai-services/moderation/escalation.py`) —
  multilingual (English and Nepali) keyword triage with a confidence ladder,
  a human-handoff queue sorted by confidence, and per-category SLA minutes
- Tests for English, Nepali and clean-passage cases

## Running

```bash
pip install -r ai-services/requirements.txt
python ai-services/moderation/main.py
```

## Tests

```bash
python -m pytest ai-services/tests -q
```

## License

MIT — see [LICENSE](LICENSE).
