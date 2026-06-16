<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Itinerary extends Model
{
    protected $fillable = ['user_id', 'days', 'preferences', 'generated_plan'];
    protected $casts = ['preferences' => 'array', 'generated_plan' => 'array'];
    
    public function user() { return $this->belongsTo(User::class); }
}
