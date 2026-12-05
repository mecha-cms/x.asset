<?php

return [
    'proxy' => [
        // Link to path
        'link' => [
            '/[xy]/*.{apng,avif,css,gif,html,jpeg,jpg,js,json,mjs,png,svg,xml}' => [
                '/boot/%s/%s/index.min.%s',
                '/boot/%s/%s/index.%s'
            ],
            '/[xy]/*/*.{apng,avif,css,gif,html,jpeg,jpg,js,json,mjs,png,svg,xml}' => [
                '/boot/%s/%s/index/%s.min.%s',
                '/boot/%s/%s/index/%s.%s'
            ],
            '/[xy]/*/**/*.{apng,avif,css,gif,html,jpeg,jpg,js,json,mjs,png,svg,xml}' => [
                '/boot/%s/%s/index/%s/%s.min.%s',
                '/boot/%s/%s/index/%s/%s.%s'
            ],
            '/*.{apng,avif,css,gif,html,ico,jpeg,jpg,js,json,mjs,pdf,png,svg,txt,xml}' => '/lot/asset/%s.%s',
            '/**/*.{apng,avif,css,gif,html,ico,jpeg,jpg,js,json,mjs,pdf,png,svg,txt,xml}' => '/lot/asset/%s/%s.%s'
        ],
        // Path to link
        'path' => [
            '/boot/[xy]/*/index.min.{apng,avif,css,gif,html,jpeg,jpg,js,json,mjs,png,svg,xml}' => '/%s/%s.%s',
            '/boot/[xy]/*/index.{apng,avif,css,gif,html,jpeg,jpg,js,json,mjs,png,svg,xml}' => '/%s/%s.%s',
            '/boot/[xy]/*/index/*.min.{apng,avif,css,gif,html,jpeg,jpg,js,json,mjs,png,svg,xml}' => '/%s/%s/%s.%s',
            '/boot/[xy]/*/index/*.{apng,avif,css,gif,html,jpeg,jpg,js,json,mjs,png,svg,xml}' => '/%s/%s/%s.%s',
            '/boot/[xy]/*/index/**/*.min.{apng,avif,css,gif,html,jpeg,jpg,js,json,mjs,png,svg,xml}' => '/%s/%s/%s/%s.%s',
            '/boot/[xy]/*/index/**/*.{apng,avif,css,gif,html,jpeg,jpg,js,json,mjs,png,svg,xml}' => '/%s/%s/%s/%s.%s'
        ]
    ],
    'sub' => '/asset'
];