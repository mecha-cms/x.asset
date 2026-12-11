<?php

return [
    'proxy' => [
        // Link to path
        'link' => [
            '/[xy]/*.{apng,avif,css,gif,htm,html,jpeg,jpg,js,json,m4a,m4v,mjs,mp3,mp4,ogg,ogv,otf,png,svg,ttf,wav,webm,webp,woff,woff2}' => [
                '/boot/%s/%s/index.min.%s',
                '/boot/%s/%s/index.%s'
            ],
            '/[xy]/*/*.{apng,avif,css,gif,htm,html,jpeg,jpg,js,json,m4a,m4v,mjs,mp3,mp4,ogg,ogv,otf,png,svg,ttf,wav,webm,webp,woff,woff2}' => [
                '/boot/%s/%s/index/%s.min.%s',
                '/boot/%s/%s/index/%s.%s'
            ],
            '/[xy]/*/**/*.{apng,avif,css,gif,htm,html,jpeg,jpg,js,json,m4a,m4v,mjs,mp3,mp4,ogg,ogv,otf,png,svg,ttf,wav,webm,webp,woff,woff2}' => [
                '/boot/%s/%s/index/%s/%s.min.%s',
                '/boot/%s/%s/index/%s/%s.%s'
            ],
            '/*.{7z,apng,avif,bmp,css,csv,eot,gif,htm,html,ico,iso,jpeg,jpg,js,json,m4a,m4v,mjs,mp3,mp4,ogg,ogv,otf,pdf,png,rar,srt,svg,tar,tif,tiff,tsv,ttf,txt,vtt,wav,webm,webp,woff,woff2,xml,zip}' => '/lot/asset/%s.%s',
            '/**/*.{7z,apng,avif,bmp,css,csv,eot,gif,htm,html,ico,iso,jpeg,jpg,js,json,m4a,m4v,mjs,mp3,mp4,ogg,ogv,otf,pdf,png,rar,srt,svg,tar,tif,tiff,tsv,ttf,txt,vtt,wav,webm,webp,woff,woff2,xml,zip}' => '/lot/asset/%s/%s.%s'
        ],
        // Path to link
        'path' => [
            '/boot/[xy]/*/index.min.{apng,avif,css,gif,htm,html,jpeg,jpg,js,json,m4a,m4v,mjs,mp3,mp4,ogg,ogv,otf,png,svg,ttf,wav,webm,webp,woff,woff2}' => '/%s/%s.%s',
            '/boot/[xy]/*/index.{apng,avif,css,gif,htm,html,jpeg,jpg,js,json,m4a,m4v,mjs,mp3,mp4,ogg,ogv,otf,png,svg,ttf,wav,webm,webp,woff,woff2}' => '/%s/%s.%s',
            '/boot/[xy]/*/index/*.min.{apng,avif,css,gif,htm,html,jpeg,jpg,js,json,m4a,m4v,mjs,mp3,mp4,ogg,ogv,otf,png,svg,ttf,wav,webm,webp,woff,woff2}' => '/%s/%s/%s.%s',
            '/boot/[xy]/*/index/*.{apng,avif,css,gif,htm,html,jpeg,jpg,js,json,m4a,m4v,mjs,mp3,mp4,ogg,ogv,otf,png,svg,ttf,wav,webm,webp,woff,woff2}' => '/%s/%s/%s.%s',
            '/boot/[xy]/*/index/**/*.min.{apng,avif,css,gif,htm,html,jpeg,jpg,js,json,m4a,m4v,mjs,mp3,mp4,ogg,ogv,otf,png,svg,ttf,wav,webm,webp,woff,woff2}' => '/%s/%s/%s/%s.%s',
            '/boot/[xy]/*/index/**/*.{apng,avif,css,gif,htm,html,jpeg,jpg,js,json,m4a,m4v,mjs,mp3,mp4,ogg,ogv,otf,png,svg,ttf,wav,webm,webp,woff,woff2}' => '/%s/%s/%s/%s.%s',
            '/lot/asset/*.{7z,apng,avif,bmp,css,csv,eot,gif,htm,html,ico,iso,jpeg,jpg,js,json,m4a,m4v,mjs,mp3,mp4,ogg,ogv,otf,pdf,png,rar,srt,svg,tar,tif,tiff,tsv,ttf,txt,vtt,wav,webm,webp,woff,woff2,xml,zip}' => '/%s.%s',
            '/lot/asset/**/*.{7z,apng,avif,bmp,css,csv,eot,gif,htm,html,ico,iso,jpeg,jpg,js,json,m4a,m4v,mjs,mp3,mp4,ogg,ogv,otf,pdf,png,rar,srt,svg,tar,tif,tiff,tsv,ttf,txt,vtt,wav,webm,webp,woff,woff2,xml,zip}' => '/%s/%s.%s'
        ]
    ],
    'sub' => '/asset'
];