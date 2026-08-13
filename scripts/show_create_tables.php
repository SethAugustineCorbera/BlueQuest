<?php
// boots Laravel and prints CREATE TABLE for a set of tables
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$tables = [
    'quiz_leaderboard',
    'crossword_leaderboard',
    'picword_leaderboard',
    'profiles',
];

foreach ($tables as $t) {
    echo "=== $t ===\n";
    try {
        $rows = DB::select("SHOW CREATE TABLE `$t`");
        if (empty($rows)) {
            echo "(no result)\n\n";
            continue;
        }
        $row = (array)$rows[0];
        // Try multiple possible keys
        if (isset($row['Create Table'])) {
            echo $row['Create Table'] . "\n\n";
        } elseif (isset($row['Create table'])) {
            echo $row['Create table'] . "\n\n";
        } else {
            print_r($row);
            echo "\n\n";
        }
    } catch (\Exception $e) {
        echo "Error: " . $e->getMessage() . "\n\n";
    }
}
