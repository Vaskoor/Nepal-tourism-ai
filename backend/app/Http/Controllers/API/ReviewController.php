<?php
namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\TourAsset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'asset_id' => 'required|exists:tour_assets,id',
            'rating' => 'required|integer|between:1,5',
            'comment' => 'required|string',
            'photo' => 'nullable|image|max:2048',
        ]);
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('review_photos', 'public');
        }
        // AI sentiment analysis
        $sentiment = 0;
        $aiUrl = config('services.ai_service.moderation_url', 'http://localhost:8007');
        try {
            $response = Http::post($aiUrl . '/sentiment', ['text' => $request->comment]);
            $sentiment = $response->json()['score'];
        } catch (\Exception $e) {}
        $review = Review::create([
            'user_id' => $request->user()->id,
            'tour_asset_id' => $request->asset_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
            'photo_path' => $photoPath,
            'sentiment_score' => $sentiment,
            'verified' => $request->user()->hasVerifiedEmail(), // or business can verify
        ]);
        // Update asset rating average
        $asset = TourAsset::find($request->asset_id);
        $avg = Review::where('tour_asset_id', $asset->id)->avg('rating');
        $asset->rating_avg = round($avg, 1);
        $asset->rating_count = Review::where('tour_asset_id', $asset->id)->count();
        $asset->save();
        return response()->json($review, 201);
    }
}
