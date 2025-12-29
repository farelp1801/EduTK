<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!function_exists('admin_root_path')) {
    function admin_root_path(): string
    {
        static $root = null;

        if ($root === null) {
            $root = dirname(__DIR__, 2);
        }

        return $root;
    }
}

if (!function_exists('admin_cache_bust_uri')) {
    function admin_cache_bust_uri(string $uri, string $relativePath): string
    {
        static $versions = [];

        $cleanRelative = ltrim(str_replace('\\', '/', $relativePath), '/');

        if (!isset($versions[$cleanRelative])) {
            $absolute = admin_root_path() . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $cleanRelative);
            $versions[$cleanRelative] = is_file($absolute) ? (string) filemtime($absolute) : (string) time();
        }

        $separator = strpos($uri, '?') === false ? '?' : '&';

        return $uri . $separator . 'v=' . $versions[$cleanRelative];
    }
}

if (!function_exists('admin_escape')) {
    function admin_escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('admin_public_path')) {
    function admin_public_path(string $path): string
    {
        if (preg_match('#^(?:https?:)?//#i', $path) === 1) {
            return $path;
        }

        $uri = '../' . ltrim($path, '/');

        return admin_cache_bust_uri($uri, $path);
    }
}

if (!function_exists('admin_script_path')) {
    function admin_script_path(string $path): string
    {
        $relative = ltrim($path, '/');
        $uri = 'js/' . $relative;
        $diskPath = 'admin/' . $uri;

        return admin_cache_bust_uri($uri, $diskPath);
    }
}

if (!function_exists('admin_str_starts_with')) {
    function admin_str_starts_with(string $haystack, string $needle): bool
    {
        if ($needle === '') {
            return true;
        }

        return strncmp($haystack, $needle, strlen($needle)) === 0;
    }
}

if (!function_exists('admin_nav_items')) {
    function admin_nav_items(): array
    {
        return [
            [
                'key' => 'dashboard',
                'label' => 'Dashboard',
                'icon' => 'fas fa-chart-line',
                'href' => 'dashboard.php?page=dashboard',
            ],
            [
                'key' => 'materi',
                'label' => 'Materi',
                'icon' => 'fas fa-book',
                'href' => 'dashboard.php?page=materi',
            ],
            [
                'key' => 'pengguna',
                'label' => 'Pengguna',
                'icon' => 'fas fa-users',
                'href' => 'dashboard.php?page=pengguna',
            ],
            [
                'key' => 'kuis',
                'label' => 'Kuis',
                'icon' => 'fas fa-clipboard-question',
                'href' => 'dashboard.php?page=kuis',
            ],
            [
                'key' => 'laporan',
                'label' => 'Laporan',
                'icon' => 'fas fa-chart-bar',
                'href' => 'dashboard.php?page=laporan',
            ],
        ];
    }
}

if (!function_exists('admin_render_nav')) {
    function admin_render_nav(string $activeKey): string
    {
        $items = admin_nav_items();
        $links = [];

        foreach ($items as $item) {
        $isActive = $item['key'] === $activeKey;
        $classes = [
            'menu-link',
            'flex',
            'items-center',
            'gap-3',
            'px-3',
            'py-2',
            'md:px-4',
            'md:py-3',
            'rounded-lg',
            'mb-2',
            'transition-all',
            'duration-300',
            'hover:bg-card-bg/50',
            'hover:text-neon-green',
            'text-sm',
            'md:text-base',
        ];

        if ($isActive) {
            $classes[] = 'neon-text';
            $classes[] = 'bg-card-bg/40';
            $classes[] = 'ring-1';
            $classes[] = 'ring-neon-green/40';
        } else {
            $classes[] = 'text-gray-400';
        }

        $links[] = sprintf(
                '<a href="%s" class="%s" data-admin-link="%s"><i class="%s w-5"></i><span>%s</span></a>',
                admin_escape($item['href']),
                admin_escape(implode(' ', $classes)),
                admin_escape($item['key']),
                admin_escape($item['icon']),
                admin_escape($item['label'])
            );
        }

        return implode("\n        ", $links);
    }
}

if (!function_exists('admin_page_start')) {
    function admin_page_start(array $options = []): void
    {
        $title = $options['title'] ?? 'EDUTK Admin';
        $active = $options['active'] ?? '';
        $heading = $options['heading'] ?? 'EDUTK Admin';
        $bodyClass = $options['bodyClass'] ?? 'bg-cyber-bg text-white font-mono';
        if (strpos($bodyClass, 'is-preload') === false) {
            $bodyClass .= ' is-preload';
        }
        if (strpos($bodyClass, 'admin-data-pending') === false) {
            $bodyClass .= ' admin-data-pending';
        }
        $bodyClass = trim($bodyClass);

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
    <title><?= admin_escape($title); ?></title>
    <style>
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
      body.admin-data-pending [data-admin-stat] {
        opacity: 0;
      }
      body.admin-data-ready [data-admin-stat] {
        opacity: 1;
        transition: opacity 0.15s ease-in;
      }
      #admin-app-view {
        opacity: 1;
        transition: opacity 0.35s ease;
      }
      #admin-app-view.admin-view-hidden {
        opacity: 0;
      }
    </style>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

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
    <script src="<?= admin_escape(admin_public_path('assets/js/tailwind.js')); ?>"></script>
    <link rel="icon" type="image/png" href="<?= admin_escape(admin_public_path('assets/images/logo.png')); ?>" />
    <link rel="stylesheet" href="<?= admin_escape(admin_public_path('assets/css/style.css')); ?>" />
  </head>
  <body class="<?= admin_escape($bodyClass); ?>">
    <div id="overlay" class="hidden fixed inset-0 bg-black/50 z-30 lg:hidden"></div>

    <aside id="sidebar" class="fixed top-0 left-0 h-screen w-52 sm:w-64 max-w-[85vw] bg-card-bg border-r border-border-color z-40 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 flex flex-col overflow-hidden">
      <div class="flex-1 overflow-y-auto">
        <div class="p-4 sm:p-6">
          <a href="../main.php" class="inline-flex items-center gap-2">
            <img src="<?= admin_escape(admin_public_path('assets/images/logo.png')); ?>" alt="Logo EDUTK" class="h-9 w-auto neon-glow" />
            <span class="text-2xl font-orbitron font-bold neon-text">EDUTK</span>
          </a>
          <p class="text-xs text-gray-400 mt-1">Admin Dashboard</p>
        </div>

        <nav class="px-4 pb-4">
          <?= admin_render_nav($active); ?>
        </nav>
      </div>

      <div class="mt-auto px-4 pb-4 pt-3 border-t border-border-color flex-shrink-0">
        <div class="flex items-center gap-3 mb-4">
          <div class="w-10 h-10 rounded-full bg-neon-green/20 flex items-center justify-center">
            <i class="fas fa-user text-neon-green"></i>
          </div>
          <div>
            <p id="adminSidebarName" class="text-sm font-semibold">Admin</p>
            <p id="adminSidebarRole" class="text-xs text-gray-400">Super Admin</p>
          </div>
        </div>
        <div class="flex flex-col gap-2">
          <a href="../main.php" class="inline-flex w-full items-center justify-center gap-2 h-10 px-4 bg-card-bg border border-border-color rounded-lg text-sm hover:border-neon-green hover:text-neon-green transition lg:hidden" data-sound="click">
            <i class="fas fa-globe"></i>
            <span>Lihat Situs</span>
          </a>
          <button id="logoutBtnSidebar" type="button" class="inline-flex w-full items-center justify-center gap-2 bg-card-bg border border-border-color rounded-lg px-4 py-2 hover:bg-neon-green/10 transition lg:hidden" data-sound="click">
            <i class="fas fa-sign-out-alt text-neon-green"></i>
            <span class="text-white font-semibold">Logout</span>
          </button>
        </div>
      </div>
    </aside>

    <div class="lg:ml-64">
      <header class="bg-card-bg border-b border-border-color px-4 py-3 sm:px-6 sm:py-4">
        <div class="flex items-center justify-between h-14 md:h-16">
          <div class="flex items-center gap-4">
            <button id="toggleSidebar" type="button" class="lg:hidden text-neon-green p-2 rounded hover:bg-neon-green/20 transition" data-sound="click">
              <i class="fas fa-bars text-2xl"></i>
            </button>
            <div class="flex items-center gap-3">
              <img src="<?= admin_escape(admin_public_path('assets/images/logo.png')); ?>" alt="Logo EDUTK" class="hidden sm:block h-9 w-auto neon-glow" />
              <h2 class="text-xl font-orbitron font-black neon-text"><?= admin_escape($heading); ?></h2>
            </div>
          </div>

          <div class="flex items-center gap-3">
            <span id="adminWelcome" class="hidden xl:flex items-center gap-2 text-sm text-gray-300 font-mono">
              <i class="fas fa-circle text-[8px] text-neon-green"></i>
              <span>Halo, Admin</span>
            </span>
            <a href="../main.php" class="hidden lg:inline-flex items-center gap-2 h-10 px-4 bg-card-bg border border-border-color rounded-lg text-sm hover:border-neon-green hover:text-neon-green transition" data-sound="click">
              <i class="fas fa-globe"></i>
              <span>Lihat Situs</span>
            </a>
            <button id="logoutBtn" type="button" class="hidden lg:inline-flex items-center gap-2 bg-card-bg border border-border-color rounded-lg px-4 py-2 hover:bg-neon-green/10 transition" data-sound="click">
              <i class="fas fa-sign-out-alt text-neon-green"></i>
              <span class="text-white font-semibold">Logout</span>
            </button>
          </div>
        </div>
      </header>
<?php
    }
}

if (!function_exists('admin_page_end')) {
    function admin_page_end(array $options = []): void
    {
        $vendorScripts = $options['vendorScripts'] ?? [];
        $pageScripts = $options['scripts'] ?? [];

        ?>
    </div>

    <div id="logoutModal" class="hidden fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center z-50">
      <div class="bg-card-bg border border-border-color rounded-lg w-full max-w-md p-6 relative">
        <button id="closeLogoutModal" type="button" class="absolute top-3 right-3 text-gray-400 hover:text-neon-yellow transition">
          <i class="fas fa-times text-xl"></i>
        </button>

        <h2 class="text-2xl font-orbitron font-bold text-neon-green mb-4">Konfirmasi Logout</h2>
        <p class="text-gray-300 mb-6">Apakah kamu yakin ingin keluar dari akun admin?</p>

        <div class="flex justify-end gap-4">
          <button id="cancelLogout" type="button" class="bg-gray-500 text-white font-bold rounded-lg px-4 py-2 hover:bg-gray-600 transition">Batal</button>
          <button id="confirmLogout" type="button" class="bg-neon-green text-cyber-bg font-bold rounded-lg px-4 py-2 hover:bg-neon-green/80 transition">Logout</button>
        </div>
      </div>
    </div>

    <script src="<?= admin_escape(admin_script_path('admin-core.js')); ?>"></script>
<?php foreach ($vendorScripts as $script): ?>
<?php admin_render_script_tag($script); ?>
<?php endforeach; ?>
    <script src="<?= admin_escape(admin_script_path('main.js')); ?>"></script>
<?php foreach ($pageScripts as $script): ?>
<?php admin_render_script_tag($script); ?>
<?php endforeach; ?>
  </body>
</html>
<?php
    }
}

if (!function_exists('admin_render_script_tag')) {
    function admin_render_script_tag($script): void
    {
        if (is_string($script)) {
            $src = trim($script);
            $isExternal = preg_match('#^(?:https?:)?//#', $src) === 1;

            if (!$isExternal) {
                if (!admin_str_starts_with($src, 'js/')) {
                    $src = admin_script_path($src);
                } else {
                    $src = admin_cache_bust_uri($src, 'admin/' . ltrim($src, '/'));
                }
            }

            echo '    <script src="' . admin_escape($src) . '"></script>' . PHP_EOL;
            return;
        }

        if (is_array($script) && isset($script['src'])) {
            $src = trim($script['src']);
            $isExternal = preg_match('#^(?:https?:)?//#', $src) === 1;
            if (!$isExternal) {
                if (!admin_str_starts_with($src, 'js/')) {
                    $src = admin_script_path($src);
                } else {
                    $src = admin_cache_bust_uri($src, 'admin/' . ltrim($src, '/'));
                }
            }

            $attributes = $script['attrs'] ?? [];
            $attrsString = '';
            foreach ($attributes as $key => $value) {
                $attrsString .= ' ' . admin_escape($key) . '="' . admin_escape($value) . '"';
            }

            echo '    <script src="' . admin_escape($src) . '"' . $attrsString . '></script>' . PHP_EOL;
        }
    }
}
