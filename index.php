<?php

require __DIR__ . '/includes/site/layout.php';

site_page_start([
    'title' => 'EduTK - Platform Pembelajaran Teknik Komputer',
    'active' => 'index',
    'showNav' => false,
    'bodyClass' => 'min-h-screen bg-cyber-bg text-white overflow-x-hidden no-scrollbar'
]);
?>
<!-- Background Pattern -->
    <div class="fixed inset-0 pointer-events-none">
      <div class="absolute inset-0 cyber-grid opacity-10"></div>
      <div class="absolute inset-0 hero-gradient"></div>
    </div>

    <!-- Hero Section -->
    <div class="relative z-10 flex flex-col items-center justify-center min-h-[calc(100vh-160px)] md:min-h-screen px-5 py-8 md:py-16">
      <div class="text-center w-full max-w-5xl mx-auto space-y-6 px-2 sm:px-4 hero-welcome">
        <!-- Logo -->
        <div class="flex items-center justify-center space-x-4 md:space-x-6 mb-6 md:mb-10 reveal-up" data-reveal data-reveal-delay="0.05">
          <img src="assets/images/logo.png" alt="Logo EDU TK" class="h-12 md:h-24 w-auto animate-pulse-slow" />
          <div class="flex items-start leading-none">
            <h1 class="font-orbitron font-black text-4xl md:text-8xl neon-text tracking-tight">EDU</h1>
            <h1 class="font-orbitron font-black text-4xl md:text-8xl neon-text tracking-tight">TK</h1>
          </div>
        </div>

        <!-- Tagline -->
        <p class="text-base md:text-2xl font-mono mb-5 md:mb-10 flicker reveal-up max-w-3xl mx-auto" data-reveal data-reveal-delay="0.15">
          > Belajar Computer Engineering dengan cara interaktif, praktis, dan menyenangkan.
        </p>

        <!-- Features -->
        <div class="md:hidden space-y-3 mb-5">
          <div class="flex items-center gap-3 rounded-xl bg-card-bg/80 border border-neon-green/30 px-4 py-3 shadow-lg shadow-neon-green/10 reveal-up" data-reveal data-reveal-delay="0.25">
            <span class="material-symbols-outlined text-neon-green text-2xl shrink-0">play_circle</span>
            <div class="text-left">
              <h3 class="font-orbitron text-base mb-1">Video Pembelajaran</h3>
              <p class="text-xs text-gray-400 leading-relaxed">Belajar hardware & software melalui video interaktif.</p>
            </div>
          </div>
          <div class="flex items-center gap-3 rounded-xl bg-card-bg/80 border border-neon-green/30 px-4 py-3 shadow-lg shadow-neon-green/10 reveal-up" data-reveal data-reveal-delay="0.32">
            <span class="material-symbols-outlined text-neon-green text-2xl shrink-0">quiz</span>
            <div class="text-left">
              <h3 class="font-orbitron text-base mb-1">Kuis & Latihan</h3>
              <p class="text-xs text-gray-400 leading-relaxed">Soal adaptif siap menguji pemahamanmu.</p>
            </div>
          </div>
          <div class="flex items-center gap-3 rounded-xl bg-card-bg/80 border border-neon-green/30 px-4 py-3 shadow-lg shadow-neon-green/10 reveal-up" data-reveal data-reveal-delay="0.39">
            <span class="material-symbols-outlined text-neon-green text-2xl shrink-0">leaderboard</span>
            <div class="text-left">
              <h3 class="font-orbitron text-base mb-1">Progress & Leaderboard</h3>
              <p class="text-xs text-gray-400 leading-relaxed">Pantau perkembangan dan rebut posisi teratas.</p>
            </div>
          </div>
        </div>
        <div class="hidden md:grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8 mb-6 lg:mb-12">
          <div class="neon-box rounded-xl p-6 bg-card-bg border border-neon-green/25 shadow-lg shadow-neon-green/10 reveal-up" data-reveal data-reveal-delay="0.25">
            <span class="material-symbols-outlined text-neon-green text-4xl mb-4 block">play_circle</span>
            <h3 class="font-orbitron text-lg mb-2">Video Pembelajaran</h3>
            <p class="text-sm text-gray-400">Pelajari dasar hingga lanjutan Computer Engineering dengan video interaktif.</p>
          </div>
          <div class="neon-box rounded-xl p-6 bg-card-bg border border-neon-green/25 shadow-lg shadow-neon-green/10 reveal-up" data-reveal data-reveal-delay="0.32">
            <span class="material-symbols-outlined text-neon-green text-4xl mb-4 block">quiz</span>
            <h3 class="font-orbitron text-lg mb-2">Kuis & Latihan</h3>
            <p class="text-sm text-gray-400">Uji pemahamanmu dengan soal-soal seputar hardware, software, dan sistem komputer.</p>
          </div>
          <div class="neon-box rounded-xl p-6 bg-card-bg border border-neon-green/25 shadow-lg shadow-neon-green/10 reveal-up" data-reveal data-reveal-delay="0.39">
            <span class="material-symbols-outlined text-neon-green text-4xl mb-4 block">leaderboard</span>
            <h3 class="font-orbitron text-lg mb-2">Progress & Leaderboard</h3>
            <p class="text-sm text-gray-400">Pantau perkembangan belajar dan bersaing secara sehat dengan teman-temanmu.</p>
          </div>
        </div>

        <!-- CTA Button -->
        <button
          onclick="showLoginModal()"
          class="neon-btn px-6 py-3 md:px-8 md:py-4 rounded-lg font-orbitron font-bold text-base md:text-lg pulse-glow reveal-up"
          data-reveal
          data-reveal-delay="0.5"
          data-sound="start"
        >
          MULAI BELAJAR
        </button>
      </div>
    </div>

    <!-- Login/Register Modal -->
    <div id="auth-modal" class="fixed inset-0 bg-black/80 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
      <div class="glass rounded-xl max-w-md w-full max-h-[90vh] overflow-y-auto p-8 relative">
        <div class="text-center mb-8">
          <h2 class="font-orbitron text-2xl font-bold neon-text mb-2">AKSES EDUKASI</h2>
          <p class="text-gray-400">Masuk atau daftar untuk mulai belajar Computer Engineering</p>
        </div>

        <!-- Tab Buttons -->
        <div class="flex mb-6 bg-gray-800/20 rounded-lg p-1">
          <button onclick="switchAuthTab('login')" id="login-tab" class="flex-1 py-2 px-4 rounded-md font-mono text-sm transition-all auth-tab-active" data-sound="select">LOGIN</button>
          <button onclick="switchAuthTab('register')" id="register-tab" class="flex-1 py-2 px-4 rounded-md font-mono text-sm transition-all" data-sound="select">REGISTER</button>
        </div>

        <!-- Login Form -->
        <form id="login-form" class="space-y-4">
          <div>
            <label class="block text-sm font-mono mb-2">USERNAME</label>
            <input
              type="text"
              id="login-username"
              class="w-full px-4 py-3 bg-cyber-bg border border-border-color rounded-lg focus:border-neon-green focus:ring-1 focus:ring-neon-green outline-none transition-colors font-mono"
              placeholder="Enter username"
              required
            />
          </div>
          <div>
            <label class="block text-sm font-mono mb-2">PASSWORD</label>
            <input
              type="password"
              id="login-password"
              class="w-full px-4 py-3 bg-cyber-bg border border-border-color rounded-lg focus:border-neon-green focus:ring-1 focus:ring-neon-green outline-none transition-colors font-mono"
              placeholder="Enter password"
              required
            />
          </div>
        <button type="submit" class="w-full neon-btn py-3 rounded-lg font-orbitron font-bold" data-sound="submit">MASUK</button>
        </form>

        <!-- Register Form -->
        <form id="register-form" class="space-y-4 hidden">
          <div>
            <label class="block text-sm font-mono mb-2">USERNAME</label>
            <input
              type="text"
              id="register-username"
              class="w-full px-4 py-3 bg-cyber-bg border border-border-color rounded-lg focus:border-neon-green focus:ring-1 focus:ring-neon-green outline-none transition-colors font-mono"
              placeholder="Choose username"
              required
            />
          </div>
          <div>
            <label class="block text-sm font-mono mb-2">PASSWORD</label>
            <input
              type="password"
              id="register-password"
              class="w-full px-4 py-3 bg-cyber-bg border border-border-color rounded-lg focus:border-neon-green focus:ring-1 focus:ring-neon-green outline-none transition-colors font-mono"
              placeholder="Create password"
              required
            />
          </div>
          <div>
            <label class="block text-sm font-mono mb-2">CONFIRM PASSWORD</label>
            <input
              type="password"
              id="register-confirm"
              class="w-full px-4 py-3 bg-cyber-bg border border-border-color rounded-lg focus:border-neon-green focus:ring-1 focus:ring-neon-green outline-none transition-colors font-mono"
              placeholder="Confirm password"
              required
            />
          </div>
          <button type="submit" class="w-full neon-btn py-3 rounded-lg font-orbitron font-bold" data-sound="submit">DAFTAR</button>
        </form>

        <button onclick="hideAuthModal()" class="absolute top-4 right-4 text-gray-400 hover:text-white" data-sound="select">
          <span class="material-symbols-outlined">close</span>
        </button>
      </div>
    </div>
  <?php
site_page_end([
    'scripts' => [
        'assets/js/home.js',
    ],
]);
?>
