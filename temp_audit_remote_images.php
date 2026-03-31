<?php

require __DIR__ . '/vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$urls = collect()
    ->merge(App\Models\Product::query()->pluck('image'))
    ->merge(App\Models\Category::query()->pluck('image'))
    ->merge(App\Models\Banner::query()->pluck('image'))
    ->filter(fn ($value) => is_string($value) && filter_var(trim($value), FILTER_VALIDATE_URL))
    ->map(fn ($value) => trim($value))
    ->unique()
    ->values();

foreach ($urls as $url) {
    $headers = @get_headers($url);
    echo ($headers[0] ?? 'NO_RESPONSE') . ' | ' . $url . PHP_EOL;
}
