<?php

namespace {
    function asset(...$lot) {
        return count($lot) < 2 ? Asset::get(...$lot) : Asset::set(...$lot);
    }
}

namespace x\asset {
    use Asset, File, Hook;
    use const TEST;
    use function dechex, defined, fclose, filemtime, filesize, fopen, fpassthru, gmdate, session_write_close, strlen, strpos, strspn, substr, trim;
    use function _ask, _status, _type, _with, state, x\asset\seek\path;
    function body($body) {
        $v = Asset::join('*.js') . Asset::join('text/javascript') . Asset::join('text/js');
        return substr($body, 0, -7) . $v . substr($body, -7);
    }
    function content($content) {
        if (!$content || false === \strpos($content, '</')) {
            return $content;
        }
        // Capture the `<head>…</head>` part
        if (false !== ($a = strpos($content, '<head')) && strspn($content, " \f\n\r\t\v>", $a + 5)) {
            if (false !== ($b = strpos($content, '</head>'))) {
                $content = substr($content, 0, $a) . Hook::hit('head', [substr($content, $a, ($b += 7) - $a)], Asset::class) . substr($content, $b);
            }
        }
        // Capture the `<body>…</body>` part
        if (false !== ($a = strpos($content, '<body')) && strspn($content, " \f\n\r\t\v>", $a + 5)) {
            if (false !== ($b = strpos($content, '</body>'))) {
                $content = substr($content, 0, $a) . Hook::hit('body', [substr($content, $a, ($b += 7) - $a)], Asset::class) . substr($content, $b);
            }
        }
        return $content;
    }
    function head($head) {
        $v = Asset::join('*.css') . Asset::join('text/css');
        return substr($head, 0, -7) . $v . substr($head, -7);
    }
    function route($content, $path, $query, $hash) {
        if (null !== $content) {
            return $content;
        }
        return Hook::hit('route.asset', [$content, substr($path, strlen(trim(state('x.asset.hub') ?? 'asset', '/')) + 1), $query, $hash]);
    }
    function route__asset($content, $path) {
        if (null !== $content) {
            return $content;
        }
        if (!$file = path($path)) {
            return $content;
        }
        session_write_close();
        $cache = !defined('TEST') || 'x.asset' !== TEST;
        $size = filesize($file);
        $time = filemtime($file);
        _with([
            'cache-control' => $cache ? 'public, max-age=31536000' : 'no-cache',
            'etag' => $t = '"' . dechex($size + $time + ($cache ? 0 : 1)) . '"',
            'last-modified' => gmdate('D, d M Y H:i:s', $time) . ' GMT'
        ]);
        if ($t === _ask('if-none-match')) {
            _status(304);
            exit;
        }
        if (false !== ($f = fopen($file, 'rb'))) {
            _status(200);
            _type((new File($file))->type ?? 'text/plain');
            fpassthru($f);
            fclose($f);
            exit;
        }
        return $content;
    }
    $path = trim($link->path ?? $state->home ?? 'index', '/');
    $sub = trim($state->x->asset->sub ?? 'asset', '/');
    if (0 === strpos($path, $sub . '/')) {
        Hook::set('route', route(...), 0);
        Hook::set('route.asset', route__asset(...), 100);
    }
    Hook::set('body', body(...), 10);
    Hook::set('content', content(...), 0);
    Hook::set('head', head(...), 10);
}