<?php

$but = [
    '7z' => 1,
    'bmp' => 1,
    'csv' => 1,
    'ico' => 1,
    'iso' => 1,
    'pdf' => 1,
    'rar' => 1,
    'srt' => 1,
    'tar' => 1,
    'tif' => 1,
    'tiff' => 1,
    'tsv' => 1,
    'txt' => 1,
    'vtt' => 1,
    'zip' => 1
];

return [
    'proxy' => [
        // Link to path
        'link' => [
            '/[xy]/*.{' . x\asset\x($but) . '}' => [
                '/boot/%s/%s/index.min.%s',
                '/boot/%s/%s/index.%s'
            ],
            '/[xy]/*/*.{' . x\asset\x($but) . '}' => [
                '/boot/%s/%s/index/%s.min.%s',
                '/boot/%s/%s/index/%s.%s'
            ],
            '/[xy]/*/**/*.{' . x\asset\x($but) . '}' => [
                '/boot/%s/%s/index/%s/%s.min.%s',
                '/boot/%s/%s/index/%s/%s.%s'
            ],
            '/*.{' . x\asset\x() . '}' => '/lot/asset/%s.%s',
            '/**/*.{' . x\asset\x() . '}' => '/lot/asset/%s/%s.%s'
        ],
        // Path to link
        'path' => [
            '/boot/[xy]/*/index.min.{' . x\asset\x($but) . '}' => '/%s/%s.%s',
            '/boot/[xy]/*/index.{' . x\asset\x($but) . '}' => '/%s/%s.%s',
            '/boot/[xy]/*/index/*.min.{' . x\asset\x($but) . '}' => '/%s/%s/%s.%s',
            '/boot/[xy]/*/index/*.{' . x\asset\x($but) . '}' => '/%s/%s/%s.%s',
            '/boot/[xy]/*/index/**/*.min.{' . x\asset\x($but) . '}' => '/%s/%s/%s/%s.%s',
            '/boot/[xy]/*/index/**/*.{' . x\asset\x($but) . '}' => '/%s/%s/%s/%s.%s',
            '/lot/asset/*.{' . x\asset\x() . '}' => '/%s.%s',
            '/lot/asset/**/*.{' . x\asset\x() . '}' => '/%s/%s.%s'
        ]
    ],
    'sub' => '/asset'
];