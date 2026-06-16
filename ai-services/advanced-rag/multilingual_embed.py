from sentence_transformers import SentenceTransformer
import numpy as np

# Multilingual model (supports 50+ languages)
model = SentenceTransformer('paraphrase-multilingual-MiniLM-L12-v2')

def embed_text(text: str) -> list:
    return model.encode(text).tolist()

# For batch processing
def embed_batch(texts: list) -> list:
    return model.encode(texts).tolist()
