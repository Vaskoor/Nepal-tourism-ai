import os, uuid, io, re, json
from fastapi import FastAPI, UploadFile, File, Form
from fastapi.responses import JSONResponse
import chromadb
from chromadb.config import Settings
from sentence_transformers import SentenceTransformer
import PyPDF2
import docx
from PIL import Image
import pytesseract
import openpyxl
import csv

app = FastAPI()
CHROMA_PATH = os.getenv("CHROMA_PERSIST_DIR", "./chroma_db")
chroma_client = chromadb.Client(Settings(persist_directory=CHROMA_PATH, anonymized_telemetry=False))
try:
    collection = chroma_client.get_collection("tourism_knowledge")
except:
    collection = chroma_client.create_collection("tourism_knowledge")

embedder = SentenceTransformer('all-MiniLM-L6-v2')
CHUNK_SIZE = 500
CHUNK_OVERLAP = 50

def chunk_text(text: str):
    sentences = re.split(r'(?<=[.!?])\s+', text)
    chunks, current, cur_len = [], [], 0
    for sent in sentences:
        slen = len(sent)
        if cur_len + slen > CHUNK_SIZE and current:
            chunks.append(' '.join(current))
            overlap, olen = [], 0
            for s in reversed(current):
                if olen + len(s) <= CHUNK_OVERLAP:
                    overlap.insert(0, s)
                    olen += len(s)
                else:
                    break
            current, cur_len = overlap, olen
        current.append(sent)
        cur_len += slen
    if current:
        chunks.append(' '.join(current))
    return chunks

def extract_text(file_bytes, ext):
    if ext == 'pdf':
        reader = PyPDF2.PdfReader(io.BytesIO(file_bytes))
        return "\n".join([p.extract_text() for p in reader.pages if p.extract_text()])
    elif ext in ['docx','doc']:
        doc = docx.Document(io.BytesIO(file_bytes))
        return "\n".join([p.text for p in doc.paragraphs])
    elif ext == 'csv':
        content = file_bytes.decode('utf-8')
        reader = csv.reader(io.StringIO(content))
        return "\n".join([" ".join(row) for row in reader])
    elif ext in ['xlsx','xls']:
        wb = openpyxl.load_workbook(io.BytesIO(file_bytes))
        text = ""
        for sheet in wb:
            for row in sheet.iter_rows(values_only=True):
                text += " ".join(str(c) for c in row if c) + "\n"
        return text
    elif ext == 'txt':
        return file_bytes.decode('utf-8')
    elif ext in ['jpg','jpeg','png','tiff']:
        img = Image.open(io.BytesIO(file_bytes))
        return pytesseract.image_to_string(img)
    else:
        return ""

@app.post("/ingest")
async def ingest(file: UploadFile = File(...), metadata: str = Form("{}")):
    ext = file.filename.split('.')[-1].lower()
    raw = await file.read()
    text = extract_text(raw, ext)
    if not text:
        return JSONResponse({"error": "Could not extract text"}, 400)
    chunks = chunk_text(text)
    ids, embeddings, docs, metas = [], [], [], []
    base = json.loads(metadata)
    for i, chunk in enumerate(chunks):
        cid = f"{uuid.uuid4()}_{i}"
        emb = embedder.encode(chunk).tolist()
        ids.append(cid)
        embeddings.append(emb)
        docs.append(chunk)
        meta = base.copy()
        meta.update({"source_file": file.filename, "chunk_index": i})
        metas.append(meta)
    collection.add(ids=ids, embeddings=embeddings, documents=docs, metadatas=metas)
    return JSONResponse({"message": f"Ingested {len(chunks)} chunks", "chunk_count": len(chunks)})

@app.get("/health")
async def health():
    return {"status": "ok", "vectors": collection.count()}
