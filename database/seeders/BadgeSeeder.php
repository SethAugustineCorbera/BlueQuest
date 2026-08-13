<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Badge;
class BadgeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Badge::create([
            'name' => 'game rank 1',
            'description' => 'Reach rank 1 in the leaderboard',
            'image' => 'images/rank.png',
        ]);
        
        Badge::create([
            'name' => 'overall rank 1',
            'description' => 'Reach rank 1 in the overall leaderboard',
            'image' => 'images/high-score.png',
        ]);
        
    }
}
