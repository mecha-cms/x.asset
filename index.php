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
        return \Hook::hit('route.asset', [$content, \substr($path, \strlen(\trim($state->x->asset->sub ?? 'asset', '/')) + 1), $query, $hash]);
    }
    function route__asset($content, $path) {
        if (null !== $content) {
            return $content;
        }
        static $seek = ['apng', 'avif', 'css', 'gif', 'html', 'ico', 'jpeg', 'jpg', 'js', 'json', 'mjs', 'pdf', 'png', 'svg', 'txt', 'xml'];
        if (\substr_count($path = \trim($path, '/'), '/')) {
            [$n, $name, $r] = \patch(["", "", ""], \explode('/', $path, 3));
            $max = \defined("\\TEST") && \TEST;
            if ('x' === $n || 'y' === $n) {
                // Pipe `.\boot\{x,y}\*\index.*`
                if ('index' !== $name && "" === $r) {
                    $sub = \pathinfo($name, \PATHINFO_FILENAME);
                    $x = \pathinfo($name, \PATHINFO_EXTENSION);
                    if (\in_array($x, $seek, true)) {
                        $file = \exist(\dirname(__DIR__, 2) . \D . $n . \D . $sub . \D . 'index.{' . ($max ? 'max' : 'min') . '.,}' . $x, 1);
                    }
                // Pipe `.\boot\{x,y}\*\index\**.*`
                } else {
                    $route = false === \strpos($r, '/') ? \pathinfo($r, \PATHINFO_FILENAME) : \dirname($r) . \D . \pathinfo($r, \PATHINFO_FILENAME);
                    $x = \pathinfo($r, \PATHINFO_EXTENSION);
                    if (\in_array($x, $seek, true)) {
                        $file = \exist(\dirname(__DIR__, 2) . \D . $n . \D . $name . \D . 'index' . \D . $route . '.{' . ($max ? 'max' : 'min') . '.,}' . $x, 1);
                    }
                }
            }
        }
        // Pipe `.\lot\asset\**.*`
        if ($file ??= \exist(\LOT . \D . 'asset' . \D . $path)) {
            if (!\in_array(\pathinfo($file, \PATHINFO_EXTENSION), $seek, true)) {
                return $content;
            }
            $size = \filesize($file);
            $time = \filemtime($file);
            \status([
                'cache-control' => 'public, max-age=31536000',
                'etag' => $t = '"' . \dechex($size + $time + ($max ? 1 : 0)) . '"',
                'last-modified' => \gmdate('D, d M Y H:i:s', $time) . ' GMT'
            ]);
            if ($t === \ask('if-none-match')) {
                \status(304);
                exit;
            }
            if (false !== ($f = \fopen($file, 'rb'))) {
                \status(200);
                \type((new \File($file))->type ?? 'text/plain');
                \fpassthru($f);
                \fclose($f);
                exit;
            }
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