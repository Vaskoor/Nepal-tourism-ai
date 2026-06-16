<?php
namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use Twilio\TwiML\VoiceResponse;
use Illuminate\Http\Request;

class TwilioController extends Controller
{
    public function voice(Request $request)
    {
        // Proxy to Python service or handle directly
        $response = new VoiceResponse();
        $response->say("Welcome to Nepal Tourism AI. Please speak your question.");
        return response($response->asXML(), 200)->header('Content-Type', 'text/xml');
    }
}
