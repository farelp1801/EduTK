<div id="userModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/50 px-4">
  <div class="bg-card-bg rounded-xl w-full max-w-md max-h-[90vh] overflow-y-auto p-6 relative neon-box">
    <button id="closeUserModal" class="absolute top-4 right-4 text-gray-400 hover:text-neon-green" data-sound="select">
      <i class="fas fa-times text-lg"></i>
    </button>

    <h2 class="text-xl font-orbitron font-bold neon-text mb-4 text-center">Pengaturan Akun</h2>
    <p class="text-gray-400 text-sm mb-6 font-mono text-center">Ubah nama dan kata sandi akun kamu</p>

    <div class="flex mb-6 border-b border-border-color">
      <button id="tabName" class="flex-1 text-center py-2 text-sm font-semibold text-neon-green border-b-2 border-neon-green" data-sound="select">Ganti Nama</button>
      <button id="tabPassword" class="flex-1 text-center py-2 text-sm font-semibold text-gray-400 hover:text-neon-green" data-sound="select">Ganti Password</button>
    </div>

    <form id="formName" class="space-y-4">
      <div>
        <label class="text-sm font-mono text-gray-400 mb-1 block">Nama Baru</label>
        <input type="text" placeholder="Masukkan nama baru" class="w-full px-3 py-2 rounded-lg bg-card-bg border border-border-color text-white focus:border-neon-green focus:outline-none" />
      </div>
      <button type="submit" class="w-full bg-neon-green text-black py-2 rounded-lg font-semibold hover:bg-neon-green/80 transition" data-sound="submit">Simpan Nama</button>
    </form>

    <form id="formPassword" class="space-y-4 hidden">
      <div>
        <label class="text-sm font-mono text-gray-400 mb-1 block">Password Lama</label>
        <input
          type="password"
          placeholder="Masukkan password lama"
          class="w-full px-3 py-2 rounded-lg bg-card-bg border border-border-color text-white focus:border-neon-green focus:outline-none"
        />
      </div>
      <div>
        <label class="text-sm font-mono text-gray-400 mb-1 block">Password Baru</label>
        <input
          type="password"
          placeholder="Masukkan password baru"
          class="w-full px-3 py-2 rounded-lg bg-card-bg border border-border-color text-white focus:border-neon-green focus:outline-none"
        />
      </div>
      <div>
        <label class="text-sm font-mono text-gray-400 mb-1 block">Konfirmasi Password</label>
        <input type="password" placeholder="Ulangi password baru" class="w-full px-3 py-2 rounded-lg bg-card-bg border border-border-color text-white focus:border-neon-green focus:outline-none" />
      </div>
      <button type="submit" class="w-full bg-neon-green text-black py-2 rounded-lg font-semibold hover:bg-neon-green/80 transition" data-sound="submit">Simpan Password</button>
    </form>
  </div>
</div>

<div id="logout-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4">
  <div class="bg-card-bg rounded-xl w-full max-w-sm p-6 relative neon-red">
    <button id="closeLogoutModal" class="absolute top-4 right-4 text-gray-400 hover:text-red-500" data-sound="select">
      <i class="fas fa-times text-lg"></i>
    </button>

    <h3 class="text-xl font-orbitron font-bold text-red-500 mb-4 text-center">Konfirmasi Logout</h3>
    <p class="text-gray-400 text-sm mb-6 font-mono text-center">Apakah kamu yakin ingin keluar dari akun?</p>

    <div class="flex justify-center space-x-4">
      <button id="confirm-logout" class="w-1/2 bg-red-500 text-white py-2 rounded-lg font-semibold hover:bg-red-600 transition" data-sound="click">Ya</button>
      <button id="cancel-logout" class="w-1/2 bg-gray-600 text-white py-2 rounded-lg font-semibold hover:bg-gray-700 transition" data-sound="select">Tidak</button>
    </div>
  </div>
</div>
