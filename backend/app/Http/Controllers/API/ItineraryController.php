<?php
namespace App\Http\Controllers\API;
use IlluminateSupportFacadesHttp;use App\Http\Controllers\Controller;
use App\Models\Itinerary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ItineraryController extends Controller
{
    public function generate(Request $request)
    {
        $request->validate([
            'days' => 'required|integer',
            'budget' => 'string',
            'travel_style' => 'string',
            'interests' => 'array',
            'season' => 'string',
            'group_size' => 'integer',
            'destination' => 'string',
        ]);
        $aiUrl = config('services.ai_service.itinerary_url', 'http://localhost:8002');
        $response = Http::post($aiUrl . '/generate-itinerary', $request->all());
        if (!$response->successful()) {
            return response()->json(['error' => 'Failed'], 500);
        }
        $itinerary = $response->json();
        if ($request->user()) {
            Itinerary::create([
                'user_id' => $request->user()->id,
                'days' => $request->days,
                'preferences' => json_encode($request->except('days')),
                'generated_plan' => json_encode($itinerary),
            ]);
        }
        return response()->json($itinerary);
    }

    public function exportPdf(Request $request)
    {
        $aiUrl = config('services.ai_service.itinerary_url');
        $response = Http::post($aiUrl . '/export-pdf', $request->all());
        return response($response->body(), 200)->header('Content-Type', 'application/pdf');
    }

    public function exportIcal(Request $request)
    {
        $aiUrl = config('services.ai_service.itinerary_url');
        $response = Http::post($aiUrl . '/export-ical', $request->all());
        return response($response->body(), 200)->header('Content-Type', 'text/calendar');
    }
    public function generateImage(Request $request)
    {
        $request->validate(['prompt' => 'required|string']);
        $aiUrl = config('services.ai_service.image_url', 'http://localhost:8008');
        $response = Http::post($aiUrl . '/generate', ['prompt' => $request->prompt]);
        return response()->json($response->json());
    }
    public function generateImage(Request $request)
    {
        $request->validate(['prompt' => 'required|string']);
        $aiUrl = config('services.ai_service.image_url', 'http://localhost:8008');
        $response = Http::post($aiUrl . '/generate', ['prompt' => $request->prompt]);
        return response()->json($response->json());
    }
}
