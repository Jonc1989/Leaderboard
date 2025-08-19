<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('game_sessions', function (Blueprint $table) {
            $table->id();
            $table->uuid('player_id');
            $table->foreign('player_id')->references('player_id')->on('players');
            $table->string('game_type', 20); // slots, poker, blackjack
            $table->decimal('wager_amount', 10, 2);
            $table->decimal('net_result', 10, 2);
            $table->timestamp('session_start_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('game_sessions');
    }
};
