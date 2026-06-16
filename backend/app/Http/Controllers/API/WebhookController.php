<?php
namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Stripe\Webhook;
use Stripe\Event;

class WebhookController extends Controller
{
    public function handleStripe(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $endpointSecret = env('STRIPE_WEBHOOK_SECRET');
        try {
            $event = Webhook::constructEvent($payload, $sigHeader, $endpointSecret);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Webhook error'], 400);
        }
        if ($event->type === 'payment_intent.succeeded') {
            $paymentIntent = $event->data->object;
            $bookingId = $paymentIntent->metadata->booking_id;
            $booking = Booking::find($bookingId);
            if ($booking) {
                $booking->status = 'confirmed';
                $booking->payment_id = $paymentIntent->id;
                $booking->save();
                // Update availability via service
                app(\App\Services\AvailabilityService::class)->bookSlot($booking->asset_id, $booking->check_in, $booking->guests);
            }
        }
        return response()->json(['status' => 'success']);
    }
}
