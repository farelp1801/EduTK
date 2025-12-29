<?php

declare(strict_types=1);

require __DIR__ . '/../includes/admin/layout.php';

/**
 * Map of admin SPA pages with their metadata.
 *
 * @var array<string,array{title:string,heading:string,view:string,scripts?:array,vendorScripts?:array}>
 */
$adminPages = [
    'dashboard' => [
        'title' => 'Dashboard - EDUTK Admin',
        'heading' => 'Admin Dashboard - EDUTK',
        'view' => __DIR__ . '/views/dashboard.php',
        'scripts' => ['dashboard.js'],
    ],
    'materi' => [
        'title' => 'Materi - EDUTK Admin',
        'heading' => 'Manajemen Materi - EDUTK',
        'view' => __DIR__ . '/views/materi.php',
        'scripts' => ['materi.js'],
    ],
    'pengguna' => [
        'title' => 'Pengguna - EDUTK Admin',
        'heading' => 'Manajemen Pengguna - EDUTK',
        'view' => __DIR__ . '/views/pengguna.php',
        'scripts' => ['pengguna.js'],
    ],
    'kuis' => [
        'title' => 'Kuis - EDUTK Admin',
        'heading' => 'Bank Soal & Kuis - EDUTK',
        'view' => __DIR__ . '/views/kuis.php',
        'scripts' => ['kuis.js'],
    ],
    'laporan' => [
        'title' => 'Laporan - EDUTK Admin',
        'heading' => 'Laporan & Analitik - EDUTK',
        'view' => __DIR__ . '/views/laporan.php',
        'scripts' => ['laporan.js'],
        'vendorScripts' => [
            [
                'src' => 'https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js',
                'attrs' => [
                    'crossorigin' => 'anonymous',
                    'referrerpolicy' => 'no-referrer',
                ],
            ],
            'chart.js',
        ],
    ],
];

$requested = strtolower($_GET['page'] ?? 'dashboard');

if (!isset($adminPages[$requested])) {
    http_response_code(404);
    $requested = 'dashboard';
}

$currentPage = $adminPages[$requested];
$viewFile = $currentPage['view'];

if (!is_file($viewFile)) {
    http_response_code(500);
    echo 'Halaman admin tidak ditemukan.';
    exit;
}

$pageScripts = array_values(array_filter(array_map('admin_normalize_script_meta', $currentPage['scripts'] ?? [])));
$vendorScripts = array_values(array_filter(array_map('admin_normalize_script_meta', $currentPage['vendorScripts'] ?? [])));
$isFragment = isset($_GET['fragment']) && $_GET['fragment'] === '1';

if ($isFragment) {
    admin_render_fragment($viewFile, $requested, $pageScripts, $vendorScripts);
    return;
}

admin_page_start([
    'title' => $currentPage['title'],
    'active' => $requested,
    'heading' => $currentPage['heading'],
]);
?>
<script>
  window.__EDUTK_ADMIN_PAGE = <?= json_encode($requested, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
</script>
<div
  id="admin-app-view"
  data-page="<?= admin_escape($requested); ?>"
  data-scripts='<?= admin_escape(json_encode($pageScripts, JSON_UNESCAPED_SLASHES)); ?>'
  data-vendors='<?= admin_escape(json_encode($vendorScripts, JSON_UNESCAPED_SLASHES)); ?>'
>
<?php include $viewFile; ?>
</div>
<?php
admin_page_end([
    'vendorScripts' => $currentPage['vendorScripts'] ?? [],
    'scripts' => array_merge(['admin-app.js'], $currentPage['scripts'] ?? []),
]);

/**
 * Normalize script definitions into arrays with resolved src + attributes.
 *
 * @param string|array $entry
 */
function admin_normalize_script_meta($entry): ?array
{
    if (is_string($entry)) {
        return ['src' => admin_script_path($entry)];
    }

    if (is_array($entry) && isset($entry['src'])) {
        $src = trim((string) $entry['src']);
        $attrs = $entry['attrs'] ?? [];
        $isExternal = preg_match('#^(?:https?:)?//#i', $src) === 1;

        if (!$isExternal) {
            if (!admin_str_starts_with($src, 'js/')) {
                $src = admin_script_path($src);
            } else {
                $src = admin_cache_bust_uri($src, 'admin/' . ltrim($src, '/'));
            }
        }

        $meta = ['src' => $src];
        if (!empty($attrs) && is_array($attrs)) {
            $meta['attrs'] = $attrs;
        }

        return $meta;
    }

    return null;
}

/**
 * Render fragment payload for SPA navigation.
 *
 * @param array<int,array<string,mixed>> $scripts
 * @param array<int,array<string,mixed>> $vendors
 */
function admin_render_fragment(string $viewFile, string $pageKey, array $scripts, array $vendors): void
{
    ob_start();
    include $viewFile;
    $markup = trim((string) ob_get_clean());

    header('Content-Type: text/html; charset=utf-8');
    echo '<div data-admin-fragment="1" data-page="' . admin_escape($pageKey) . '"';
    echo ' data-scripts=\'' . admin_escape(json_encode($scripts, JSON_UNESCAPED_SLASHES)) . '\'';
    echo ' data-vendors=\'' . admin_escape(json_encode($vendors, JSON_UNESCAPED_SLASHES)) . '\'>';
    echo $markup;
    echo '</div>';
}
