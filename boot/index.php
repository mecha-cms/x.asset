<?php

namespace x\asset {
    function x(array $x = [], $join = ',') {
        static $r;
        if (null === $r) {
            $r = [
                '7z' => 1,
                'apng' => 1,
                'avif' => 1,
                'bmp' => 1,
                'css' => 1,
                'csv' => 1,
                'eot' => 1,
                'gif' => 1,
                'htm' => 1,
                'html' => 1,
                'ico' => 1,
                'iso' => 1,
                'jpeg' => 1,
                'jpg' => 1,
                'js' => 1,
                'json' => 1,
                'm4a' => 1,
                'm4v' => 1,
                'mjs' => 1,
                'mp3' => 1,
                'mp4' => 1,
                'ogg' => 1,
                'ogv' => 1,
                'otf' => 1,
                'pdf' => 1,
                'png' => 1,
                'rar' => 1,
                'srt' => 1,
                'svg' => 1,
                'tar' => 1,
                'tif' => 1,
                'tiff' => 1,
                'tsv' => 1,
                'ttf' => 1,
                'txt' => 1,
                'vtt' => 1,
                'wav' => 1,
                'webm' => 1,
                'webp' => 1,
                'woff' => 1,
                'woff2' => 1,
                'xml' => 1,
                'zip' => 1
            ];
            $r = \array_keys(\array_filter(\patch($r, $x)));
            $r && \sort($r);
        }
        return false === $join ? $r : \implode($join, $r);
    }
}

namespace x\asset\seek {
    function link(string $path) {
        \extract(\lot(), \EXTR_SKIP);
        $m = 0;
        $path = \strtr($path, '/', \D);
        if (0 === \strpos($path, $eat = \PATH . \D)) {
            $path = \substr($path, \strlen($eat) - 1);
        }
        $path = \strtr($path, \D, '/');
        $proxy = (array) ($state->x->asset->proxy->path ?? []);
        $sub = \trim($state->x->asset->sub ?? 'asset', '/');
        foreach ($proxy as $k => $v) {
            if (!$v) {
                continue;
            }
            if ($path === $k || \like($path, $k) && \preg_match(\pattern($k), $path, $m)) {
                return \long('/' . $sub . ($m ? \vsprintf($v, \array_slice($m, 1)) : $v));
            }
        }
        return null;
    }
    function path(string $link) {
        \extract(\lot(), \EXTR_SKIP);
        $f = $m = 0;
        $link = \strtr($link, \D, '/');
        if (0 === \strpos($link, $eat = \lot('link') . '/' . \trim($state->x->asset->sub ?? 'asset', '/') . '/')) {
            $link = \substr($link, \strlen($eat) - 1);
        }
        $proxy = (array) ($state->x->asset->proxy->link ?? []);
        $test = \defined("\\TEST") && 'x.asset' === \TEST;
        foreach ($proxy as $k => $v) {
            if (!$v) {
                continue;
            }
            if ($link === $k || \like($link, $k) && \preg_match(\pattern($k), $link, $m)) {
                foreach ((array) $v as $vv) {
                    if ($f = \exist(\PATH . ($m ? \vsprintf($vv, \array_slice($m, 1)) : $vv), 1)) {
                        // Prefer source file in “test” mode
                        if ($test && false !== \strpos($f, '.min.')) {
                            continue;
                        }
                        break 2;
                    }
                }
            }
        }
        return $f ?: null;
    }
}