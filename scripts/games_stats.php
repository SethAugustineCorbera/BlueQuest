<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$total = DB::table('games')->count();
$group = DB::table('games')->select('game_id', DB::raw('count(*) as c'))->groupBy('game_id')->get();
echo "Total rows: $total\n";
foreach ($group as $g) echo "game_id={$g->game_id} count={$g->c}\n";
$all = DB::table('games')->get();
foreach ($all as $r) echo json_encode($r) . PHP_EOL;
