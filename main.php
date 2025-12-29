<?php

require __DIR__ . '/includes/site/layout.php';

$page = strtolower($_GET['page'] ?? 'dashboard');
$allowedPages = ['dashboard', 'leaderboard', 'video', 'result', 'about'];

if (!in_array($page, $allowedPages, true)) {
    http_response_code(404);
    $page = 'dashboard';
}

$isFragment = isset($_GET['fragment']) && $_GET['fragment'] === '1';

$titleMap = [
    'dashboard' => 'EduTK - Dashboard Pembelajaran',
    'leaderboard' => 'EduTK - Papan Peringkat',
    'video' => 'EduTK - Video & Kuis',
    'result' => 'EduTK - Hasil Kuis',
    'about' => 'EduTK - Tentang Kami',
];

$navActive = match ($page) {
    'leaderboard' => 'leaderboard',
    'about' => 'about',
    default => '',
};

$viewMap = [
    'dashboard' => __DIR__ . '/views/dashboard.php',
    'leaderboard' => __DIR__ . '/views/leaderboard.php',
    'video' => __DIR__ . '/views/video.php',
    'result' => __DIR__ . '/views/result.php',
    'about' => __DIR__ . '/views/about.php',
];

$viewFile = $viewMap[$page] ?? $viewMap['dashboard'];
if ($isFragment) {
    include $viewFile;
    return;
}

site_page_start([
    'title' => $titleMap[$page] ?? 'EduTK',
    'active' => $navActive,
]);
?>
<script>
  window.__EDUTK_PAGE = <?= json_encode($page, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
</script>
<div id="app-view" class="app-view transition-opacity duration-200 ease-out" data-page="<?= site_escape($page); ?>">
<?php include $viewFile; ?>
</div>
<?php
site_page_end();
