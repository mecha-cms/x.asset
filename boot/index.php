<?php

namespace x\asset\seek {
    use const D, PATH;
    use const EXTR_SKIP;
    use function _exist, _like, _link, _lot, _pattern;
    use function array_slice, defined, extract, preg_match, strlen, strpos, strtr, substr, trim, vsprintf;
    function link(string $path) {
        extract(_top(), EXTR_SKIP);
        $m = 0;
        $path = strtr($path, '/', D);
        if (0 === strpos($path, $eat = PATH . D)) {
            $path = substr($path, strlen($eat) - 1);
        }
        $path = strtr($path, D, '/');
        $proxy = (array) ($state->x->asset->proxy->path ?? []);
        $sub = trim($state->x->asset->sub ?? 'asset', '/');
        foreach ($proxy as $k => $v) {
            if (!$v) {
                continue;
            }
            if ($path === $k || _like($path, $k) && preg_match(_pattern($k), $path, $m)) {
                return _link('/' . $sub . ($m ? vsprintf($v, array_slice($m, 1)) : $v));
            }
        }
        return null;
    }
    function path(string $link) {
        extract(_top(), EXTR_SKIP);
        $f = $m = 0;
        $link = strtr($link, D, '/');
        if (0 === strpos($link, $eat = _link('/' . trim($state->x->asset->sub ?? 'asset', '/')) . '/')) {
            $link = substr($link, strlen($eat) - 1);
        }
        $proxy = (array) ($state->x->asset->proxy->link ?? []);
        $test = defined('TEST') && 'x.asset' === TEST;
        foreach ($proxy as $k => $v) {
            if (!$v) {
                continue;
            }
            if ($link === $k || _like($link, $k) && preg_match(_pattern($k), $link, $m)) {
                foreach ((array) $v as $vv) {
                    if ($f = _exist(PATH . ($m ? vsprintf($vv, array_slice($m, 1)) : $vv), 1)) {
                        // Prefer source file in “test” mode
                        if ($test && false !== strpos($f, '.min.')) {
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