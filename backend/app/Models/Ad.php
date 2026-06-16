<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ad extends Model
{
    use HasFactory;
    protected $fillable = ['business_id', 'type', 'start_date', 'end_date', 'budget', 'impressions_bought', 'impressions_served', 'clicks', 'ctr', 'keywords'];
    protected $casts = ['keywords' => 'array', 'start_date' => 'date', 'end_date' => 'date'];
    
    public function business() { return $this->belongsTo(Business::class); }
}
