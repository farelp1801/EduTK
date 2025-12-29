<main class="p-4 md:p-6">
        <div class="flex items-center justify-between mb-6">
          <h1 class="text-2xl font-orbitron font-bold text-neon-green">Laporan & Analitik</h1>
        </div>

        <!-- Stats Overview -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-4">
          <div class="bg-card-bg border border-border-color rounded-lg p-4">
            <div class="flex items-center gap-3 mb-2">
              <div class="w-10 h-10 rounded-lg bg-neon-green/10 flex items-center justify-center">
                <i class="fas fa-user-graduate text-neon-green text-2xl"></i>
              </div>
              <div>
                <p class="text-gray-400 text-xs font-mono">Total Peserta</p>
                <p id="report-total-participants" data-admin-stat class="text-2xl font-orbitron font-bold text-neon-green">0</p>
              </div>
            </div>
          </div>

          <div class="bg-card-bg border border-border-color rounded-lg p-4">
            <div class="flex items-center gap-3 mb-2">
              <div class="w-10 h-10 rounded-lg bg-blue-500/10 flex items-center justify-center">
                <i class="fas fa-clipboard-check text-blue-400"></i>
              </div>
              <div>
                <p class="text-gray-400 text-xs">Total Kuis</p>
                <p id="report-total-quiz" data-admin-stat class="text-xl font-orbitron font-bold text-blue-400">0</p>
              </div>
            </div>
          </div>

          <div class="bg-card-bg border border-border-color rounded-lg p-4">
            <div class="flex items-center gap-3 mb-2">
              <div class="w-10 h-10 rounded-lg bg-purple-500/10 flex items-center justify-center">
                <i class="fas fa-clock text-purple-400"></i>
              </div>
              <div>
                <p class="text-gray-400 text-xs">Total Kategori</p>
                <p id="report-total-categories" data-admin-stat class="text-xl font-orbitron font-bold text-purple-400">0</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Charts -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
          <div class="bg-card-bg border border-border-color rounded-lg p-6 h-full">
            <h3 class="text-lg font-orbitron font-bold mb-4 text-neon-green">Pertumbuhan Pengguna</h3>
            <div class="relative h-72">
              <canvas id="userGrowthChart" class="absolute inset-0 !h-full !w-full"></canvas>
            </div>
          </div>
          <div class="bg-card-bg border border-border-color rounded-lg p-6 h-full">
            <h3 class="text-lg font-orbitron font-bold mb-4 text-neon-green">Kuis Diselesaikan</h3>
            <div class="relative h-72">
              <canvas id="quizCompletionChart" class="absolute inset-0 !h-full !w-full"></canvas>
            </div>
          </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
          <div class="bg-card-bg border border-border-color rounded-lg p-6 h-full">
            <h3 class="text-lg font-orbitron font-bold mb-4 text-neon-green">Distribusi Kategori</h3>
            <div class="relative h-72">
              <canvas id="categoryChart" class="absolute inset-0 !h-full !w-full"></canvas>
            </div>
          </div>
        </div>
      </main>
