<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = \App\Models\User::find(12);
if (! $user) {
    echo "NOTFOUND\n";
    exit(1);
}

$user->password = \Illuminate\Support\Facades\Hash::make('admin123');
$user->save();

echo "OK\n";
