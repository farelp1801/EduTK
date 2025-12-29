(() => {
  const state = {
    users: [],
    filters: {
      search: '',
      role: '',
    },
    selectedUserId: null,
  };

  function resetState() {
    state.users = [];
    state.filters = {
      search: '',
      role: '',
    };
    state.selectedUserId = null;
  }

  function mountPenggunaPage() {
    if (!window.EduTKAdmin) {
      console.error('EduTKAdmin core is not available.');
      return;
    }

    EduTKAdmin.init(async () => {
      resetState();
      await initPenggunaPage();
    });
  }

  if (window.EduTKAdminPages && typeof window.EduTKAdminPages.register === 'function') {
    window.EduTKAdminPages.register('pengguna', mountPenggunaPage);
  } else {
    document.addEventListener('DOMContentLoaded', mountPenggunaPage);
  }

  async function initPenggunaPage() {
    bindControls();
    try {
      await loadUsers();
    } catch (error) {
      console.error(error);
    } finally {
      if (typeof EduTKAdmin.markDataReady === 'function') {
        EduTKAdmin.markDataReady();
      }
    }
  }

  function bindControls() {
    document.getElementById('btnTambahPengguna')?.addEventListener('click', () => {
      resetAddForm();
      document.getElementById('modalTambahPengguna')?.classList.remove('hidden');
    });

    const hideAddModal = () => {
      document.getElementById('modalTambahPengguna')?.classList.add('hidden');
      resetAddForm();
    };
    document.getElementById('closeModalTambahPengguna')?.addEventListener('click', hideAddModal);
    document.getElementById('cancelTambahPengguna')?.addEventListener('click', hideAddModal);

    document.getElementById('closeModalEditPengguna')?.addEventListener('click', () => {
      document.getElementById('modalEditPengguna')?.classList.add('hidden');
      state.selectedUserId = null;
      document.getElementById('formEditPengguna')?.reset();
    });
    document.getElementById('cancelEditPengguna')?.addEventListener('click', () => {
      document.getElementById('modalEditPengguna')?.classList.add('hidden');
      state.selectedUserId = null;
      document.getElementById('formEditPengguna')?.reset();
    });

    document.getElementById('closeModalHapusPengguna')?.addEventListener('click', () => {
      document.getElementById('modalHapusPengguna')?.classList.add('hidden');
      state.selectedUserId = null;
    });

    document.getElementById('batalHapusPengguna')?.addEventListener('click', () => {
      document.getElementById('modalHapusPengguna')?.classList.add('hidden');
      state.selectedUserId = null;
    });

    document.getElementById('formTambahPengguna')?.addEventListener('submit', async event => {
      event.preventDefault();
      await submitAddUser();
    });

    document.getElementById('formEditPengguna')?.addEventListener('submit', async event => {
      event.preventDefault();
      await submitEditUser();
    });

    document.getElementById('konfirmasiHapusPengguna')?.addEventListener('click', async () => {
      if (!state.selectedUserId) return;
      try {
        await EduTKAdmin.api.deleteUser({ id: state.selectedUserId });
        showToast('Pengguna berhasil dihapus', 'success');
        document.getElementById('modalHapusPengguna')?.classList.add('hidden');
        state.selectedUserId = null;
        await loadUsers();
      } catch (error) {
        console.error(error);
        showToast(error.message, 'error');
      }
    });

    document.getElementById('searchUser')?.addEventListener('input', event => {
      state.filters.search = event.target.value.trim();
      renderTable(state.users);
    });

    document.getElementById('filterRole')?.addEventListener('change', event => {
      state.filters.role = event.target.value;
      renderTable(state.users);
    });
  }

  async function loadUsers() {
    const tbody = document.getElementById('user-table-body');
    if (!tbody) return;

    tbody.innerHTML = `<tr><td colspan="6" class="px-6 py-6 text-center text-sm text-gray-400">Memuat data pengguna...</td></tr>`;

    try {
      const response = await EduTKAdmin.api.users();
      state.users = response.data || [];

      updateStats(state.users);
      renderTable(state.users);
    } catch (error) {
      console.error(error);
      tbody.innerHTML = `<tr><td colspan="6" class="px-6 py-6 text-center text-sm text-red-400">Gagal memuat data pengguna.</td></tr>`;
    }
  }

  function renderTable(users) {
    const tbody = document.getElementById('user-table-body');
    if (!tbody) return;

    const filtered = users.filter(user => {
      const matchesSearch = !state.filters.search || user.username.toLowerCase().includes(state.filters.search.toLowerCase());
      const matchesRole = !state.filters.role || user.role === state.filters.role;
      return matchesSearch && matchesRole;
    });

    if (!filtered.length) {
      tbody.innerHTML = `<tr><td colspan="6" class="px-6 py-6 text-center text-sm text-gray-400">Pengguna tidak ditemukan.</td></tr>`;
      return;
    }

    const formatter = new Intl.DateTimeFormat('id-ID', { dateStyle: 'medium', timeStyle: 'short' });

    tbody.innerHTML = filtered
      .map((user, index) => {
        const dateText = user.createdAt ? formatter.format(new Date(user.createdAt)) : '-';
        const badgeClass = user.role === 'admin' ? 'bg-blue-500/20 text-blue-300' : 'bg-neon-green/20 text-neon-green';
        const initials = user.username.slice(0, 2).toUpperCase();

        return `
          <tr class="hover:bg-cyber-bg transition-colors">
            <td class="px-6 py-4 whitespace-nowrap text-sm">${index + 1}</td>
            <td class="px-6 py-4 whitespace-nowrap flex items-center gap-3">
              <div class="w-8 h-8 rounded-full bg-neon-green/10 flex items-center justify-center text-neon-green font-semibold">${initials}</div>
              ${escapeHtml(user.username)}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm">
              <span class="px-2 py-1 text-xs rounded ${badgeClass}">${user.role === 'admin' ? 'Admin' : 'Pelajar'}</span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">${user.attempts}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">${dateText}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm">
              <button data-action="edit" data-id="${user.id}" class="text-blue-400 hover:text-blue-300 mr-3" title="Edit">
                <i class="fas fa-edit"></i>
              </button>
              <button data-action="delete" data-id="${user.id}" class="text-red-400 hover:text-red-300" title="Hapus">
                <i class="fas fa-trash"></i>
              </button>
            </td>
          </tr>
        `;
      })
      .join('');

    tbody.querySelectorAll('button[data-action="edit"]').forEach(button => {
      button.addEventListener('click', () => openEditModal(Number(button.dataset.id)));
    });

    tbody.querySelectorAll('button[data-action="delete"]').forEach(button => {
      button.addEventListener('click', () => openDeleteModal(Number(button.dataset.id)));
    });
  }

  function updateStats(users) {
    const total = users.length;
    const admins = users.filter(user => user.role === 'admin').length;
    const learners = total - admins;

    setText('user-total', total);
    setText('user-admin-total', admins);
    setText('user-learner-total', learners);
  }

  function resetAddForm() {
    document.getElementById('formTambahPengguna')?.reset();
    const roleSelect = document.getElementById('tambahRole');
    if (roleSelect) {
      roleSelect.value = 'learner';
    }
  }

  async function submitAddUser() {
    const form = document.getElementById('formTambahPengguna');
    if (!form) return;

    const payload = {
      username: form.tambahUsername.value.trim(),
      password: form.tambahPassword.value,
      role: form.tambahRole.value,
    };

    if (!payload.username || !payload.password) {
      showToast('Username dan password wajib diisi.', 'error');
      return;
    }

    try {
      await EduTKAdmin.api.createUser(payload);
      showToast('Pengguna baru berhasil dibuat.', 'success');
      document.getElementById('modalTambahPengguna')?.classList.add('hidden');
      await loadUsers();
    } catch (error) {
      console.error(error);
      showToast(error.message, 'error');
    }
  }

  function openEditModal(id) {
    const user = state.users.find(item => item.id === id);
    if (!user) return;

    state.selectedUserId = id;

    document.getElementById('editUserId').value = user.id;
    document.getElementById('editUsername').value = user.username;
    document.getElementById('editRole').value = user.role;
    document.getElementById('editPassword').value = '';

    document.getElementById('modalEditPengguna')?.classList.remove('hidden');
  }

  async function submitEditUser() {
    if (!state.selectedUserId) return;

    const payload = {
      id: state.selectedUserId,
      role: document.getElementById('editRole').value,
    };

    const newPassword = document.getElementById('editPassword').value.trim();
    if (newPassword) {
      payload.password = newPassword;
    }

    try {
      await EduTKAdmin.api.updateUser(payload);
      showToast('Data pengguna berhasil diperbarui.', 'success');
      document.getElementById('modalEditPengguna')?.classList.add('hidden');
      state.selectedUserId = null;
      await loadUsers();
    } catch (error) {
      console.error(error);
      showToast(error.message, 'error');
    }
  }

  function openDeleteModal(id) {
    state.selectedUserId = id;
    document.getElementById('modalHapusPengguna')?.classList.remove('hidden');
  }

  function setText(id, value) {
    const el = document.getElementById(id);
    if (el) {
      el.textContent = value;
    }
  }

  function showToast(message, type = 'info') {
    if (typeof window.showToast === 'function') {
      window.showToast(message, type);
    } else {
      alert(message);
    }
  }

  function escapeHtml(value) {
    if (typeof value !== 'string') return value;
    return value.replace(/[&<>"']/g, char => {
      const entities = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;',
      };
      return entities[char] || char;
    });
  }
})();
