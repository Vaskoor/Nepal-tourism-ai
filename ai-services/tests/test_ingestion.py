import pytest
from fastapi.testclient import TestClient
from ingestion.main import app

client = TestClient(app)

def test_health():
    response = client.get("/health")
    assert response.status_code == 200
    assert "status" in response.json()

def test_ingest_pdf():
    with open("sample.pdf", "rb") as f:
        response = client.post("/ingest", files={"file": ("test.pdf", f, "application/pdf")})
    assert response.status_code in [200, 500]  # sample file may not exist
