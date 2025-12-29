<!-- Konten Utama -->
    <div class="min-h-screen pt-20 pb-12">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Tombol Kembali -->
        <button onclick="window.location.href='main.php'" class="flex items-center space-x-2 text-gray-400 hover:text-neon-green transition-colors mb-6" data-sound="click">
          <span class="material-symbols-outlined">arrow_back</span>
          <span class="font-mono">Kembali ke Video</span>
        </button>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
          <!-- Bagian Video -->
          <div class="lg:col-span-2">
            <div class="bg-card-bg rounded-xl p-6 neon-box">
              <h1 id="video-title" class="font-orbitron text-2xl font-bold mb-4 neon-text">Memuat...</h1>

              <!-- Pemutar Video -->
              <div class="video-container rounded-lg overflow-hidden mb-6">
                <iframe id="video-player" title="Pemutar Video" frameborder="0" allowfullscreen></iframe>
              </div>

              <!-- Info Video -->
              <div class="flex items-center justify-between text-sm text-gray-400 mb-4">
                <span id="video-category" class="px-3 py-1 bg-neon-green/20 text-neon-green font-mono rounded-full"></span>
                <span id="video-duration">Durasi: --:--</span>
                <span id="video-views">Tontonan: --</span>
              </div>

              <p id="video-description" class="text-gray-400">Memuat deskripsi video...</p>
            </div>

            <!-- Video Terkait -->
            <div class="mt-8">
              <h3 class="font-orbitron text-xl font-bold mb-4 flex items-center">
                <span class="material-symbols-outlined text-neon-green mr-2">recommend</span>
                Video Terkait
              </h3>
              <div id="related-videos" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Video terkait akan dimuat di sini -->
              </div>
            </div>
          </div>

          <!-- Bagian Kuis -->
          <div class="lg:col-span-1">
            <div class="bg-card-bg rounded-xl p-6 neon-box sticky top-24">
              <div class="flex items-center justify-between mb-6">
                <h2 class="font-orbitron text-xl font-bold neon-text">Tes Pengetahuan</h2>
                <span class="text-sm text-gray-400 font-mono">
                  Pertanyaan
                  <span id="current-question">0</span>
                  /
                  <span id="total-questions">0</span>
                </span>
              </div>

              <!-- Progress Bar -->
              <div class="w-full bg-gray-700 rounded-full h-2 mb-6">
                <div id="quiz-progress" class="quiz-progress h-2 rounded-full progress-fill" style="width: 0%"></div>
              </div>

              <!-- Pertanyaan Kuis -->
              <div class="mb-6">
                <h3 id="question-text" class="font-mono text-lg mb-4">Memuat pertanyaan...</h3>

                <!-- Opsi Jawaban -->
                <div id="quiz-options" class="space-y-3"></div>
              </div>

              <!-- Tombol Navigasi -->
              <div class="flex space-x-3">
                <button id="prev-btn" onclick="previousQuestion()" class="flex-1 px-4 py-2 bg-gray-600 text-gray-300 rounded-lg font-mono text-sm hover:bg-gray-500 transition-colors" disabled>
                  Sebelumnya
                </button>
                <button id="next-btn" onclick="nextQuestion()" class="flex-1 neon-btn py-2 px-4 rounded-lg font-mono text-sm">Berikutnya</button>
              </div>

              <!-- Tombol Submit -->
              <button id="submit-quiz" onclick="submitQuiz()" class="w-full mt-4 neon-btn py-3 px-4 rounded-lg font-orbitron font-bold pulse-glow hidden">KUMPULKAN KUIS</button>

              <!-- Statistik Kuis -->
              <div class="mt-6 pt-6 border-t border-border-color">
                <div class="text-center">
                  <div id="questions-completed" class="text-2xl font-orbitron font-bold text-neon-green mb-1">0/0</div>
                  <div class="text-sm text-gray-400 font-mono">Pertanyaan Selesai</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

<?php include __DIR__ . '/shared-user-modal.php'; ?>
