<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

try {
    $now = date('Y-m-d H:i:s');
    DB::table('picword_leaderboard')->insert([
        'user_id' => 1,
        'game_id' => 3,
        'score' => 99,
        'created_at' => $now,
        'updated_at' => $now,
    ]);
    echo "Inserted test picword row\n";
} catch (\Exception $e) {
    echo "Insert failed: " . $e->getMessage() . PHP_EOL;
}
