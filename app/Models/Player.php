<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    protected $primaryKey = 'player_id';
    public $timestamps = false;

    protected $fillable = ['username'];

    public function sessions() {
        return $this->hasMany(GameSession::class, 'player_id');
    }
}
