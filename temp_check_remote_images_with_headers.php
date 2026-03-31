<?php

$url = 'https://cdn.pixabay.com/photo/2016/11/29/09/16/smartphone-1868883_640.jpg';

$context = stream_context_create([
    'http' => [
        'method' => 'GET',
        'header' => implode("\r\n", [
            'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36',
            'Accept: image/avif,image/webp,image/apng,image/svg+xml,image/*,*/*;q=0.8',
            'Referer: https://pixabay.com/',
        ]),
        'ignore_errors' => true,
    ],
    'ssl' => [
        'verify_peer' => false,
        'verify_peer_name' => false,
    ],
]);

$body = @file_get_contents($url, false, $context);

echo ($http_response_header[0] ?? 'NO_RESPONSE') . PHP_EOL;
echo 'bytes=' . strlen((string) $body) . PHP_EOL;
