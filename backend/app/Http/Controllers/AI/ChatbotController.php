<?php
namespace App\Http\Controllers\AI;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
class ChatbotController extends Controller
{
    public function chat(Request $request)
    {
        $message = $request->input('message');
        try {
            $response = Http::timeout(30)->post('http://localhost:8001/chat', ['message' => $message]);
            return response()->json($response->json());
        } catch (\Exception $e) {
            return response()->json(['error' => 'Chat service unavailable'], 500);
        }
    }
}
