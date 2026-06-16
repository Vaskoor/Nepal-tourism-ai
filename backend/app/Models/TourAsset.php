<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class TourAsset extends Model
{
    protected $fillable = ['business_id', 'asset_type', 'name', 'description', 'embedding', 'price', 'amenities', 'location', 'popularity_score', 'freshness_score'];
    protected $casts = ['embedding' => 'array', 'amenities' => 'array', 'location' => 'array'];
}
