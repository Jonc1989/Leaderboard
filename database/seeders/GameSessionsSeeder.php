<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class GameSessionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Sagatavo UUID spēlētājiem
        $player1 = Str::uuid();
        $player2 = Str::uuid();
        $player3 = Str::uuid();
        $player4 = Str::uuid();

        // Ievieto spēlētājus
        DB::table('players')->insert([
            ['player_id' => $player1, 'username' => 'ace_player'],
            ['player_id' => $player2, 'username' => 'lady_luck'],
            ['player_id' => $player3, 'username' => 'jackpot_joe'],
            ['player_id' => $player4, 'username' => 'inactive_ivy'],
        ]);

        // Ievieto sesijas
        DB::table('game_sessions')->insert([
            ['player_id' => $player1, 'game_type' => 'poker', 'wager_amount' => 500.00, 'net_result' => 250.00, 'session_start_at' => '2025-06-20 10:00:00'],
            ['player_id' => $player1, 'game_type' => 'blackjack', 'wager_amount' => 300.00, 'net_result' => -50.00, 'session_start_at' => '2025-06-21 11:00:00'],
            ['player_id' => $player1, 'game_type' => 'slots', 'wager_amount' => 100.00, 'net_result' => 10.00, 'session_start_at' => '2025-06-10 09:00:00'],

            ['player_id' => $player2, 'game_type' => 'slots', 'wager_amount' => 1200.00, 'net_result' => -150.00, 'session_start_at' => '2025-06-22 14:00:00'],
            ['player_id' => $player2, 'game_type' => 'poker', 'wager_amount' => 100.00, 'net_result' => 25.00, 'session_start_at' => '2025-06-22 15:00:00'],

            ['player_id' => $player3, 'game_type' => 'blackjack', 'wager_amount' => 700.00, 'net_result' => -200.00, 'session_start_at' => '2025-06-23 18:00:00'],

            ['player_id' => $player4, 'game_type' => 'slots', 'wager_amount' => 50.00, 'net_result' => -50.00, 'session_start_at' => '2025-05-01 12:00:00'],
        ]);
    }
}
