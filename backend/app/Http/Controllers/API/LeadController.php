<?php
namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Services\LeadPurchaseService;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function index(Request $request)
    {
        $business = $request->user()->business;
        $leads = Lead::where('business_id', $business->id)
            ->when(!$request->has('include_paid'), function($q) {
                return $q->where('is_premium', false); // hide paid leads unless requested
            })
            ->latest()
            ->paginate(20);
        return response()->json($leads);
    }

    public function purchase(Request $request, $id)
    {
        $business = $request->user()->business;
        $lead = Lead::findOrFail($id);
        if ($lead->is_premium) {
            return response()->json(['error' => 'Already purchased'], 400);
        }
        $service = new LeadPurchaseService();
        $clientSecret = $service->createPaymentIntent($lead->id, $business->id);
        return response()->json(['client_secret' => $clientSecret]);
    }

    public function purchaseConfirm(Request $request)
    {
        $service = new LeadPurchaseService();
        $lead = $service->confirmPurchase($request->lead_id, $request->user()->business->id, $request->payment_intent);
        return response()->json(['lead' => $lead]);
    }
}
