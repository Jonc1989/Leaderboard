<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PlayersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('players')->insert([
            ['player_id' => Str::uuid(), 'username' => 'ace_player'],
            ['player_id' => Str::uuid(), 'username' => 'lady_luck'],
            ['player_id' => Str::uuid(), 'username' => 'jackpot_joe'],
            ['player_id' => Str::uuid(), 'username' => 'inactive_ivy'],
        ]);
    }
}
