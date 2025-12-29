<?php

declare(strict_types=1);

if (!function_exists('site_root_path')) {
    function site_root_path(): string
    {
        static $root = null;

        if ($root === null) {
            $root = dirname(__DIR__, 2);
        }

        return $root;
    }
}

if (!function_exists('site_cache_bust_uri')) {
    function site_cache_bust_uri(string $uri, string $relativePath): string
    {
        static $versions = [];

        $cleanRelative = ltrim(str_replace('\\', '/', $relativePath), '/');

        if (!isset($versions[$cleanRelative])) {
            $absolute = site_root_path() . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $cleanRelative);
            $versions[$cleanRelative] = is_file($absolute) ? (string) filemtime($absolute) : (string) time();
        }

        $separator = strpos($uri, '?') === false ? '?' : '&';

        return $uri . $separator . 'v=' . $versions[$cleanRelative];
    }
}

if (!function_exists('site_asset_url')) {
    function site_asset_url(string $path): string
    {
        if (preg_match('#^(?:https?:)?//#i', $path) === 1) {
            return $path;
        }

        $relative = ltrim(str_replace('\\', '/', $path), '/');

        return site_cache_bust_uri($relative, $relative);
    }
}

if (!function_exists('site_escape')) {
    function site_escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('site_is_external')) {
    function site_is_external(string $url): bool
    {
        return (bool) preg_match('#^(?:https?:)?//#i', $url);
    }
}

if (!function_exists('site_str_starts_with')) {
    function site_str_starts_with(string $haystack, string $needle): bool
    {
        if ($needle === '') {
            return true;
        }

        return strncmp($haystack, $needle, strlen($needle)) === 0;
    }
}

if (!function_exists('site_page_start')) {
    function site_page_start(array $options = []): void
    {
        $title = $options['title'] ?? 'EDUTK';
        $bodyClass = $options['bodyClass'] ?? 'min-h-screen bg-cyber-bg text-white';
        if (strpos($bodyClass, 'overflow-x-hidden') === false) {
            $bodyClass .= ' overflow-x-hidden';
        }
        if (strpos($bodyClass, 'is-preload') === false) {
            $bodyClass = trim($bodyClass . ' is-preload');
        }
        $activePageName = $options['active'] ?? '';
        $showNav = $options['showNav'] ?? true;

        if (!headers_sent()) {
            header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
            header('Pragma: no-cache');
            header('Expires: 0');
        }

        ?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
    <meta http-equiv="Pragma" content="no-cache" />
    <meta http-equiv="Expires" content="0" />
    <title><?= site_escape($title); ?></title>
    <style>
      html {
        scrollbar-gutter: stable both-edges;
      }
      body {
        min-height: 100vh;
        overflow-y: scroll;
      }
      body.is-preload {
        opacity: 0;
        transition: opacity 0.2s ease-out;
      }
      body.is-preload * {
        transition: none !important;
      }
      body:not(.is-preload) {
        opacity: 1;
      }
      .app-view {
        position: relative;
        min-height: 420px;
        opacity: 1;
        transition: opacity 0.35s ease;
      }
      .app-view.app-view-hidden {
        opacity: 0;
      }
    </style>
    <script>
      (function () {
        const originalWarn = console.warn;
        console.warn = function (...args) {
          if (typeof args[0] === 'string' && args[0].includes('cdn.tailwindcss.com should not be used in production')) {
            return;
          }
          return originalWarn.apply(this, args);
        };
        window.addEventListener(
          'load',
          () => {
            console.warn = originalWarn;
          },
          { once: true }
        );
      })();
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="<?= site_escape(site_asset_url('assets/js/tailwind.js')); ?>"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=JetBrains+Mono:wght@300;400;500;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="icon" type="image/png" href="<?= site_escape(site_asset_url('assets/images/logo.png')); ?>" />
    <link rel="stylesheet" href="<?= site_escape(site_asset_url('assets/css/style.css')); ?>" />
  </head>
  <body class="<?= site_escape($bodyClass); ?>">
<?php
        if ($showNav) {
            $activePage = $activePageName;
            require __DIR__ . '/../site-nav.php';
        }
    }
}

if (!function_exists('site_page_end')) {
    function site_page_end(array $options = []): void
    {
        $scripts = $options['scripts'] ?? [];
        array_unshift($scripts, 'assets/js/app.js');

        $rendered = [];
        foreach ($scripts as $script) {
            if (!$script || isset($rendered[$script])) {
                continue;
            }
            $rendered[$script] = true;

            $src = trim((string) $script);
            $isExternal = site_is_external($src) || site_str_starts_with($src, '//');

            if (!$isExternal) {
                $hasLeadingSlash = site_str_starts_with($src, '/');
                $relative = ltrim(str_replace('\\', '/', $src), '/');
                $versioned = site_cache_bust_uri($relative, $relative);
                $src = $hasLeadingSlash ? '/' . $versioned : $versioned;
            }

            echo '    <script src="' . site_escape($src) . '"></script>' . PHP_EOL;
        }
        ?>
  </body>
</html>
<?php
    }
}
