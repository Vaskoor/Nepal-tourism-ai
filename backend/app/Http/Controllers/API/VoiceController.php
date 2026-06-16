<?php
namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class VoiceController extends Controller
{
    public function transcribe(Request $request)
    {
        $request->validate(['audio' => 'required|file']);
        $file = $request->file('audio');
        $response = Http::attach('file', file_get_contents($file->path()), 'audio.webm')
            ->post(config('services.ai_service.whisper_url', 'http://localhost:8005') . '/transcribe');
        return response()->json($response->json());
    }
}
