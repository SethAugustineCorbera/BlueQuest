<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$rows = DB::table('picword_leaderboard')->get();
echo "Picword rows: " . $rows->count() . PHP_EOL;
foreach ($rows as $r) echo json_encode($r) . PHP_EOL;
