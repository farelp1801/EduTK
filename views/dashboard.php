<main class="min-h-screen pt-20 pb-12">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 gap-4">
      <div class="flex items-center space-x-3">
        <span class="material-symbols-outlined text-neon-green text-3xl">video_library</span>
        <h1 class="font-orbitron text-3xl font-bold neon-text">Video Pembelajaran Terbaru</h1>
      </div>

      <!-- Search and Filter -->
      <div class="flex flex-col sm:flex-row items-start sm:items-center space-y-2 sm:space-y-0 sm:space-x-4 w-full sm:w-auto">
        <div class="relative w-full sm:w-64">
          <input
            type="text"
            id="search-input"
            placeholder="Cari materi..."
            class="pl-10 pr-4 py-2 bg-card-bg border border-border-color rounded-lg focus:border-neon-green focus:ring-1 focus:ring-neon-green outline-none w-full font-mono text-sm"
          />
          <span class="material-symbols-outlined absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400">search</span>
        </div>
        <select id="category-filter" class="px-4 py-2 bg-card-bg border border-border-color rounded-lg focus:border-neon-green focus:ring-1 focus:ring-neon-green outline-none font-mono text-sm">
          <option value="">Semua Materi</option>
        </select>
      </div>
    </div>

    <!-- Video Grid -->
    <div id="video-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6"></div>
  </div>
</main>

<?php include __DIR__ . '/shared-user-modal.php'; ?>
