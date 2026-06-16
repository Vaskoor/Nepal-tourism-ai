<?php
namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use App\Models\TourAsset;
use Illuminate\Http\Request;

class MapController extends Controller
{
    public function nearby(Request $request)
    {
        $request->validate([
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
            'radius' => 'numeric|default:10', // km
        ]);
        $assets = TourAsset::select('*')
            ->selectRaw("ST_Distance(location, ST_MakePoint(?, ?)) as distance", [$request->lng, $request->lat])
            ->having('distance', '<', $request->radius * 1000)
            ->orderBy('distance')
            ->get();
        return response()->json($assets);
    }
}
