<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TestScoreSeeder extends Seeder
{
    public function run()
    {
        // Insert a test score (user_id 1 must exist) -- safe if duplicates allowed
        DB::table('quiz_leaderboard')->insert([
            'user_id' => 1,
            'score' => 50,
            'game_id' => 1,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        echo "Inserted test score.\n";
    }
}
