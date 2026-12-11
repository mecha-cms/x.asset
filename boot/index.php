<?php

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