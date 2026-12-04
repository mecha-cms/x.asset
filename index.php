<?php

namespace {
    function asset(...$lot) {
        return \count($lot) < 2 ? \Asset::get(...$lot) : \Asset::set(...$lot);
    }
}

namespace x\asset {
    function body($body) {
        $v = \Asset::join('*.js') . \Asset::join('text/javascript') . \Asset::join('text/js');
        return \substr($body, 0, -7) . $v . \substr($body, -7);
    }
    function content($content) {
        if (!$content || false === \strpos($content, '</')) {
            return $content;
        }
        // Capture the `<head>…</head>` part
        if (false !== ($a = \strpos($content, '<head')) && \strspn($content, " \n\r\t>", $a + 5)) {
            if (false !== ($b = \strpos($content, '</head>'))) {
                $content = \substr($content, 0, $a) . \Hook::hit('head', [\substr($content, $a, ($b += 7) - $a)], null, \Asset::class) . \substr($content, $b);
            }
        }
        // Capture the `<body>…</body>` part
        if (false !== ($a = \strpos($content, '<body')) && \strspn($content, " \n\r\t>", $a + 5)) {
            if (false !== ($b = \strpos($content, '</body>'))) {
                $content = \substr($content, 0, $a) . \Hook::hit('body', [\substr($content, $a, ($b += 7) - $a)], null, \Asset::class) . \substr($content, $b);
            }
        }
        return $content;
    }
    function head($head) {
        $v = \Asset::join('*.css') . \Asset::join('text/css');
        return \substr($head, 0, -7) . $v . \substr($head, -7);
    }
    function route($content, $path, $query, $hash) {
        if (null !== $content) {
            return $content;
        }
        \extract(\lot(), \EXTR_SKIP);
        return \Hook::hit('route.asset', [$content, \substr($path, \strlen(\trim($state->x->asset->sub ?? 'asset', '/')) + 1), $query, $hash]);
    }
    function route__asset($content, $path) {
        if (null !== $content) {
            return $content;
        }
        \extract(\lot(), \EXTR_SKIP);
        $f = false;
        $s = \trim($path, '/');
        $seek = (array) ($state->x->asset->seek ?? []);
        $test = \defined("\\TEST") && \TEST;
        foreach ((array) ($state->x->asset->proxy ?? []) as $k => $v) {
            $r = \sscanf($s, \trim($k, '/') . '%n');
            if (!\is_int($n = \last($r)) || $n !== \strlen($s)) {
                continue;
            }
            \array_pop($r); // Remove `$n`
            foreach ((array) $v as $vv) {
                if ($f = \exist(\PATH . \D . \vsprintf($vv, $r), 1)) {
                    // Prefer source file in “test” mode
                    if ($test && false !== \strpos($file, '.min.')) {
                        continue;
                    }
                    break 2;
                }
            }
        }
        if (!$f || !\in_array(\pathinfo($f, \PATHINFO_EXTENSION), $seek, true)) {
            return $content;
        }
        $size = \filesize($f);
        $time = \filemtime($f);
        \status([
            'cache-control' => $test ? 'no-cache' : 'public, max-age=31536000',
            'etag' => $t = '"' . \dechex($size + $time + ($test ? 1 : 0)) . '"',
            'last-modified' => \gmdate('D, d M Y H:i:s', $time) . ' GMT'
        ]);
        if ($t === \ask('if-none-match')) {
            \status(304);
            exit;
        }
        if (false !== ($ff = \fopen($f, 'rb'))) {
            \status(200);
            \type((new \File($f))->type ?? 'text/plain');
            \fpassthru($ff);
            \fclose($ff);
            exit;
        }
        return $content;
    }
    $path = \trim($link->path ?? $state->home ?? 'index', '/');
    $sub = \trim($state->x->asset->sub ?? 'asset', '/');
    if (0 === \strpos($path, $sub . '/')) {
        \Hook::set('route', __NAMESPACE__ . "\\route", 0);
        \Hook::set('route.asset', __NAMESPACE__ . "\\route__asset", 100);
    }
    \Hook::set('body', __NAMESPACE__ . "\\body", 10);
    \Hook::set('content', __NAMESPACE__ . "\\content", 0);
    \Hook::set('head', __NAMESPACE__ . "\\head", 10);
}