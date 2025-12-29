<main class="p-4 md:p-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
          <div class="bg-card-bg border border-border-color rounded-lg p-4 flex items-center justify-between">
            <div>
              <p class="text-gray-400 text-sm">Materi Tersedia</p>
              <p id="quiz-total-materi" data-admin-stat class="text-2xl font-orbitron font-bold text-neon-green">0</p>
            </div>
            <i class="fas fa-book text-3xl text-neon-green/30"></i>
          </div>
          <div class="bg-card-bg border border-border-color rounded-lg p-4 flex items-center justify-between">
            <div>
              <p class="text-gray-400 text-sm">Total Pertanyaan</p>
              <p id="quiz-total-soal" data-admin-stat class="text-2xl font-orbitron font-bold text-neon-yellow">0</p>
            </div>
            <i class="fas fa-question-circle text-3xl text-neon-yellow/30"></i>
          </div>
          <div class="bg-card-bg border border-border-color rounded-lg p-4 flex items-center justify-between">
            <div>
              <p class="text-gray-400 text-sm">Percobaan Kuis</p>
              <p id="quiz-total-attempts" data-admin-stat class="text-2xl font-orbitron font-bold text-purple-400">0</p>
            </div>
            <i class="fas fa-chart-line text-3xl text-purple-400/30"></i>
          </div>
        </div>

        <div class="bg-card-bg border border-border-color rounded-lg p-4 mb-6">
          <div class="flex flex-col lg:flex-row gap-4 items-start lg:items-center">
            <div class="flex-1 w-full">
              <label class="text-sm text-gray-400 mb-2 block">Pilih Materi</label>
              <select id="selectVideo" class="w-full bg-cyber-bg border border-border-color rounded-lg px-4 py-2 text-white focus:border-neon-green focus:outline-none">
                <option value="">-- Pilih materi --</option>
              </select>
            </div>
            <div class="flex items-center gap-3">
              <button id="btnRefreshQuiz" type="button" class="bg-cyber-bg border border-border-color px-4 py-2 rounded-lg text-sm hover:border-neon-green transition" data-sound="select">
                <i class="fas fa-rotate"></i>
              </button>
              <button id="btnTambahSoal" type="button" class="bg-neon-green text-cyber-bg px-4 py-2 rounded-lg font-semibold hover:bg-neon-green/80 transition-all duration-300 flex items-center gap-2" data-sound="start">
                <i class="fas fa-plus"></i>
                <span>Tambah Pertanyaan</span>
              </button>
            </div>
          </div>
        </div>

        <div class="bg-card-bg border border-border-color rounded-lg overflow-hidden">
          <div class="overflow-x-auto">
            <table class="w-full">
              <thead class="bg-cyber-bg text-xs md:text-sm">
                <tr>
                  <th class="px-4 md:px-6 py-3 text-left font-orbitron font-semibold text-neon-green uppercase tracking-wider w-12">#</th>
                  <th class="px-4 md:px-6 py-3 text-left font-orbitron font-semibold text-neon-green uppercase tracking-wider">Pertanyaan</th>
                  <th class="px-4 md:px-6 py-3 text-left font-orbitron font-semibold text-neon-green uppercase tracking-wider w-36 md:w-40">Aksi</th>
                </tr>
              </thead>
              <tbody id="quiz-table-body" class="divide-y divide-border-color text-sm md:text-base"></tbody>
            </table>
          </div>
        </div>

        <!-- Modal Tambah Soal -->
        <div id="modalTambahSoal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm px-4 py-6 sm:px-6">
          <div class="bg-card-bg border border-border-color rounded-lg sm:rounded-xl w-full max-w-2xl max-h-[80vh] sm:max-h-[85vh] overflow-y-auto p-5 sm:p-6 relative">
            <button id="closeModalTambahSoal" type="button" class="absolute top-4 right-4 text-gray-400 hover:text-neon-green transition" data-sound="select">
              <i class="fas fa-times text-lg"></i>
            </button>
            <h3 class="text-xl font-orbitron font-bold text-neon-green mb-4">Tambah Pertanyaan</h3>
            <form id="formTambahSoal" class="space-y-5">
              <div>
                <label for="tambahQuestionText" class="block text-sm text-gray-300 mb-1 font-mono">Pertanyaan</label>
                <textarea id="tambahQuestionText" name="tambahQuestionText" rows="3" class="w-full bg-cyber-bg border border-border-color rounded-lg px-4 py-3 text-white focus:border-neon-green focus:outline-none" placeholder="Tuliskan pertanyaan kuis..." required></textarea>
              </div>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <?php for ($i = 0; $i < 4; $i += 1): ?>
                <div class="bg-cyber-bg border border-border-color rounded-lg p-4 space-y-3">
                  <div class="flex items-center justify-between">
                    <label class="text-sm text-gray-300 font-semibold">Pilihan <?= $i + 1; ?></label>
                    <label class="inline-flex items-center gap-2 text-sm text-gray-300">
                      <input type="radio" name="correctOption" value="<?= $i; ?>" class="text-neon-yellow focus:ring-neon-yellow" <?= $i === 0 ? 'checked' : ''; ?> />
                      Benar
                    </label>
                  </div>
                  <input
                    type="text"
                    name="option<?= $i; ?>"
                    class="w-full bg-card-bg border border-border-color rounded-lg px-3 py-2 text-white focus:border-neon-green focus:outline-none"
                    placeholder="Isi teks jawaban"
                    required
                  />
                </div>
                <?php endfor; ?>
              </div>

              <div class="flex justify-end gap-3 pt-2">
                <button type="button" id="cancelTambahSoal" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition" data-sound="select">Batal</button>
                <button type="submit" class="px-4 py-2 neon-btn rounded-lg font-semibold" data-sound="submit">Simpan Pertanyaan</button>
              </div>
            </form>
          </div>
        </div>

        <!-- Modal Edit Soal -->
        <div id="modalEditSoal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm px-4 py-6 sm:px-6">
          <div class="bg-card-bg border border-border-color rounded-lg sm:rounded-xl w-full max-w-2xl max-h-[80vh] sm:max-h-[85vh] overflow-y-auto p-5 sm:p-6 relative">
            <button id="closeModalEditSoal" type="button" class="absolute top-4 right-4 text-gray-400 hover:text-neon-green transition" data-sound="select">
              <i class="fas fa-times text-lg"></i>
            </button>
            <h3 class="text-xl font-orbitron font-bold text-neon-green mb-4">Edit Pertanyaan</h3>
            <form id="formEditSoal" class="space-y-5">
              <input type="hidden" id="editQuestionId" name="editQuestionId" />
              <div>
                <label for="editQuestionText" class="block text-sm text-gray-300 mb-1 font-mono">Pertanyaan</label>
                <textarea id="editQuestionText" name="editQuestionText" rows="3" class="w-full bg-cyber-bg border border-border-color rounded-lg px-4 py-3 text-white focus:border-neon-yellow focus:outline-none" required></textarea>
              </div>

              <div id="editOptionsContainer" class="grid grid-cols-1 md:grid-cols-2 gap-4"></div>

              <div class="flex justify-end gap-3 pt-2">
                <button type="button" id="cancelEditSoal" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition" data-sound="select">Batal</button>
                <button type="submit" class="px-4 py-2 neon-btn rounded-lg font-semibold" data-sound="submit">Simpan Perubahan</button>
              </div>
            </form>
          </div>
        </div>

        <!-- Modal Hapus Soal -->
        <div id="modalHapusSoal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm px-4">
          <div class="bg-card-bg border border-border-color rounded-xl w-full max-w-sm p-6 relative">
            <button id="closeModalHapusSoal" type="button" class="absolute top-3 right-3 text-gray-400 hover:text-red-500 transition" data-sound="select">
              <i class="fas fa-times text-lg"></i>
            </button>
            <h3 class="text-xl font-orbitron font-bold text-red-500 mb-4 text-center">Hapus Pertanyaan</h3>
            <p class="text-gray-300 text-sm font-mono mb-6 text-center">Pertanyaan akan dihapus permanen dari bank soal. Lanjutkan?</p>
            <div class="flex justify-center gap-4">
              <button id="batalHapusSoal" type="button" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition" data-sound="select">Batal</button>
              <button id="konfirmasiHapusSoal" type="button" class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition" data-sound="click">Hapus</button>
            </div>
          </div>
        </div>
      </main>
