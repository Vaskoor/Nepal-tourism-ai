<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ChatLog extends Model
{
    protected $fillable = ['session_id', 'user_message', 'bot_response', 'sponsored_ids'];
    protected $casts = ['sponsored_ids' => 'array'];
}
