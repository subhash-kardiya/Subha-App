<?php

require __DIR__ . '/vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$collections = [
    'products' => App\Models\Product::select('id', 'name', 'image')->orderBy('id')->get(),
    'categories' => App\Models\Category::select('id', 'name', 'image')->orderBy('id')->get(),
    'banners' => App\Models\Banner::select('id', 'title', 'image')->orderBy('id')->get(),
];

foreach ($collections as $label => $items) {
    echo strtoupper($label) . PHP_EOL;

    foreach ($items as $item) {
        $value = (string) ($item->image ?? '');
        $status = 'empty';

        if ($value !== '') {
            $trimmed = trim($value);

            if (filter_var($trimmed, FILTER_VALIDATE_URL)) {
                $status = 'valid-url';
            } elseif (str_starts_with($trimmed, '//')) {
                $status = 'protocol-relative';
            } elseif (preg_match('/^www\./i', $trimmed)) {
                $status = 'www-without-scheme';
            } elseif (preg_match('/\s/', $trimmed)) {
                $status = 'contains-space';
            } else {
                $status = 'local-path';
            }
        }

        $name = $item->name ?? $item->title ?? 'N/A';
        echo implode(' | ', [$item->id, $name, $status, $value]) . PHP_EOL;
    }

    echo PHP_EOL;
}
