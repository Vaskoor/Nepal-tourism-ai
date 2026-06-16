<?php
namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use App\Services\WeatherService;
use App\Models\Booking;
use Illuminate\Http\Request;

class AlertController extends Controller
{
    protected $weather;
    public function __construct(WeatherService $weather) { $this->weather = $weather; }
    
    public function checkWeatherAlerts()
    {
        $upcomingBookings = Booking::where('check_in', '>', now())
            ->where('check_in', '<', now()->addDays(7))
            ->with('asset')
            ->get();
        $alerts = [];
        foreach ($upcomingBookings as $booking) {
            $asset = $booking->asset;
            if ($asset->location && isset($asset->location['lat'])) {
                $forecast = $this->weather->getForecast($asset->location['lat'], $asset->location['lng'], 3);
                // Check for rain/snow warnings
                foreach ($forecast['list'] as $item) {
                    if (strtotime($item['dt_txt']) < strtotime($booking->check_in . ' +1 day')) {
                        if ($item['weather'][0]['main'] == 'Rain' && $item['pop'] > 0.7) {
                            $alerts[] = [
                                'booking_id' => $booking->id,
                                'message' => "Heavy rain expected near {$asset->name} on your trek day. Pack rain gear.",
                            ];
                        }
                    }
                }
            }
        }
        // Send alerts to users via email or push
        return response()->json($alerts);
    }
}
