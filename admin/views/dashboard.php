<main class="p-4 md:p-6">
  <!-- Stats Cards -->
  <div class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-8">
    <!-- Total Pengguna -->
    <div class="neon-card bg-card-bg border border-border-color rounded-lg p-6 hover-neon transition-all duration-300">
      <div class="flex items-center justify-between mb-4">
        <div class="w-12 h-12 rounded-lg bg-neon-green/10 flex items-center justify-center">
          <i class="fas fa-users text-neon-green text-2xl"></i>
        </div>
        <span class="text-xs text-neon-green bg-neon-green/10 px-2 py-1 rounded whitespace-nowrap" id="stat-total-admins-label" data-admin-stat>Admin Aktif</span>
      </div>
      <h3 class="text-gray-400 text-sm mb-1">Total Pengguna</h3>
      <p id="stat-total-users" data-admin-stat class="text-3xl font-orbitron font-bold text-neon-green">0</p>
      <p class="text-xs text-gray-400 mt-2" id="stat-role-breakdown" data-admin-stat>Admin: 0 &middot; Pelajar: 0</p>
    </div>

    <!-- Total Materi -->
    <div class="neon-card bg-card-bg border border-border-color rounded-lg p-6 hover-neon transition-all duration-300">
      <div class="flex items-center justify-between mb-4">
        <div class="w-12 h-12 rounded-lg bg-blue-500/10 flex items-center justify-center">
          <i class="fas fa-book text-blue-400 text-2xl"></i>
        </div>
      </div>
      <h3 class="text-gray-400 text-sm mb-1">Total Materi</h3>
      <p id="stat-total-videos" data-admin-stat class="text-3xl font-orbitron font-bold text-blue-400">0</p>
      <p class="text-xs text-gray-400 mt-2" id="stat-total-categories" data-admin-stat>Kategori: 0</p>
    </div>

    <!-- Total Kuis -->
    <div class="neon-card bg-card-bg border border-border-color rounded-lg p-6 hover-neon transition-all duration-300">
      <div class="flex items-center justify-between mb-4">
        <div class="w-12 h-12 rounded-lg bg-neon-yellow/10 flex items-center justify-center">
          <i class="fas fa-clipboard-question text-neon-yellow text-2xl"></i>
        </div>
      </div>
      <h3 class="text-gray-400 text-sm mb-1">Total Kuis</h3>
      <p id="stat-total-questions" data-admin-stat class="text-3xl font-orbitron font-bold text-neon-yellow">0</p>
    </div>

    <!-- Laporan Selesai -->
    <div class="neon-card bg-card-bg border border-border-color rounded-lg p-6 hover-neon transition-all duration-300">
      <div class="flex items-center justify-between mb-4">
        <div class="w-12 h-12 rounded-lg bg-purple-500/10 flex items-center justify-center">
          <i class="fas fa-chart-bar text-purple-400 text-2xl"></i>
        </div>
      </div>
      <h3 class="text-gray-400 text-sm mb-1">Aktivitas Kuis</h3>
      <p id="stat-total-attempts" data-admin-stat class="text-3xl font-orbitron font-bold text-purple-400">0</p>
      <p id="stat-average-score" data-admin-stat class="text-xs text-gray-400 mt-2">Rata-rata skor: 0%</p>
    </div>
  </div>

  <!-- Recent Activity -->
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Aktivitas Terbaru -->
    <div class="bg-card-bg border border-border-color rounded-lg p-6">
      <h3 class="text-lg font-orbitron font-bold mb-4 text-neon-green">Aktivitas Terbaru</h3>
      <div id="recent-activities" class="space-y-4 text-sm text-gray-300"></div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-card-bg border border-border-color rounded-lg p-6">
      <h3 class="text-lg font-orbitron font-bold mb-4 text-neon-green">Quick Actions</h3>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <a
          href="dashboard.php?page=materi"
          data-admin-link="materi"
          data-sound="click"
          class="relative overflow-hidden rounded-xl border border-neon-green/40 bg-gradient-to-r from-neon-green/25 via-transparent to-transparent p-5 transition transform hover:-translate-y-1 hover:border-neon-green/60 group shadow-lg shadow-neon-green/15"
        >
          <span class="absolute -top-10 -right-10 h-24 w-24 rounded-full bg-neon-green/15 group-hover:bg-neon-green/25 transition"></span>
          <div class="relative flex items-center justify-between">
            <span class="text-sm text-neon-green font-mono tracking-widest uppercase">Kelola Materi</span>
            <i class="fas fa-book-open text-neon-green"></i>
          </div>
          <p class="relative mt-4 text-base text-gray-200 font-mono leading-relaxed">
            Tambahkan video baru, kelola kategori, dan pastikan materi selalu relevan.
          </p>
          <span class="relative mt-5 inline-flex items-center gap-2 text-sm font-semibold px-4 py-2 rounded-lg bg-neon-green text-black shadow-lg shadow-neon-green/40">
            Buka Materi
            <i class="fas fa-arrow-right text-black"></i>
          </span>
        </a>
        <a
          href="dashboard.php?page=kuis"
          data-admin-link="kuis"
          data-sound="click"
          class="relative overflow-hidden rounded-xl border border-neon-yellow/40 bg-gradient-to-r from-neon-yellow/25 via-transparent to-transparent p-5 transition transform hover:-translate-y-1 hover:border-neon-yellow/60 group shadow-lg shadow-neon-yellow/15"
        >
          <span class="absolute -top-12 -right-6 h-28 w-28 rounded-full bg-neon-yellow/15 group-hover:bg-neon-yellow/25 transition"></span>
          <div class="relative flex items-center justify-between">
            <span class="text-sm text-neon-yellow font-mono tracking-widest uppercase">Kelola Kuis</span>
            <i class="fas fa-clipboard-list text-neon-yellow"></i>
          </div>
          <p class="relative mt-4 text-base text-gray-200 font-mono leading-relaxed">
            Susun bank soal, revisi pertanyaan, dan atur jawaban untuk evaluasi adaptif.
          </p>
          <span class="relative mt-5 inline-flex items-center gap-2 text-sm font-semibold px-4 py-2 rounded-lg bg-neon-yellow text-black shadow-lg shadow-neon-yellow/40">
            Atur Kuis
            <i class="fas fa-arrow-right text-black"></i>
          </span>
        </a>
        <a
          href="dashboard.php?page=pengguna"
          data-admin-link="pengguna"
          data-sound="click"
          class="relative overflow-hidden rounded-xl border border-blue-400/40 bg-gradient-to-r from-blue-500/25 via-transparent to-transparent p-5 transition transform hover:-translate-y-1 hover:border-blue-300/60 group shadow-lg shadow-blue-500/15"
        >
          <span class="absolute -top-12 -right-4 h-28 w-28 rounded-full bg-blue-500/15 group-hover:bg-blue-400/25 transition"></span>
          <div class="relative flex items-center justify-between">
            <span class="text-sm text-blue-300 font-mono tracking-widest uppercase">Kelola Pengguna</span>
            <i class="fas fa-user-gear text-blue-300"></i>
          </div>
          <p class="relative mt-4 text-base text-gray-200 font-mono leading-relaxed">
            Pantau aktivitas admin dan pelajar, atur peran, dan bantu reset akses akun.
          </p>
          <span class="relative mt-5 inline-flex items-center gap-2 text-sm font-semibold px-4 py-2 rounded-lg bg-blue-500 text-white shadow-lg shadow-blue-500/30">
            Buka Pengguna
            <i class="fas fa-arrow-right text-white"></i>
          </span>
        </a>
        <a
          href="dashboard.php?page=laporan"
          data-admin-link="laporan"
          data-sound="click"
          class="relative overflow-hidden rounded-xl border border-purple-400/40 bg-gradient-to-r from-purple-500/25 via-transparent to-transparent p-5 transition transform hover:-translate-y-1 hover:border-purple-300/60 group shadow-lg shadow-purple-500/15"
        >
          <span class="absolute -top-10 -right-8 h-28 w-28 rounded-full bg-purple-500/15 group-hover:bg-purple-400/25 transition"></span>
          <div class="relative flex items-center justify-between">
            <span class="text-sm text-purple-300 font-mono tracking-widest uppercase">Lihat Laporan</span>
            <i class="fas fa-chart-pie text-purple-300"></i>
          </div>
          <p class="relative mt-4 text-base text-gray-200 font-mono leading-relaxed">
            Analisis performa pembelajaran, distribusi kategori, dan tren kuis secara menyeluruh.
          </p>
          <span class="relative mt-5 inline-flex items-center gap-2 text-sm font-semibold px-4 py-2 rounded-lg bg-purple-500 text-white shadow-lg shadow-purple-500/30">
            Buka Laporan
            <i class="fas fa-arrow-right text-white"></i>
          </span>
        </a>
      </div>
    </div>
  </div>

  <!-- Quick Stats Summary -->
  <section class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
    <div class="bg-card-bg border border-border-color rounded-lg p-6 flex flex-col gap-4">
      <div class="flex items-center gap-3">
        <span class="w-10 h-10 rounded-lg bg-neon-green/15 flex items-center justify-center">
          <i class="fas fa-chart-line text-neon-green"></i>
        </span>
        <div>
          <p class="text-xs text-gray-400 font-mono uppercase tracking-wide">Pengguna Baru Bulan Ini</p>
          <p id="stat-user-growth" data-admin-stat class="text-2xl font-orbitron font-bold text-neon-green">0</p>
        </div>
      </div>
      <p class="text-sm text-gray-400 font-mono">Total akun baru yang berhasil registrasi dan aktif bulan ini.</p>
      <a href="dashboard.php?page=laporan" data-admin-link="laporan" class="inline-flex items-center gap-2 text-sm text-neon-green hover:text-white transition">
        Lihat detail laporan
        <i class="fas fa-arrow-right"></i>
      </a>
    </div>
    <div class="bg-card-bg border border-border-color rounded-lg p-6 flex flex-col gap-4">
      <div class="flex items-center gap-3">
        <span class="w-10 h-10 rounded-lg bg-neon-yellow/15 flex items-center justify-center">
          <i class="fas fa-clipboard-check text-neon-yellow"></i>
        </span>
        <div>
          <p class="text-xs text-gray-400 font-mono uppercase tracking-wide">Kuis Selesai Minggu Ini</p>
          <p id="stat-weekly-quizzes" data-admin-stat class="text-2xl font-orbitron font-bold text-neon-yellow">0</p>
        </div>
      </div>
      <p class="text-sm text-gray-400 font-mono">Total percobaan kuis yang diselesaikan selama 7 hari terakhir.</p>
      <a href="dashboard.php?page=kuis" data-admin-link="kuis" class="inline-flex items-center gap-2 text-sm text-neon-green hover:text-white transition">
        Kelola bank soal
        <i class="fas fa-arrow-right"></i>
      </a>
    </div>
    <div class="bg-card-bg border border-border-color rounded-lg p-6 flex flex-col gap-4">
      <div class="flex items-center gap-3">
        <span class="w-10 h-10 rounded-lg bg-blue-500/15 flex items-center justify-center">
          <i class="fas fa-layer-group text-blue-400"></i>
        </span>
        <div>
          <p class="text-xs text-gray-400 font-mono uppercase tracking-wide">Kategori Terpopuler</p>
          <p id="stat-top-category" data-admin-stat class="text-2xl font-orbitron font-bold text-blue-400">Belum ada data</p>
        </div>
      </div>
      <p class="text-sm text-gray-400 font-mono">Kategori dengan tingkat interaksi tertinggi berdasarkan percobaan kuis.</p>
      <a href="dashboard.php?page=materi" data-admin-link="materi" class="inline-flex items-center gap-2 text-sm text-neon-green hover:text-white transition">
        Optimalkan materi
        <i class="fas fa-arrow-right"></i>
      </a>
    </div>
  </section>
</main>
