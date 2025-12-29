<main class="p-4 md:p-6">
        <div class="flex flex-col gap-4 mb-6">
          <div>
            <h1 class="text-2xl font-orbitron font-bold text-neon-green">Manajemen Materi</h1>
            <p class="text-sm text-gray-400 font-mono">Kelola video pembelajaran dan bank konten EDUTK.</p>
          </div>
          <div class="flex flex-wrap items-center gap-3">
            <button id="btnTambahKategori" type="button" class="bg-cyber-bg border border-border-color text-sm px-4 py-2 rounded-lg hover:border-neon-green hover:text-neon-green transition flex items-center gap-2">
              <i class="fas fa-layer-group"></i>
              <span>Tambah Kategori</span>
            </button>
            <button id="btnTambahMateri" type="button" class="bg-neon-green text-cyber-bg px-4 py-2 rounded-lg font-semibold hover:bg-neon-green/80 transition-all duration-300 flex items-center gap-2">
              <i class="fas fa-plus"></i>
              <span>Tambah Materi</span>
            </button>
          </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-6">
          <div class="bg-card-bg border border-border-color rounded-lg p-4 flex items-center justify-between">
            <div>
              <p class="text-gray-400 text-sm">Total Materi</p>
              <p id="materi-total-videos" data-admin-stat class="text-2xl font-orbitron font-bold text-neon-green">0</p>
            </div>
            <i class="fas fa-video text-3xl text-neon-green/30"></i>
          </div>
          <div class="bg-card-bg border border-border-color rounded-lg p-4 flex items-center justify-between">
            <div>
              <p class="text-gray-400 text-sm">Kategori Aktif</p>
              <p id="materi-total-categories" data-admin-stat class="text-2xl font-orbitron font-bold text-blue-400">0</p>
            </div>
            <i class="fas fa-layer-group text-3xl text-blue-400/30"></i>
          </div>
          <div class="bg-card-bg border border-border-color rounded-lg p-4 flex items-center justify-between">
            <div>
              <p class="text-gray-400 text-sm">Bank Soal</p>
              <p id="materi-total-questions" data-admin-stat class="text-2xl font-orbitron font-bold text-neon-yellow">0</p>
            </div>
            <i class="fas fa-clipboard-question text-3xl text-neon-yellow/30"></i>
          </div>
          <div class="bg-card-bg border border-border-color rounded-lg p-4 flex items-center justify-between">
            <div>
              <p class="text-gray-400 text-sm">Percobaan Kuis</p>
              <p id="materi-total-attempts" data-admin-stat class="text-2xl font-orbitron font-bold text-purple-400">0</p>
            </div>
            <i class="fas fa-chart-line text-3xl text-purple-400/30"></i>
          </div>
        </div>

        <div class="bg-card-bg border border-border-color rounded-lg p-4 mb-6">
          <div class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
              <input
                id="searchMateri"
                type="text"
                placeholder="Cari materi berdasarkan judul..."
                class="w-full bg-cyber-bg border border-border-color rounded-lg px-4 py-2 text-white focus:border-neon-green focus:outline-none"
              />
            </div>
            <select id="filterKategori" class="bg-cyber-bg border border-border-color rounded-lg px-4 py-2 text-white focus:border-neon-green focus:outline-none">
              <option value="">Semua Kategori</option>
            </select>
          </div>
        </div>

        <div class="bg-card-bg border border-border-color rounded-lg p-4 mb-6">
          <div class="flex items-center justify-between mb-4">
            <div>
              <h2 class="text-xl font-orbitron font-bold text-neon-green">Daftar Kategori</h2>
              <p class="text-sm text-gray-400 font-mono">Kelola kategori materi yang digunakan oleh konten EDUTK.</p>
            </div>
          </div>
          <div class="overflow-x-auto">
            <table class="w-full">
              <thead class="bg-cyber-bg">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-orbitron font-semibold text-neon-green uppercase tracking-wider w-12">#</th>
                  <th class="px-6 py-3 text-left text-xs font-orbitron font-semibold text-neon-green uppercase tracking-wider">Nama</th>
                  <th class="px-6 py-3 text-left text-xs font-orbitron font-semibold text-neon-green uppercase tracking-wider w-40">Dibuat</th>
                  <th class="px-6 py-3 text-left text-xs font-orbitron font-semibold text-neon-green uppercase tracking-wider w-32">Aksi</th>
                </tr>
              </thead>
              <tbody id="kategori-table-body" class="divide-y divide-border-color text-sm"></tbody>
            </table>
          </div>
        </div>

        <!-- Tabel Materi -->
        <div class="bg-card-bg border border-border-color rounded-lg overflow-hidden">
          <div class="overflow-x-auto">
            <table class="w-full">
              <thead class="bg-cyber-bg">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-orbitron font-semibold text-neon-green uppercase tracking-wider">ID</th>
                  <th class="px-6 py-3 text-left text-xs font-orbitron font-semibold text-neon-green uppercase tracking-wider">Judul Materi</th>
                  <th class="px-6 py-3 text-left text-xs font-orbitron font-semibold text-neon-green uppercase tracking-wider">Kategori</th>
                  <th class="px-6 py-3 text-left text-xs font-orbitron font-semibold text-neon-green uppercase tracking-wider">Tanggal</th>
                  <th class="px-6 py-3 text-left text-xs font-orbitron font-semibold text-neon-green uppercase tracking-wider">Status</th>
                  <th class="px-6 py-3 text-left text-xs font-orbitron font-semibold text-neon-green uppercase tracking-wider">Aksi</th>
                </tr>
              </thead>
              <tbody id="materi-table-body" class="divide-y divide-border-color"></tbody>
            </table>
          </div>
        </div>

        <!-- ALL POP UP / MODAL -->
        <!-- POP UP TAMBAH KATEGORI -->
        <div id="modalTambahKategori" class="hidden fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center z-50">
          <div class="bg-card-bg border border-border-color rounded-lg w-full max-w-sm p-6 relative">
            <button id="closeModalKategori" type="button" class="absolute top-3 right-3 text-gray-400 hover:text-neon-green transition">
              <i class="fas fa-times text-xl"></i>
            </button>
            <h2 class="text-2xl font-orbitron font-bold text-neon-green mb-4">Tambah Kategori</h2>
            <form id="formTambahKategori" class="space-y-4">
              <div>
                <label class="block text-sm font-semibold mb-1">Nama Kategori</label>
                <input
                  type="text"
                  id="namaKategori"
                  placeholder="Contoh: Sistem Operasi"
                  required
                  class="w-full bg-card-bg border border-border-color rounded-lg px-3 py-2 text-white focus:border-neon-green focus:outline-none"
                />
              </div>
              <button type="submit" class="w-full bg-neon-green text-cyber-bg font-bold rounded-lg py-2 hover:bg-neon-green/80 transition">Simpan Kategori</button>
            </form>
          </div>
        </div>
        <div id="modalEditKategori" class="hidden fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center z-50">
          <div class="bg-card-bg border border-border-color rounded-lg w-full max-w-sm p-6 relative">
            <button id="closeModalEditKategori" type="button" class="absolute top-3 right-3 text-gray-400 hover:text-neon-yellow transition">
              <i class="fas fa-times text-xl"></i>
            </button>
            <h2 class="text-2xl font-orbitron font-bold text-neon-yellow mb-4">Ubah Kategori</h2>
            <form id="formEditKategori" class="space-y-4">
              <div>
                <label class="block text-sm font-semibold mb-1">Nama Kategori</label>
                <input
                  type="text"
                  id="editNamaKategori"
                  placeholder="Contoh: Sistem Operasi"
                  required
                  class="w-full bg-card-bg border border-border-color rounded-lg px-3 py-2 text-white focus:border-neon-yellow focus:outline-none"
                />
              </div>
              <button type="submit" class="w-full bg-neon-yellow text-cyber-bg font-bold rounded-lg py-2 hover:bg-neon-yellow/80 transition">Simpan Perubahan</button>
            </form>
          </div>
        </div>
        <div id="modalDeleteKategori" class="hidden fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center z-50">
          <div class="bg-card-bg border border-border-color rounded-lg w-full max-w-sm p-6 relative">
            <button id="closeModalDeleteKategori" type="button" class="absolute top-3 right-3 text-gray-400 hover:text-red-400 transition">
              <i class="fas fa-times text-xl"></i>
            </button>
            <h3 class="text-xl font-orbitron font-bold text-red-400 mb-3">Hapus Kategori</h3>
            <p class="text-gray-300 mb-6 text-sm">Kategori yang masih digunakan oleh materi tidak dapat dihapus.</p>
            <div class="flex justify-end gap-3">
              <button id="cancelDeleteKategori" type="button" class="px-4 py-2 rounded-lg bg-gray-600 text-white hover:bg-gray-500 transition">Batal</button>
              <button id="confirmDeleteKategori" type="button" class="px-4 py-2 rounded-lg bg-red-500 text-white hover:bg-red-600 transition">Hapus</button>
            </div>
          </div>
        </div>
        <!-- POP UP TAMBAH MATERI -->
        <div id="modalTambahMateri" class="hidden fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center z-50 px-4 py-6 sm:px-6">
          <div class="bg-card-bg border border-border-color rounded-lg sm:rounded-xl w-full max-w-sm sm:max-w-lg max-h-[75vh] overflow-y-auto p-5 sm:p-6 relative">
            <button id="closeModalMateri" type="button" class="absolute top-3 right-3 text-gray-400 hover:text-neon-yellow transition">
              <i class="fas fa-times text-xl"></i>
            </button>

            <h2 class="text-2xl font-orbitron font-bold text-neon-green mb-4">Tambah Materi</h2>

            <form id="formTambahMateri" class="space-y-4">
              <div>
                <label class="block text-sm font-semibold mb-1">Judul Materi</label>
                <input
                  type="text"
                  id="judulMateri"
                  placeholder="Contoh: Dasar Pemrograman Python"
                  required
                  class="w-full bg-card-bg border border-border-color rounded-lg px-3 py-2 text-white focus:border-neon-green focus:outline-none"
                />
              </div>
              <div>
                <label class="block text-sm font-semibold mb-1">Kategori</label>
                <select
                  id="kategoriMateri"
                  class="w-full bg-card-bg border border-border-color rounded-lg px-3 py-2 text-white focus:border-neon-green focus:outline-none"
                ></select>
              </div>
              <div>
                <label class="block text-sm font-semibold mb-1">Link Embed YouTube</label>
                <input
                  type="text"
                  id="linkEmbedYT"
                  placeholder="https://www.youtube.com/embed/xxxx"
                  required
                  class="w-full bg-card-bg border border-border-color rounded-lg px-3 py-2 text-white focus:border-neon-green focus:outline-none"
                />
              </div>
              <div class="flex flex-col md:flex-row gap-4">
                <div class="flex-1 space-y-3">
                  <div>
                    <label class="block text-sm font-semibold mb-1">Thumbnail (Upload)</label>
                    <input
                      type="file"
                      id="thumbnailMateriFile"
                      accept="image/*"
                      class="w-full text-white bg-card-bg border border-border-color rounded-lg px-3 py-2 focus:border-neon-green focus:outline-none"
                    />
                  </div>
                  <div>
                    <label class="block text-sm font-semibold mb-1">Thumbnail (URL opsional)</label>
                    <input
                      type="text"
                      id="thumbnailMateri"
                      placeholder="https://contoh.com/thumb.jpg"
                      class="w-full bg-card-bg border border-border-color rounded-lg px-3 py-2 text-white focus:border-neon-green focus:outline-none"
                    />
                  </div>
                  <p class="text-xs text-gray-400">Jika memilih file, gambar disimpan otomatis sebagai data tersemat.</p>
                </div>
                <div class="flex-1 space-y-2">
                  <label class="block text-sm font-semibold mb-1">Preview Thumbnail</label>
                  <div class="w-full aspect-video rounded-lg border border-border-color overflow-hidden bg-cyber-bg flex items-center justify-center">
                    <img id="thumbnailMateriPreview" src="../assets/images/logo.png" alt="Preview thumbnail" class="w-full h-full object-cover" />
                  </div>
                </div>
              </div>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-semibold mb-1">Durasi (menit)</label>
                  <input
                    type="number"
                    id="durasiMateri"
                    min="0"
                    placeholder="20"
                    class="w-full bg-card-bg border border-border-color rounded-lg px-3 py-2 text-white focus:border-neon-green focus:outline-none"
                  />
                </div>
              </div>
              <div>
                <label class="block text-sm font-semibold mb-1">Deskripsi</label>
                <textarea
                  id="deskripsiMateri"
                  rows="3"
                  placeholder="Ringkasan materi..."
                  class="w-full bg-card-bg border border-border-color rounded-lg px-3 py-2 text-white focus:border-neon-green focus:outline-none"
                ></textarea>
              </div>
              <button type="submit" class="w-full bg-neon-green text-cyber-bg font-bold rounded-lg py-2 hover:bg-neon-green/80 transition">Simpan Materi</button>
            </form>
          </div>
        </div>
        <!-- POP UP Edit Materi -->
        <div id="modalEditMateri" class="hidden fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center z-50 px-4 py-6 sm:px-6">
          <div class="bg-card-bg border border-border-color rounded-lg sm:rounded-xl w-full max-w-sm sm:max-w-lg max-h-[75vh] overflow-y-auto p-5 sm:p-6 relative">
            <button id="closeModalEditMateri" type="button" class="absolute top-3 right-3 text-gray-400 hover:text-neon-yellow transition">
              <i class="fas fa-times text-xl"></i>
            </button>

            <h2 class="text-2xl font-orbitron font-bold text-neon-yellow mb-4">Edit Materi</h2>

            <form id="formEditMateri" class="space-y-4">
              <div>
                <label class="block text-sm font-semibold mb-1">Judul Materi</label>
                <input
                  type="text"
                  id="editJudulMateri"
                  placeholder="Contoh: Dasar Pemrograman Python"
                  required
                  class="w-full bg-card-bg border border-border-color rounded-lg px-3 py-2 text-white focus:border-neon-yellow focus:outline-none"
                />
              </div>
              <div>
                <label class="block text-sm font-semibold mb-1">Kategori</label>
                <select
                  id="editKategoriMateri"
                  class="w-full bg-card-bg border border-border-color rounded-lg px-3 py-2 text-white focus:border-neon-yellow focus:outline-none"
                ></select>
              </div>
              <div>
                <label class="block text-sm font-semibold mb-1">Link Embed YouTube</label>
                <input
                  type="text"
                  id="editLinkEmbedYT"
                  placeholder="https://www.youtube.com/embed/xxxx"
                  required
                  class="w-full bg-card-bg border border-border-color rounded-lg px-3 py-2 text-white focus:border-neon-yellow focus:outline-none"
                />
              </div>
              <div class="flex flex-col md:flex-row gap-4">
                <div class="flex-1 space-y-3">
                  <div>
                    <label class="block text-sm font-semibold mb-1">Thumbnail (Upload baru)</label>
                    <input
                      type="file"
                      id="editThumbnailMateriFile"
                      accept="image/*"
                      class="w-full text-white bg-card-bg border border-border-color rounded-lg px-3 py-2 focus:border-neon-yellow focus:outline-none"
                    />
                  </div>
                  <div>
                    <label class="block text-sm font-semibold mb-1">Thumbnail (URL)</label>
                    <input
                      type="text"
                      id="editThumbnailMateri"
                      placeholder="https://contoh.com/thumb.jpg"
                      class="w-full bg-card-bg border border-border-color rounded-lg px-3 py-2 text-white focus:border-neon-yellow focus:outline-none"
                    />
                  </div>
                  <p class="text-xs text-gray-400">Kosongkan unggahan apabila ingin mempertahankan thumbnail sebelumnya.</p>
                </div>
                <div class="flex-1 space-y-2">
                  <label class="block text-sm font-semibold mb-1">Preview Thumbnail</label>
                  <div class="w-full aspect-video rounded-lg border border-border-color overflow-hidden bg-cyber-bg flex items-center justify-center">
                    <img id="editThumbnailPreview" src="../assets/images/logo.png" alt="Preview thumbnail" class="w-full h-full object-cover" />
                  </div>
                </div>
              </div>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-semibold mb-1">Durasi (menit)</label>
                  <input
                    type="number"
                    id="editDurasiMateri"
                    min="0"
                    class="w-full bg-card-bg border border-border-color rounded-lg px-3 py-2 text-white focus:border-neon-yellow focus:outline-none"
                  />
                </div>
              </div>
              <div>
                <label class="block text-sm font-semibold mb-1">Deskripsi</label>
                <textarea
                  id="editDeskripsiMateri"
                  rows="3"
                  class="w-full bg-card-bg border border-border-color rounded-lg px-3 py-2 text-white focus:border-neon-yellow focus:outline-none"
                ></textarea>
              </div>
              <button type="submit" class="w-full bg-neon-yellow text-cyber-bg font-bold rounded-lg py-2 hover:bg-neon-yellow/80 transition">Simpan Perubahan</button>
            </form>          </div>
        </div>
        <!-- POP UP DELETE -->
        <div id="deleteModal" class="hidden fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center z-50">
          <div class="bg-card-bg border border-border-color rounded-lg w-full max-w-sm p-6 relative">
            <button id="closeDeleteModal" class="absolute top-3 right-3 text-gray-400 hover:text-red-500 transition">
              <i class="fas fa-times text-xl"></i>
            </button>
            <h3 class="text-xl font-orbitron font-bold text-red-500 mb-4">Hapus Materi</h3>
            <p class="text-gray-400 mb-6">Apakah Anda yakin ingin menghapus materi ini?</p>

            <div class="flex justify-center gap-4">
              <button id="confirmDelete" class="bg-red-500 px-4 py-2 rounded-lg text-white font-semibold hover:bg-red-600 transition-all">Hapus</button>
            </div>
          </div>
        </div>
      </main>
