<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$rows = DB::table('games')->get();
echo "Games count: " . $rows->count() . PHP_EOL;
if ($rows->isEmpty()) {
    echo "(no games found)\n";
} else {
    foreach ($rows as $row) {
        echo json_encode($row) . PHP_EOL;
    }
}
foreach ($rows as $row) {
    echo json_encode($row) . PHP_EOL;
}
