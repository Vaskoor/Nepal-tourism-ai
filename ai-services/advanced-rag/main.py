from fastapi import FastAPI, HTTPException
from pydantic import BaseModel
from typing import List, Optional
import chromadb
from chromadb.config import Settings
from sentence_transformers import SentenceTransformer, CrossEncoder
import numpy as np
import os
import json
import requests

app = FastAPI()

# Initialize ChromaDB
chroma_client = chromadb.Client(Settings(persist_directory="./chroma_db", anonymized_telemetry=False))
collection = chroma_client.get_or_create_collection("tourism_knowledge")

# Embedding model (multilingual)
embedder = SentenceTransformer('paraphrase-multilingual-MiniLM-L12-v2')
# Cross-encoder reranker (small, fast)
reranker = CrossEncoder('cross-encoder/ms-marco-MiniLM-L-6-v2')

# HyDE: generate hypothetical document
def generate_hypothetical(query: str) -> str:
    """Call LLM to generate a hypothetical answer, then use that for retrieval."""
    api_key = os.getenv("DEEPSEEK_API_KEY")
    prompt = f"Given the question: '{query}', write a hypothetical paragraph that would answer it. Be detailed."
    resp = requests.post("https://api.deepseek.com/v1/chat/completions",
        headers={"Authorization": f"Bearer {api_key}"},
        json={"model": "deepseek-chat", "messages": [{"role": "user", "content": prompt}]})
    return resp.json()["choices"][0]["message"]["content"]

class AdvancedRAGRequest(BaseModel):
    query: str
    use_hyde: bool = True
    top_k: int = 10
    rerank_top_k: int = 5

class AdvancedRAGResponse(BaseModel):
    documents: List[dict]
    expanded_query: Optional[str]

@app.post("/advanced-rag", response_model=AdvancedRAGResponse)
async def advanced_rag(req: AdvancedRAGRequest):
    # Step 1: HyDE – generate hypothetical document
    if req.use_hyde:
        hypothetical = generate_hypothetical(req.query)
        search_query = hypothetical
    else:
        search_query = req.query

    # Step 2: Embed and retrieve top_k * 2 candidates
    emb = embedder.encode(search_query).tolist()
    results = collection.query(query_embeddings=[emb], n_results=req.top_k * 2)
    
    docs = []
    if results['documents'] and results['documents'][0]:
        for i, doc in enumerate(results['documents'][0]):
            meta = results['metadatas'][0][i] if results['metadatas'] else {}
            docs.append({
                "text": doc,
                "source": meta.get("source_file") or meta.get("source_url", "unknown"),
                "metadata": meta
            })
    
    # Step 3: Cross-encoder reranking
    pairs = [(req.query, doc['text']) for doc in docs]
    scores = reranker.predict(pairs)
    for doc, score in zip(docs, scores):
        doc['relevance_score'] = float(score)
    docs.sort(key=lambda x: x['relevance_score'], reverse=True)
    docs = docs[:req.rerank_top_k]
    
    return AdvancedRAGResponse(documents=docs, expanded_query=hypothetical if req.use_hyde else None)

@app.get("/health")
async def health():
    return {"status": "ok", "vectors": collection.count()}
