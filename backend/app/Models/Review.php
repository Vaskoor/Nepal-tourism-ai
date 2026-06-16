<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Review extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'tour_asset_id', 'rating', 'comment', 'verified', 'ai_moderated'];
    
    public function user() { return $this->belongsTo(User::class); }
    public function asset() { return $this->belongsTo(TourAsset::class, 'tour_asset_id'); }
}
