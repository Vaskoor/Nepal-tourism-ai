#!/bin/bash
cd "$(dirname "$0")/.."
export $(grep -v '^#' .env.chatbot | xargs)
cd ai-services
pip install -r requirements.txt
uvicorn chat.main:app --host 0.0.0.0 --port 8000 --reload &
cd ../backend
php artisan migrate
php artisan queue:work &
echo "✅ Chatbot running"
wait
