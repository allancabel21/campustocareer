<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$f = Illuminate\Support\Facades\DB::table('failed_jobs')->orderBy('failed_at', 'desc')->first();

if (!$f) {
    echo "No failed jobs\n";
    exit(0);
}

echo "ID: {$f->id}\n";
echo "Exception:\n";
echo substr($f->exception, 0, 1200) . "\n";

