<?php
namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use App\Models\Ad;
use App\Events\AdClicked;
use Illuminate\Http\Request;

class AdController extends Controller
{
    public function trackClick(Request $request)
    {
        $request->validate(['ad_id' => 'required|exists:ads,id']);
        $ad = Ad::findOrFail($request->ad_id);
        $ad->increment('clicks');
        $ad->ctr = $ad->clicks / max($ad->impressions_served, 1);
        $ad->save();
        
        event(new AdClicked($ad));
        
        return response()->json(['success' => true]);
    }
}
