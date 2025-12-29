<main class="pt-24 pb-12">
  <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="text-center mb-8">
      <div class="flex items-center justify-center space-x-3 mb-4">
        <span class="material-symbols-outlined text-neon-green text-4xl" data-sound="select">leaderboard</span>
        <h1 class="font-orbitron text-4xl font-black neon-text">PERINGKAT EDUTK</h1>
      </div>
      <p class="text-gray-400 font-mono">Para pejuang cyber terbaik berdasarkan penguasaan pengetahuan</p>
    </div>

    <!-- Filter -->
    <div class="flex justify-center mb-8">
          <div id="category-filters" class="flex flex-wrap justify-center gap-2 bg-card-bg rounded-lg p-2">
            <button data-category="" data-sound="select" class="filter-btn px-4 py-2 rounded-md font-mono text-sm bg-neon-green text-cyber-bg">Semua</button>
          </div>
        </div>

    <!-- Tabel Papan Peringkat -->
    <div class="bg-card-bg rounded-xl overflow-hidden neon-box">
      <div id="leaderboard-loading" class="leaderboard-loading space-y-3 p-6 hidden" aria-hidden="true">
        <?php for ($i = 0; $i < 4; $i++): ?>
        <div class="skeleton-row">
          <span class="skeleton-box w-10 h-4"></span>
          <span class="skeleton-box flex-1 h-4"></span>
          <span class="skeleton-box w-16 h-4"></span>
        </div>
        <?php endfor; ?>
      </div>
      <div id="leaderboard-content">
        <div class="overflow-x-auto">
        <table class="w-full table-auto min-w-[520px]">
          <thead class="bg-gray-700/20">
            <tr>
              <th class="px-6 py-4 text-left font-orbitron font-bold whitespace-nowrap">Peringkat</th>
              <th class="px-6 py-4 text-left font-orbitron font-bold whitespace-nowrap">Peserta</th>
              <th class="px-6 py-4 text-left font-orbitron font-bold whitespace-nowrap">Skor</th>
              <th class="px-6 py-4 text-left font-orbitron font-bold whitespace-nowrap">Kategori</th>
            </tr>
          </thead>
          <tbody id="leaderboard-tbody" class="divide-y divide-border-color"></tbody>
        </table>
        </div>
      </div>
    </div>

    <!-- Statistik User -->
    <div class="mt-8 bg-card-bg rounded-xl p-6 neon-box">
      <h3 class="font-orbitron text-xl font-bold mb-4 flex items-center justify-center">
        <span class="material-symbols-outlined text-neon-green mr-2">person</span>
        Performa Kamu
      </h3>
      <div id="user-stats-loading" class="user-stats-loading grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6 text-center hidden" aria-hidden="true">
        <?php for ($i = 0; $i < 4; $i++): ?>
        <div class="space-y-2">
          <div class="skeleton-box mx-auto h-6 w-24"></div>
          <div class="skeleton-box mx-auto h-4 w-32"></div>
        </div>
        <?php endfor; ?>
      </div>
      <div id="user-stats-content">
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6 text-center">
        <div>
          <div id="user-rank" class="text-2xl font-orbitron font-bold text-neon-green mb-1">--</div>
          <div class="text-sm text-gray-400 font-mono">Peringkat Saat Ini</div>
        </div>
        <div>
          <div id="user-best-score" class="text-2xl font-orbitron font-bold text-neon-yellow mb-1">--%</div>
          <div class="text-sm text-gray-400 font-mono">Skor Terbaik</div>
        </div>
        <div>
          <div id="user-quizzes-completed" class="text-2xl font-orbitron font-bold text-neon-green mb-1">--</div>
          <div class="text-sm text-gray-400 font-mono">Kuis Selesai</div>
        </div>
        <div>
          <div id="user-study-time" class="text-2xl font-orbitron font-bold text-neon-yellow mb-1">--</div>
          <div class="text-sm text-gray-400 font-mono">Waktu Belajar</div>
        </div>
      </div>
      </div>
    </div>
  </div>
</main>

<?php include __DIR__ . '/shared-user-modal.php'; ?>
