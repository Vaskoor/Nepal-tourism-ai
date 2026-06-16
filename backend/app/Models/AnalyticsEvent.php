<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnalyticsEvent extends Model
{
    protected $fillable = ['event_type', 'user_id', 'business_id', 'ad_id', 'metadata'];
    protected $casts = ['metadata' => 'array'];
}
