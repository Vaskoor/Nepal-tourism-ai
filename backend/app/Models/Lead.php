<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Lead extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'email', 'country', 'budget', 'travel_start', 'travel_end', 'destination', 'group_size', 'business_id', 'status'];
    
    public function business() { return $this->belongsTo(Business::class); }
    
    public function scopeNew($query) { return $query->where('status', 'new'); }
}
