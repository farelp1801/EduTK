<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$activePage = $activePage ?? '';

function is_active_nav(string $page, string $activePage): string
{
    return $page === $activePage ? ' nav-active' : '';
}
?>
<nav class="fixed top-0 left-0 right-0 z-50 bg-card-bg/90 backdrop-blur-lg border-b border-border-color">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between h-16">
      <!-- Logo -->
      <a
        href="main.php?page=dashboard"
        class="flex items-center space-x-3 focus:outline-none focus-visible:ring-2 focus-visible:ring-neon-green rounded-md px-1"
        data-sound="click"
        data-spa-link="true"
        data-nav-key="main"
      >
        <img src="assets/images/logo.png" alt="Logo EDUTK" class="h-8 md:h-10 w-auto" />
        <span class="font-orbitron font-bold text-2xl md:text-3xl neon-text tracking-tight">EDUTK</span>
      </a>

      <!-- Navigation -->
      <div class="hidden md:flex items-center space-x-8">
        <a
          href="main.php?page=dashboard"
          data-sound="click"
          data-spa-link="true"
          data-nav-key="main"
          class="nav-link<?= is_active_nav('main', $activePage); ?> px-3 py-2 text-sm font-medium hover:text-neon-green transition-colors"
        >Beranda</a>
        <a
          href="main.php?page=leaderboard"
          data-sound="click"
          data-spa-link="true"
          data-nav-key="leaderboard"
          class="nav-link<?= is_active_nav('leaderboard', $activePage); ?> px-3 py-2 text-sm font-medium hover:text-neon-green transition-colors"
        >Papan Peringkat</a>
        <a
          href="main.php?page=about"
          data-sound="click"
          data-spa-link="true"
          data-nav-key="about"
          class="nav-link<?= is_active_nav('about', $activePage); ?> px-3 py-2 text-sm font-medium hover:text-neon-green transition-colors"
        >Tentang</a>
      </div>

      <!-- User Menu -->
      <div class="flex items-center space-x-2 md:space-x-4">
        <span class="text-sm font-mono hidden sm:inline">
          Selamat datang,
          <span id="username" class="text-neon-green neon-text"></span>
        </span>

        <button id="openUserModal" data-sound="click" class="flex items-center space-x-1 h-10 px-3 py-2 text-sm bg-neon-green/20 text-neon-green rounded-md hover:bg-neon-green/30 transition-colors">
          <i class="fas fa-user-check"></i>
        </button>

        <a
          id="admin-dashboard-btn"
          href="admin/dashboard.php"
          class="hidden px-3 py-2 h-10 text-sm bg-neon-green/20 text-neon-green rounded-md hover:bg-neon-green/30 transition-colors"
          data-sound="click"
          data-admin-visible-class="md:inline-flex"
          aria-hidden="true"
        >
          <span class="flex items-center gap-1">
            <i class="fas fa-shield-halved"></i>
            <span>Admin</span>
          </span>
        </a>

        <button id="logout-btn" data-sound="click" class="flex items-center space-x-1 h-10 px-3 py-2 text-sm bg-red-500/20 text-red-400 rounded-md hover:bg-red-500/30 transition-colors">
          <span class="material-symbols-outlined text-sm">logout</span>
        </button>
      </div>

      <!-- Mobile -->
      <button id="toggleMenu" data-sound="click" class="md:hidden flex items-center justify-center p-2 text-neon-green hover:bg-neon-green/20 rounded-md transition">
        <i class="fas fa-bars text-xl"></i>
      </button>
    </div>
  </div>
</nav>

<!-- Mobile Menu -->
<div id="mobileMenu" class="hidden fixed inset-0 bg-card-bg/95 backdrop-blur-lg z-40 flex flex-col items-center justify-center space-y-6 text-white md:hidden">
  <a href="main.php?page=dashboard" data-sound="click" data-spa-link="true" data-nav-key="main" class="text-lg hover:text-neon-green">Beranda</a>
  <a href="main.php?page=leaderboard" data-sound="click" data-spa-link="true" data-nav-key="leaderboard" class="text-lg hover:text-neon-green">Papan Peringkat</a>
  <a href="main.php?page=about" data-sound="click" data-spa-link="true" data-nav-key="about" class="text-lg hover:text-neon-green">Tentang</a>
  <a
    id="admin-dashboard-mobile"
    href="admin/dashboard.php"
    class="hidden text-lg hover:text-neon-green"
    data-sound="click"
    data-admin-visible-class="flex"
    aria-hidden="true"
  >
    Admin
  </a>
</div>
