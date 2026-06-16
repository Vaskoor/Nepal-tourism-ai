<?php
namespace App\Http\Controllers\API;
use IlluminateSupportFacadesHttp;use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\RecommendationEngine;
use App\Services\AdAuctionService;

class ExternalApiController extends Controller
{
    protected $recommendationEngine;
    protected $adAuction;
    public function __construct(RecommendationEngine $rec, AdAuctionService $ad)
    {
        $this->recommendationEngine = $rec;
        $this->adAuction = $ad;
    }
    public function recommendations(Request $request)
    {
        $request->validate([
            'lat' => 'nullable|numeric',
            'lng' => 'nullable|numeric',
            'type' => 'nullable|string',
            'limit' => 'integer|min=1|max=50',
        ]);
        $recs = $this->recommendationEngine->getRecommendations($request->input('q', ''), null, $request->lat, $request->lng, $request->limit ?? 20);
        if ($request->type) {
            $recs = $recs->where('asset_type', $request->type);
        }
        // Log usage
        $apiKey = $request->attributes->get('api_key');
        $apiKey->increment('requests_used');
        // $apiKey->reset_at handling (could be done by command)
        return response()->json($recs->values());
    }
    public function chat(Request $request)
    {
        // Proxy to internal chat service with API key context
        // Similar to chatbot endpoint but without session (stateless)
        $response = Http::post(config('services.ai_service.chat_url') . '/chat', [
            'message' => $request->input('message'),
        ]);
        return response()->json($response->json());
    }
}
