<main class="min-h-screen pt-20 pb-12">
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center">
      <div class="mb-8">
        <span class="material-symbols-outlined text-6xl text-neon-green mb-4 block" data-sound="select">verified</span>
        <h1 class="font-orbitron text-4xl font-black neon-text mb-4">KUIS SELESAI</h1>
        <p id="quiz-title" class="text-gray-400 font-mono">Kuis: Memuat...</p>
      </div>

      <div class="bg-card-bg rounded-xl p-8 neon-box mb-8">
        <div class="text-center">
          <div id="score-display" class="text-6xl font-orbitron font-black text-neon-green mb-4 neon-text">0/10</div>
          <div id="percentage-display" class="text-xl font-mono text-neon-yellow mb-4">0% AKURASI</div>
          <div class="h-2 bg-gray-700 rounded-full mb-6">
            <div id="progress-bar" class="h-2 bg-gradient-to-r from-neon-green to-neon-yellow rounded-full" style="width: 0%"></div>
          </div>
          <p id="feedback-message" class="text-lg font-mono flicker">Memuat umpan balik...</p>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-card-bg rounded-lg p-6 text-center">
          <span class="material-symbols-outlined text-neon-green text-3xl mb-2 block">check_circle</span>
          <div id="correct-count" class="text-2xl font-orbitron font-bold text-neon-green mb-1">0</div>
          <div class="text-sm text-gray-400 font-mono">Benar</div>
        </div>
        <div class="bg-card-bg rounded-lg p-6 text-center">
          <span class="material-symbols-outlined text-red-400 text-3xl mb-2 block">cancel</span>
          <div id="incorrect-count" class="text-2xl font-orbitron font-bold text-red-400 mb-1">0</div>
          <div class="text-sm text-gray-400 font-mono">Salah</div>
        </div>
        <div class="bg-card-bg rounded-lg p-6 text-center">
          <span class="material-symbols-outlined text-neon-yellow text-3xl mb-2 block">schedule</span>
          <div id="time-taken" class="text-2xl font-orbitron font-bold text-neon-yellow mb-1">0:00</div>
          <div class="text-sm text-gray-400 font-mono">Waktu Dihabiskan</div>
        </div>
      </div>

      <div class="flex flex-col sm:flex-row gap-4 justify-center">
        <button onclick="window.location.href='main.php?page=dashboard'" class="px-8 py-3 bg-gray-600 hover:bg-gray-500 rounded-lg font-orbitron font-bold transition-colors" data-sound="click">
          KEMBALI KE BERANDA
        </button>
        <button onclick="tryNextQuiz()" class="neon-btn px-8 py-3 rounded-lg font-orbitron font-bold" data-sound="start">COBA KUIS BERIKUTNYA</button>
        <button onclick="window.location.href='main.php?page=leaderboard'" class="px-8 py-3 bg-neon-yellow/20 text-neon-yellow hover:bg-neon-yellow/30 rounded-lg font-orbitron font-bold transition-colors" data-sound="click">
          LIHAT PAPAN PERINGKAT
        </button>
      </div>

      <div class="mt-12 bg-card-bg rounded-xl p-6 text-left">
        <h3 class="font-orbitron text-xl font-bold mb-4 flex items-center">
          <span class="material-symbols-outlined text-neon-green mr-2">lightbulb</span>
          Analisis Performa
        </h3>
        <div id="performance-tips" class="space-y-3 text-sm"></div>
      </div>
    </div>
  </div>
</main>

<?php include __DIR__ . '/shared-user-modal.php'; ?>
