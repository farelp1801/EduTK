<main class="p-4 md:p-6">
        <div class="flex items-center justify-between mb-6">
          <div>
            <h1 class="text-2xl font-orbitron font-bold text-neon-green">Manajemen Pengguna</h1>
            <p class="text-sm text-gray-400 font-mono">Kelola akun admin dan pelajar dalam satu tempat.</p>
          </div>
          <button id="btnTambahPengguna" type="button" class="bg-neon-green text-cyber-bg px-4 py-2 rounded-lg font-semibold hover:bg-neon-green/80 transition-all duration-300 flex items-center gap-2" data-sound="start">
            <i class="fas fa-user-plus"></i>
            <span>Tambah Pengguna</span>
          </button>
        </div>

        <div class="grid grid-cols-3 gap-4 sm:gap-6 mb-6">
          <div class="bg-card-bg border border-border-color rounded-lg px-4 py-5 sm:px-5 flex items-center justify-between gap-3">
            <div>
              <p class="text-gray-400 text-sm">Total Pengguna</p>
              <p id="user-total" data-admin-stat class="text-2xl font-orbitron font-bold text-neon-green">0</p>
            </div>
            <i class="fas fa-users text-2xl sm:text-3xl text-neon-green/30 shrink-0"></i>
          </div>
          <div class="bg-card-bg border border-border-color rounded-lg px-4 py-5 sm:px-5 flex items-center justify-between gap-3">
            <div>
              <p class="text-gray-400 text-sm">Admin Aktif</p>
              <p id="user-admin-total" data-admin-stat class="text-2xl font-orbitron font-bold text-blue-400">0</p>
            </div>
            <i class="fas fa-user-shield text-2xl sm:text-3xl text-blue-400/30 shrink-0"></i>
          </div>
          <div class="bg-card-bg border border-border-color rounded-lg px-4 py-5 sm:px-5 flex items-center justify-between gap-3">
            <div>
              <p class="text-gray-400 text-sm">Pelajar Terdaftar</p>
              <p id="user-learner-total" data-admin-stat class="text-2xl font-orbitron font-bold text-neon-yellow">0</p>
            </div>
            <i class="fas fa-user-graduate text-2xl sm:text-3xl text-neon-yellow/30 shrink-0"></i>
          </div>
        </div>

        <div class="bg-card-bg border border-border-color rounded-lg p-4 mb-6 flex flex-col md:flex-row gap-4">
          <input
            id="searchUser"
            type="text"
            placeholder="Cari pengguna berdasarkan username..."
            class="flex-1 bg-cyber-bg border border-border-color rounded-lg px-4 py-2 pr-10 text-white focus:border-neon-green focus:outline-none"
          />
          <select id="filterRole" class="bg-cyber-bg border border-border-color rounded-lg px-4 py-2 text-white focus:border-neon-green focus:outline-none">
            <option value="">Semua Role</option>
            <option value="admin">Admin</option>
            <option value="learner">Pelajar</option>
          </select>
        </div>

        <div class="bg-card-bg border border-border-color rounded-lg overflow-hidden">
          <div class="overflow-x-auto">
            <table class="w-full">
              <thead class="bg-cyber-bg">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-orbitron font-semibold text-neon-green uppercase tracking-wider">#</th>
                  <th class="px-6 py-3 text-left text-xs font-orbitron font-semibold text-neon-green uppercase tracking-wider">Username</th>
                  <th class="px-6 py-3 text-left text-xs font-orbitron font-semibold text-neon-green uppercase tracking-wider">Role</th>
                  <th class="px-6 py-3 text-left text-xs font-orbitron font-semibold text-neon-green uppercase tracking-wider">Percobaan Kuis</th>
                  <th class="px-6 py-3 text-left text-xs font-orbitron font-semibold text-neon-green uppercase tracking-wider">Bergabung</th>
                  <th class="px-6 py-3 text-left text-xs font-orbitron font-semibold text-neon-green uppercase tracking-wider">Aksi</th>
                </tr>
              </thead>
              <tbody id="user-table-body" class="divide-y divide-border-color"></tbody>
            </table>
          </div>
        </div>
        <!-- Modals -->
        <div id="modalTambahPengguna" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm px-4 py-6 sm:px-6">
          <div class="bg-card-bg border border-border-color rounded-lg sm:rounded-xl w-full max-w-md max-h-[80vh] sm:max-h-[85vh] overflow-y-auto p-5 sm:p-6 relative">
            <button id="closeModalTambahPengguna" type="button" class="absolute top-4 right-4 text-gray-400 hover:text-neon-green transition" data-sound="select">
              <i class="fas fa-times text-lg"></i>
            </button>
            <h3 class="text-xl font-orbitron font-bold text-neon-green mb-4">Tambah Pengguna</h3>
            <form id="formTambahPengguna" class="space-y-4">
              <div>
                <label for="tambahUsername" class="block text-sm font-mono text-gray-400 mb-1">Username</label>
                <input id="tambahUsername" name="tambahUsername" type="text" class="w-full bg-cyber-bg border border-border-color rounded-lg px-4 py-2 text-white focus:border-neon-green focus:outline-none" placeholder="Masukkan username" required />
              </div>
              <div>
                <label for="tambahPassword" class="block text-sm font-mono text-gray-400 mb-1">Password</label>
                <input id="tambahPassword" name="tambahPassword" type="password" class="w-full bg-cyber-bg border border-border-color rounded-lg px-4 py-2 text-white focus:border-neon-green focus:outline-none" placeholder="Masukkan password" required />
              </div>
              <div>
                <label for="tambahRole" class="block text-sm font-mono text-gray-400 mb-1">Role</label>
                <select id="tambahRole" name="tambahRole" class="w-full bg-cyber-bg border border-border-color rounded-lg px-4 py-2 text-white focus:border-neon-green focus:outline-none">
                  <option value="learner">Pelajar</option>
                  <option value="admin">Admin</option>
                </select>
              </div>
              <div class="flex justify-end gap-3 pt-2">
                <button type="button" id="cancelTambahPengguna" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition" data-sound="select">Batal</button>
                <button type="submit" class="px-4 py-2 neon-btn rounded-lg font-semibold" data-sound="submit">Simpan</button>
              </div>
            </form>
          </div>
        </div>

        <div id="modalEditPengguna" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm px-4 py-6 sm:px-6">
          <div class="bg-card-bg border border-border-color rounded-lg sm:rounded-xl w-full max-w-md max-h-[80vh] sm:max-h-[85vh] overflow-y-auto p-5 sm:p-6 relative">
            <button id="closeModalEditPengguna" type="button" class="absolute top-4 right-4 text-gray-400 hover:text-neon-green transition" data-sound="select">
              <i class="fas fa-times text-lg"></i>
            </button>
            <h3 class="text-xl font-orbitron font-bold text-neon-green mb-4">Edit Pengguna</h3>
            <form id="formEditPengguna" class="space-y-4">
              <input type="hidden" id="editUserId" />
              <div>
                <label for="editUsername" class="block text-sm font-mono text-gray-400 mb-1">Username</label>
                <input id="editUsername" type="text" class="w-full bg-cyber-bg border border-border-color rounded-lg px-4 py-2 text-white focus:border-neon-green focus:outline-none" disabled />
              </div>
              <div>
                <label for="editRole" class="block text-sm font-mono text-gray-400 mb-1">Role</label>
                <select id="editRole" class="w-full bg-cyber-bg border border-border-color rounded-lg px-4 py-2 text-white focus:border-neon-green focus:outline-none">
                  <option value="learner">Pelajar</option>
                  <option value="admin">Admin</option>
                </select>
              </div>
              <div>
                <label for="editPassword" class="block text-sm font-mono text-gray-400 mb-1">Password Baru (Opsional)</label>
                <input id="editPassword" type="password" class="w-full bg-cyber-bg border border-border-color rounded-lg px-4 py-2 text-white focus:border-neon-green focus:outline-none" placeholder="Kosongkan jika tidak mengubah" />
              </div>
              <div class="flex justify-end gap-3 pt-2">
                <button type="button" id="cancelEditPengguna" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition" data-sound="select">Batal</button>
                <button type="submit" class="px-4 py-2 neon-btn rounded-lg font-semibold" data-sound="submit">Simpan Perubahan</button>
              </div>
            </form>
          </div>
        </div>

        <div id="modalHapusPengguna" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm px-4">
          <div class="bg-card-bg border border-border-color rounded-xl w-full max-w-sm p-6 relative">
            <button id="closeModalHapusPengguna" type="button" class="absolute top-3 right-3 text-gray-400 hover:text-red-500 transition" data-sound="select">
              <i class="fas fa-times text-lg"></i>
            </button>
            <h3 class="text-xl font-orbitron font-bold text-red-500 mb-4 text-center">Hapus Pengguna</h3>
            <p class="text-gray-300 text-sm font-mono mb-6 text-center">Pengguna yang dihapus akan kehilangan akses ke platform. Lanjutkan?</p>
            <div class="flex justify-center gap-4">
              <button id="batalHapusPengguna" type="button" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition" data-sound="select">Batal</button>
              <button id="konfirmasiHapusPengguna" type="button" class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition" data-sound="click">Hapus</button>
            </div>
          </div>
        </div>
      </main>
