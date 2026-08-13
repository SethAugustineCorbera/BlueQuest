<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GamesTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('games')->insert([
            [
                'game_id'   => 1,
                'title'     => 'Quiz',
                'game_type' => 'trivia',
            ],
            [
                'game_id'   => 2,
                'title'     => 'Crossword',
                'game_type' => 'puzzle',
            ],
            [
                'game_id'   => 3,
                'title'     => '4 Pics 1 Word',
                'game_type' => 'puzzle',
            ],
        ]);
      

    }
}
