from transformers import pipeline
sentiment_pipeline = pipeline("sentiment-analysis", model="nlptown/bert-base-multilingual-uncased-sentiment")

def analyze_sentiment(text: str) -> float:
    result = sentiment_pipeline(text[:512])[0]
    # Convert star rating (1-5) to -1..1
    rating = int(result['label'][0])
    return (rating - 3) / 2  # 1-> -1, 3->0, 5->1
