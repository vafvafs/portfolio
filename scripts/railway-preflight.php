<?php

require __DIR__.'/../vendor/autoload.php';

$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$key = (string) config('app.key');

if ($key === '') {
    fwrite(STDERR, "ERROR: APP_KEY is empty. Set one variable named APP_KEY (base64:...).\n");
    exit(1);
}

if (! str_starts_with($key, 'base64:') || strlen($key) < 20) {
    fwrite(STDERR, "ERROR: APP_KEY looks invalid. Generate with: php artisan key:generate --show\n");
    exit(1);
}

try {
    Illuminate\Support\Facades\DB::connection()->getPdo();
} catch (Throwable $e) {
    fwrite(STDERR, 'ERROR: Database connection failed: '.$e->getMessage()."\n");
    fwrite(STDERR, "Set DB_CONNECTION=mysql and DB_HOST/PORT/DATABASE/USERNAME/PASSWORD from your MySQL service.\n");
    exit(1);
}

$profiles = App\Models\Profile::query()->count();

if ($profiles === 0) {
    fwrite(STDERR, "ERROR: profiles table is empty after seed.\n");
    exit(1);
}

echo 'Preflight OK — driver='.config('database.default')
    .' session='.config('session.driver')
    ." profiles={$profiles}\n";
