#!/bin/bash
cd "$(dirname "$0")" || exit
echo "🚀 Starting Nepal Tourism AI Platform..."

source venv/bin/activate

export DEEPSEEK_API_KEY=$(grep DEEPSEEK_API_KEY .env 2>/dev/null | cut -d '=' -f2 || echo "")
export PYTHONPATH=$(pwd)/ai-services:$PYTHONPATH

cd ai-services
uvicorn combined.main:app --host 127.0.0.1 --port 8001 --reload &
PYTHON_PID=$!
cd ..

cd backend
php artisan serve --host=127.0.0.1 --port=8000 &
LARAVEL_PID=$!
cd ..

cd frontend
npm run dev &
NEXTJS_PID=$!
cd ..

echo "✅ All services started"
echo "Frontend: http://localhost:3000"
echo "Backend API: http://localhost:8000/api"
echo "Python AI: http://localhost:8001"
echo "Press Ctrl+C to stop"

trap 'kill $PYTHON_PID $LARAVEL_PID $NEXTJS_PID 2>/dev/null; exit' INT
wait
