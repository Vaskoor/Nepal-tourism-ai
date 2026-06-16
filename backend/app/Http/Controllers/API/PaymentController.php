<?php
namespace App\Http\Controllers\API;
use IlluminateSupportFacadesHttp;use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\TourAsset;
use App\Services\AvailabilityService;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\PaymentIntent;

class PaymentController extends Controller
{
    protected $availability;
    public function __construct(AvailabilityService $availability)
    {
        $this->availability = $availability;
    }

    // 1. Initiate booking with Stripe
    public function initiateStripe(Request $request)
    {
        $data = $this->validateBooking($request);
        $asset = TourAsset::findOrFail($data['asset_id']);
        $total = $asset->price * $data['guests'];

        // Check availability
        if (!$this->availability->check($asset->id, $data['check_in'], $data['guests'])) {
            return response()->json(['error' => 'Not available'], 409);
        }

        $booking = Booking::create([
            'user_id' => $request->user()->id,
            'asset_id' => $asset->id,
            'check_in' => $data['check_in'],
            'check_out' => $data['check_out'] ?? null,
            'guests' => $data['guests'],
            'total_price' => $total,
            'status' => 'pending',
            'booking_ref' => uniqid('BKG'),
            'special_requests' => $data['special_requests'] ?? null,
        ]);

        Stripe::setApiKey(env('STRIPE_SECRET_KEY'));
        $paymentIntent = PaymentIntent::create([
            'amount' => $total * 100,
            'currency' => 'npr', // or usd
            'metadata' => ['booking_id' => $booking->id],
        ]);

        return response()->json([
            'client_secret' => $paymentIntent->client_secret,
            'booking_id' => $booking->id
        ]);
    }

    public function confirmStripe(Request $request, $id)
    {
        $booking = Booking::where('user_id', $request->user()->id)->findOrFail($id);
        $booking->status = 'confirmed';
        $booking->payment_method = 'stripe';
        $booking->payment_id = $request->payment_intent;
        $booking->save();

        // Reserve availability
        $this->availability->reserve($booking->asset_id, $booking->check_in, $booking->guests);

        return response()->json(['message' => 'Booking confirmed']);
    }

    // 2. Khalti integration
    public function initiateKhalti(Request $request)
    {
        $data = $this->validateBooking($request);
        $asset = TourAsset::findOrFail($data['asset_id']);
        $total = $asset->price * $data['guests'];

        if (!$this->availability->check($asset->id, $data['check_in'], $data['guests'])) {
            return response()->json(['error' => 'Not available'], 409);
        }

        $booking = Booking::create([
            'user_id' => $request->user()->id,
            'asset_id' => $asset->id,
            'check_in' => $data['check_in'],
            'guests' => $data['guests'],
            'total_price' => $total,
            'status' => 'pending',
            'booking_ref' => uniqid('BKG'),
        ]);

        // Call Khalti API
        $khalti = Http::withHeaders(['Authorization' => 'Key ' . env('KHALTI_SECRET_KEY')])
            ->post('https://khalti.com/api/v2/epayment/initiate/', [
                'return_url' => env('APP_URL') . '/payment/khalti/verify',
                'website_url' => env('APP_URL'),
                'amount' => $total * 100,
                'purchase_order_id' => $booking->booking_ref,
                'purchase_order_name' => $asset->name,
            ]);

        return response()->json($khalti->json());
    }

    // 3. eSewa integration (simplified)
    public function initiateEsewa(Request $request)
    {
        $data = $this->validateBooking($request);
        $asset = TourAsset::findOrFail($data['asset_id']);
        $total = $asset->price * $data['guests'];

        if (!$this->availability->check($asset->id, $data['check_in'], $data['guests'])) {
            return response()->json(['error' => 'Not available'], 409);
        }

        $booking = Booking::create([
            'user_id' => $request->user()->id,
            'asset_id' => $asset->id,
            'check_in' => $data['check_in'],
            'guests' => $data['guests'],
            'total_price' => $total,
            'status' => 'pending',
            'booking_ref' => uniqid('BKG'),
        ]);

        // Build eSewa form data (redirect to eSewa)
        $pid = $booking->booking_ref;
        $amount = $total;
        $successUrl = env('APP_URL') . '/payment/esewa/success';
        $failureUrl = env('APP_URL') . '/payment/esewa/failure';
        return response()->json([
            'form_url' => 'https://esewa.com.np/epay/main',
            'data' => compact('pid', 'amount', 'successUrl', 'failureUrl')
        ]);
    }

    private function validateBooking(Request $request)
    {
        return $request->validate([
            'asset_id' => 'required|exists:tour_assets,id',
            'check_in' => 'required|date|after:today',
            'check_out' => 'nullable|date|after:check_in',
            'guests' => 'integer|min:1',
            'special_requests' => 'nullable|string',
        ]);
    }
}
// Add to PaymentController
public function initiateStripeConnect(Request $request)
{
    $data = $this->validateBooking($request);
    $asset = TourAsset::findOrFail($data['asset_id']);
    $total = $asset->price * $data['guests'];
    $business = $asset->business;
    if (!$business->stripe_account_id) {
        return response()->json(['error' => 'Business not onboarded to Stripe Connect'], 400);
    }
    $platformFee = $total * ($business->commission_rate / 100);
    Stripe::setApiKey(env('STRIPE_SECRET_KEY'));
    $paymentIntent = PaymentIntent::create([
        'amount' => $total * 100,
        'currency' => 'npr',
        'application_fee_amount' => $platformFee * 100,
        'transfer_data' => [
            'destination' => $business->stripe_account_id,
        ],
    ]);
    $booking = Booking::create([
        'user_id' => $request->user()->id,
        'asset_id' => $asset->id,
        'check_in' => $data['check_in'],
        'guests' => $data['guests'],
        'total_price' => $total,
        'platform_fee' => $platformFee,
        'connected_account_id' => $business->stripe_account_id,
        'status' => 'pending',
        'booking_ref' => uniqid('BKG'),
    ]);
    return response()->json(['client_secret' => $paymentIntent->client_secret, 'booking_id' => $booking->id]);
}
