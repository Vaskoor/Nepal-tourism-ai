<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Business extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'type', 'owner_id', 'status', 'location', 'rating_avg', 'rating_count', 'sponsored_tier', 'contact_info'];
    protected $casts = ['contact_info' => 'array', 'location' => 'array'];

    public function owner() { return $this->belongsTo(User::class, 'owner_id'); }
    public function assets() { return $this->hasMany(TourAsset::class); }
    public function ads() { return $this->hasMany(Ad::class); }
    public function leads() { return $this->hasMany(Lead::class); }
}
