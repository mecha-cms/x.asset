<?php

$x1 = 'apng,avif,css,eot,gif,htm,html,jpeg,jpg,js,json,m4a,m4v,mjs,mp3,mp4,ogg,ogv,otf,png,svg,ttf,wav,webm,webp,woff,woff2,xml';
$x2 = '7z,bmp,csv,ico,iso,pdf,rar,srt,tar,tif,tiff,tsv,txt,vtt,zip' . $x1;

return [
    'proxy' => [
        // Link to path
        'link' => [
            '/[xy]/*.{' . $x1 . '}' => [
                '/boot/%s/%s/index.min.%s',
                '/boot/%s/%s/index.%s'
            ],
            '/[xy]/*/*.{' . $x1 . '}' => [
                '/boot/%s/%s/index/%s.min.%s',
                '/boot/%s/%s/index/%s.%s'
            ],
            '/[xy]/*/**/*.{' . $x1 . '}' => [
                '/boot/%s/%s/index/%s/%s.min.%s',
                '/boot/%s/%s/index/%s/%s.%s'
            ],
            '/*.{' . $x2 . '}' => '/lot/asset/%s.%s',
            '/**/*.{' . $x2 . '}' => '/lot/asset/%s/%s.%s'
        ],
        // Path to link
        'path' => [
            '/boot/[xy]/*/index.min.{' . $x1 . '}' => '/%s/%s.%s',
            '/boot/[xy]/*/index.{' . $x1 . '}' => '/%s/%s.%s',
            '/boot/[xy]/*/index/*.min.{' . $x1 . '}' => '/%s/%s/%s.%s',
            '/boot/[xy]/*/index/*.{' . $x1 . '}' => '/%s/%s/%s.%s',
            '/boot/[xy]/*/index/**/*.min.{' . $x1 . '}' => '/%s/%s/%s/%s.%s',
            '/boot/[xy]/*/index/**/*.{' . $x1 . '}' => '/%s/%s/%s/%s.%s',
            '/lot/asset/*.{' . $x2 . '}' => '/%s.%s',
            '/lot/asset/**/*.{' . $x2 . '}' => '/%s/%s.%s'
        ]
    ],
    'sub' => '/asset'
];