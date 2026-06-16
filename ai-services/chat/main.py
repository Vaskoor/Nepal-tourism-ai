import os, json, requests, chromadb, logging
from fastapi import FastAPI, HTTPException
from pydantic import BaseModel
from typing import List, Optional
from sentence_transformers import SentenceTransformer
from chromadb.config import Settings

app = FastAPI()
CHROMA_PATH = os.getenv("CHROMA_PERSIST_DIR", "./chroma_db")
chroma_client = chromadb.Client(Settings(persist_directory=CHROMA_PATH, anonymized_telemetry=False))
try:
    collection = chroma_client.get_collection("tourism_knowledge")
except:
    collection = chroma_client.create_collection("tourism_knowledge")

embedder = SentenceTransformer('all-MiniLM-L6-v2')
DEEPSEEK_API_KEY = os.getenv("DEEPSEEK_API_KEY", "")

class ChatRequest(BaseModel):
    message: str
    session_id: Optional[str] = None

class ChatResponse(BaseModel):
    answer: str
    sources: List[dict] = []

def query_chroma(query: str, top_k: int = 5):
    if collection.count() == 0:
        return []
    emb = embedder.encode(query).tolist()
    results = collection.query(query_embeddings=[emb], n_results=top_k)
    docs = []
    if results['documents'] and results['documents'][0]:
        for i, doc in enumerate(results['documents'][0]):
            meta = results['metadatas'][0][i] if results['metadatas'] else {}
            docs.append({"text": doc, "source": meta.get("source_file") or meta.get("source_url", "unknown")})
    return docs

@app.post("/chat", response_model=ChatResponse)
async def chat(req: ChatRequest):
    docs = query_chroma(req.message)
    context = "\n".join([f"- {d['source']}: {d['text'][:300]}" for d in docs])
    if not context:
        context = "(No knowledge base loaded yet – answer from general knowledge.)"
    prompt = f"You are a Nepal tourism expert. Context:\n{context}\n\nQuestion: {req.message}\nAnswer concisely."
    if not DEEPSEEK_API_KEY:
        answer = "DeepSeek API key missing. Please set DEEPSEEK_API_KEY in .env"
    else:
        try:
            resp = requests.post(
                "https://api.deepseek.com/v1/chat/completions",
                headers={"Authorization": f"Bearer {DEEPSEEK_API_KEY}", "Content-Type": "application/json"},
                json={"model": "deepseek-chat", "messages": [{"role": "user", "content": prompt}]},
                timeout=30
            )
            if resp.status_code == 200:
                answer = resp.json()["choices"][0]["message"]["content"]
            else:
                answer = f"API error: {resp.status_code}"
        except Exception as e:
            answer = f"Request error: {str(e)}"
    return ChatResponse(answer=answer, sources=docs)

@app.get("/health")
async def health():
    return {"status": "ok", "vectors": collection.count(), "key": bool(DEEPSEEK_API_KEY)}
