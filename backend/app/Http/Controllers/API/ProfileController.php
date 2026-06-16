<?php
namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use App\Models\UserFavorite;
use App\Models\UserSearch;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function favorites(Request $request)
    {
        $favorites = $request->user()->favorites()->with('asset')->get();
        return response()->json($favorites);
    }
    public function addFavorite(Request $request)
    {
        $request->validate(['asset_id' => 'required|exists:tour_assets,id']);
        $fav = UserFavorite::firstOrCreate([
            'user_id' => $request->user()->id,
            'asset_id' => $request->asset_id,
        ]);
        return response()->json($fav);
    }
    public function removeFavorite($assetId, Request $request)
    {
        UserFavorite::where('user_id', $request->user()->id)->where('asset_id', $assetId)->delete();
        return response()->json(['success' => true]);
    }
    public function history(Request $request)
    {
        $searches = UserSearch::where('user_id', $request->user()->id)->latest()->take(20)->get();
        return response()->json($searches);
    }
    public function updatePreferences(Request $request)
    {
        $user = $request->user();
        $user->preferences = $request->input('preferences', []);
        $user->email_alerts = $request->input('email_alerts', true);
        $user->save();
        return response()->json(['success' => true]);
    }
}
