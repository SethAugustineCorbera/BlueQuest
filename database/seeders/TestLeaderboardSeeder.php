<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TestLeaderboardSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create or reuse a test user
        $existing = DB::table('users')->where('email', 'test@example.com')->first();
        if ($existing) {
            $userId = $existing->id;
        } else {
            $userId = DB::table('users')->insertGetId([
                'username' => 'testuser',
                'email' => 'test@example.com',
                'password' => Hash::make('password'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Create or reuse a game
        $game = DB::table('games')->where('title', 'Test Quiz')->first();
        if ($game) {
            $gameId = $game->game_id;
        } else {
            // insertGetId needs the custom primary key name on some drivers
            $gameId = DB::table('games')->insertGetId([
                'title' => 'Test Quiz',
                'game_type' => 'trivia',
                'created_at' => now(),
                'updated_at' => now(),
            ], 'game_id');
        }

        // Insert a leaderboard row
        DB::table('quiz_leaderboard')->insert([
            'user_id' => $userId,
            'game_id' => $gameId,
            'score' => 42,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
