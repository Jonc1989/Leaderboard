<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameSession extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'player_id',
        'game_type',
        'wager_amount',
        'net_result',
        'session_start_at'
    ];
}
