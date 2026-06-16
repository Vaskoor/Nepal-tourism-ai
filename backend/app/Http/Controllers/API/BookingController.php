<?php
namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\TourAsset;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\PaymentIntent;

class BookingController extends Controller
{
    public function create(Request $request)
    {
        $request->validate([
            'asset_id' => 'required|exists:tour_assets,id',
            'check_in' => 'nullable|date',
            'check_out' => 'nullable|date|after:check_in',
            'guests' => 'integer|min:1',
            'special_requests' => 'nullable|string',
        ]);
        $asset = TourAsset::findOrFail($request->asset_id);
        $total = $asset->price * $request->guests;
        $booking = Booking::create([
            'user_id' => $request->user()->id,
            'asset_id' => $asset->id,
            'booking_date' => now(),
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'guests' => $request->guests,
            'total_price' => $total,
            'status' => 'pending',
            'special_requests' => $request->special_requests,
        ]);
        // Initiate payment (Stripe)
        Stripe::setApiKey(env('STRIPE_SECRET_KEY'));
        $paymentIntent = PaymentIntent::create([
            'amount' => $total * 100,
            'currency' => 'usd',
            'metadata' => ['booking_id' => $booking->id],
        ]);
        return response()->json(['client_secret' => $paymentIntent->client_secret, 'booking' => $booking]);
    }
    
    public function confirm(Request $request, $id)
    {
        $booking = Booking::where('user_id', $request->user()->id)->findOrFail($id);
        $booking->status = 'confirmed';
        $booking->payment_id = $request->payment_intent;
        $booking->save();
        return response()->json(['message' => 'Booking confirmed']);
    }
}
