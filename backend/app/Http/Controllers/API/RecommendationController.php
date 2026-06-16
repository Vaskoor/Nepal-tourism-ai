<?php
namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TourAsset;
class RecommendationController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->input('type');
        $limit = $request->input('limit', 10);
        $assets = TourAsset::where('asset_type', $type)->limit($limit)->get();
        return response()->json($assets);
    }
}
