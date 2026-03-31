<?php

$urls = [
    'https://cdn.pixabay.com/photo/2016/11/29/09/16/smartphone-1868883_640.jpg',
    'https://cdn.pixabay.com/photo/2017/03/13/17/26/ecommerce-2140603_640.jpg',
    'https://cdn.pixabay.com/photo/2015/11/19/21/10/glasses-1052010_640.jpg',
];

foreach ($urls as $url) {
    $headers = @get_headers($url);
    echo $url . PHP_EOL;
    echo ($headers[0] ?? 'NO_RESPONSE') . PHP_EOL . PHP_EOL;
}
