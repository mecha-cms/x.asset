<?php

// Generate proxy list
$proxy = [];
$seek = ['apng', 'avif', 'css', 'gif', 'html', 'ico', 'jpeg', 'jpg', 'js', 'json', 'mjs', 'pdf', 'png', 'svg', 'txt', 'xml'];
foreach ($seek as $x) {
    foreach (['x', 'y'] as $sub) {
        $proxy['/' . $sub . '/%[^./].' . $x] = [
            '/boot/' . $sub . '/%s/index.min.' . $x,
            '/boot/' . $sub . '/%s/index.' . $x
        ];
        $proxy['/' . $sub . '/%[^/]/%[^./].' . $x] = [
            '/boot/' . $sub . '/%s/index/%s.min.' . $x,
            '/boot/' . $sub . '/%s/index/%s.' . $x
        ];
        $proxy['/' . $sub . '/%[^/]/%[^/]/%[^./].' . $x] = [
            '/boot/' . $sub . '/%s/index/%s/%s.min.' . $x,
            '/boot/' . $sub . '/%s/index/%s/%s.' . $x
        ];
    }
}

$proxy['/%s'] = '/lot/asset/%s';

return [
    'proxy' => $proxy,
    'seek' => $seek,
    'sub' => '/asset'
];