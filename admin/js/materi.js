(() => {
  const createInitialState = () => ({
    videos: [],
    categories: [],
    overview: null,
    selectedVideoId: null,
    thumbnailAddPath: null,
    thumbnailEditPath: null,
    editingCategoryId: null,
    deletingCategoryId: null,
    filters: {
      search: '',
      categoryId: '',
    },
  });

  let state = createInitialState();

  function normalizeYouTubeUrl(raw) {
    const url = (raw || '').trim();
    if (!url) return '';

    // Already embed url
    if (/^https?:\/\/(?:www\.)?youtube\.com\/embed\//i.test(url)) {
      return url;
    }

    try {
      const parsed = new URL(url.startsWith('http') ? url : `https://${url}`);
      const hostname = parsed.hostname.replace(/^www\./i, '').toLowerCase();

      let videoId = '';
      if (hostname === 'youtu.be') {
        videoId = parsed.pathname.replace('/', '');
      } else if (hostname === 'youtube.com' || hostname === 'm.youtube.com') {
        if (parsed.pathname === '/watch') {
          videoId = parsed.searchParams.get('v') || '';
        } else if (parsed.pathname.startsWith('/shorts/')) {
          videoId = parsed.pathname.split('/')[2] || '';
        } else if (parsed.pathname.startsWith('/embed/')) {
          videoId = parsed.pathname.split('/')[2] || '';
        }
      }

      if (!videoId) {
        return '';
      }

      return `https://www.youtube.com/embed/${videoId}`;
    } catch (error) {
      return '';
    }
  }

  function formatYoutubeInput(embedUrl) {
    if (!embedUrl) return '';
    const match = embedUrl.match(/youtube\.com\/embed\/([^?]+)/i);
    if (match && match[1]) {
      return `https://www.youtube.com/watch?v=${match[1]}`;
    }
    return embedUrl;
  }

  function mountMateriPage() {
    if (!window.EduTKAdmin) {
      console.error('EduTKAdmin core is not available.');
      return;
    }

    EduTKAdmin.init(() => {
      state = createInitialState();
      initMateriPage();
    });
  }

  if (window.EduTKAdminPages && typeof window.EduTKAdminPages.register === 'function') {
    window.EduTKAdminPages.register('materi', mountMateriPage);
  } else {
    document.addEventListener('DOMContentLoaded', mountMateriPage);
  }

  async function initMateriPage() {
    bindModalControls();
    bindFilters();
    try {
      await Promise.all([loadOverview(), loadCategories()]);
      await loadVideos();
    } catch (error) {
      console.error(error);
    } finally {
      if (typeof EduTKAdmin.markDataReady === 'function') {
        EduTKAdmin.markDataReady();
      }
    }
  }

  function bindModalControls() {
    const modalTambah = document.getElementById('modalTambahMateri');
    const modalEdit = document.getElementById('modalEditMateri');
    const modalDelete = document.getElementById('deleteModal');

    document.getElementById('btnTambahMateri')?.addEventListener('click', () => {
      state.selectedVideoId = null;
      resetAddForm();
      modalTambah?.classList.remove('hidden');
    });

    document.getElementById('closeModalMateri')?.addEventListener('click', () => closeAddModal());
    document.getElementById('closeModalEditMateri')?.addEventListener('click', () => closeEditModal());
    document.getElementById('closeDeleteModal')?.addEventListener('click', () => closeDeleteModal());

    document.getElementById('overlay')?.addEventListener('click', () => {
      closeAddModal();
      closeEditModal();
      closeDeleteModal();
      closeCategoryModal();
      closeEditCategoryModal();
      closeDeleteCategoryModal();
    });

    document.getElementById('confirmDelete')?.addEventListener('click', deleteSelectedVideo);

    document.getElementById('formTambahMateri')?.addEventListener('submit', async event => {
      event.preventDefault();
      await submitAddForm();
    });

    document.getElementById('formEditMateri')?.addEventListener('submit', async event => {
      event.preventDefault();
      await submitEditForm();
    });

    document.getElementById('thumbnailMateriFile')?.addEventListener('change', event => handleThumbnailFile(event, 'thumbnailMateriPreview', 'add'));
    document.getElementById('editThumbnailMateriFile')?.addEventListener('change', event => handleThumbnailFile(event, 'editThumbnailPreview', 'edit'));

    document.getElementById('thumbnailMateri')?.addEventListener('input', event => {
      state.thumbnailAddPath = null;
      document.getElementById('thumbnailMateriPreview').src = toPreviewSrc(event.target.value);
    });
    document.getElementById('editThumbnailMateri')?.addEventListener('input', event => {
      state.thumbnailEditPath = null;
      document.getElementById('editThumbnailPreview').src = toPreviewSrc(event.target.value);
    });

    document.getElementById('btnTambahKategori')?.addEventListener('click', () => {
      document.getElementById('modalTambahKategori')?.classList.remove('hidden');
      document.getElementById('formTambahKategori')?.reset();
    });
    document.getElementById('closeModalKategori')?.addEventListener('click', () => closeCategoryModal());
    document.getElementById('closeModalEditKategori')?.addEventListener('click', () => closeEditCategoryModal());
    document.getElementById('closeModalDeleteKategori')?.addEventListener('click', () => closeDeleteCategoryModal());
    document.getElementById('cancelDeleteKategori')?.addEventListener('click', () => closeDeleteCategoryModal());
    document.getElementById('formTambahKategori')?.addEventListener('submit', async event => {
      event.preventDefault();
      await submitAddCategory();
    });
    document.getElementById('formEditKategori')?.addEventListener('submit', async event => {
      event.preventDefault();
      await submitEditCategory();
    });
    document.getElementById('confirmDeleteKategori')?.addEventListener('click', confirmDeleteCategory);
  }

  function bindFilters() {
    document.getElementById('searchMateri')?.addEventListener('input', event => {
      state.filters.search = event.target.value.trim().toLowerCase();
      loadVideos();
    });

    document.getElementById('filterKategori')?.addEventListener('change', event => {
      state.filters.categoryId = event.target.value;
      loadVideos();
    });
  }

  async function loadOverview() {
    try {
      const response = await EduTKAdmin.api.overview();
      state.overview = response.data;
      updateStats();
    } catch (error) {
      console.error(error);
    }
  }

  async function loadCategories() {
    try {
      const response = await EduTKAdmin.api.categories();
      state.categories = response.data || [];

      const options = state.categories
        .map(category => `<option value="${category.id}">${escapeHtml(category.name)}</option>`)
        .join('');

      const kategoriTambah = document.getElementById('kategoriMateri');
      const kategoriEdit = document.getElementById('editKategoriMateri');
      const filterKategori = document.getElementById('filterKategori');

      if (kategoriTambah) {
        kategoriTambah.innerHTML = `<option value="">Pilih kategori</option>${options}`;
      }
      if (kategoriEdit) {
        kategoriEdit.innerHTML = `<option value="">Pilih kategori</option>${options}`;
      }
        if (filterKategori) {
          filterKategori.innerHTML = `<option value="">Semua Kategori</option>${options}`;
          filterKategori.value = state.filters.categoryId || '';
        }

        renderCategoryTable();
        updateStats();
      } catch (error) {
        console.error(error);
        state.categories = [];
        renderCategoryTable();
        showToast('Gagal memuat kategori', 'error');
      }
    }

  async function loadVideos() {
    const tbody = document.getElementById('materi-table-body');
    if (!tbody) return;

    tbody.innerHTML = `<tr><td colspan="6" class="px-6 py-6 text-center text-sm text-gray-400">Memuat data...</td></tr>`;

    try {
      const response = await EduTKAdmin.api.videos();
      state.videos = response.data || [];

      updateStats();

      const filtered = state.videos.filter(video => {
        const matchesSearch =
          !state.filters.search ||
          video.title.toLowerCase().includes(state.filters.search) ||
          (video.description || '').toLowerCase().includes(state.filters.search);
        const matchesCategory = !state.filters.categoryId || String(video.category?.id || '') === state.filters.categoryId;
        return matchesSearch && matchesCategory;
      });

      if (!filtered.length) {
        tbody.innerHTML = `<tr><td colspan="6" class="px-6 py-6 text-center text-sm text-gray-400">Tidak ada materi yang cocok dengan pencarian.</td></tr>`;
        return;
      }

      const formatter = new Intl.DateTimeFormat('id-ID', { dateStyle: 'medium' });

      tbody.innerHTML = filtered
        .map((video, index) => {
          const created = video.createdAt ? formatter.format(new Date(video.createdAt)) : '-';
          return `
            <tr class="hover:bg-cyber-bg transition-colors">
              <td class="px-6 py-4 whitespace-nowrap text-sm">${index + 1}</td>
              <td class="px-6 py-4 whitespace-nowrap flex items-center gap-3">
                <i class="fas fa-book text-neon-green"></i>
                <span>${escapeHtml(video.title)}</span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm">${escapeHtml(video.category?.name || '-')}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">${created}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm">${video.durationMinutes || '-'} menit</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm">
                <button data-action="edit" data-id="${video.id}" class="text-blue-400 hover:text-blue-300 mr-3" title="Edit">
                  <i class="fas fa-edit"></i>
                </button>
                <button data-action="delete" data-id="${video.id}" class="text-red-400 hover:text-red-300" title="Hapus">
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
    } catch (error) {
      console.error(error);
      tbody.innerHTML = `<tr><td colspan="6" class="px-6 py-6 text-center text-sm text-red-400">Gagal memuat materi.</td></tr>`;
    }
  }

  function updateStats() {
    setText('materi-total-videos', state.videos.length);
    setText('materi-total-categories', state.categories.length);

    const totalQuestions = state.videos.reduce((sum, video) => sum + (video.questionCount || 0), 0);
    setText('materi-total-questions', totalQuestions);

    const totalAttempts = state.overview ? state.overview.totalAttempts : 0;
    setText('materi-total-attempts', totalAttempts);
  }

  function resetAddForm() {
    const form = document.getElementById('formTambahMateri');
    if (form) {
      form.reset();
    }
    state.thumbnailAddPath = null;
    const fileInput = document.getElementById('thumbnailMateriFile');
    if (fileInput) {
      fileInput.value = '';
    }
    const preview = document.getElementById('thumbnailMateriPreview');
    if (preview) {
      preview.src = '../assets/images/logo.png';
    }
  }

  async function submitAddForm() {
    const form = document.getElementById('formTambahMateri');
    if (!form) return;

    const payload = {
      title: form.querySelector('#judulMateri')?.value.trim() || '',
      categoryId: Number(form.querySelector('#kategoriMateri')?.value || 0),
      embedUrl: normalizeYouTubeUrl(form.querySelector('#linkEmbedYT')?.value || ''),
      thumbnailUrl: state.thumbnailAddPath || form.querySelector('#thumbnailMateri')?.value.trim() || '',
      durationMinutes: (() => {
        const value = form.querySelector('#durasiMateri')?.value;
        return value ? Number(value) : null;
      })(),
      description: form.querySelector('#deskripsiMateri')?.value.trim() || '',
    };

    if (!payload.title || !payload.categoryId) {
      showToast('Lengkapi judul dan kategori.', 'error');
      return;
    }

    if (!payload.embedUrl) {
      showToast('Link YouTube tidak valid.', 'error');
      return;
    }

    payload.slug = generateSlug(payload.title);
    if (!payload.slug) {
      showToast('Judul materi belum valid.', 'error');
      return;
    }

    try {
      await EduTKAdmin.api.createVideo(payload);
      closeAddModal();
      showToast('Materi berhasil ditambahkan', 'success');
      await loadVideos();
    } catch (error) {
      console.error(error);
      showToast(error.message, 'error');
    }
  }

  function openEditModal(id) {
    const video = state.videos.find(item => item.id === id);
    if (!video) return;

    resetEditForm();
    state.selectedVideoId = id;

    document.getElementById('editJudulMateri').value = video.title || '';
    document.getElementById('editKategoriMateri').value = video.category?.id || '';
    document.getElementById('editLinkEmbedYT').value = formatYoutubeInput(video.embedUrl);
    document.getElementById('editThumbnailMateri').value = video.thumbnailUrl || '';
    document.getElementById('editDurasiMateri').value = video.durationMinutes ?? '';
    document.getElementById('editDeskripsiMateri').value = video.description || '';
    document.getElementById('editThumbnailPreview').src = toPreviewSrc(video.thumbnailUrl);

    document.getElementById('modalEditMateri')?.classList.remove('hidden');
  }

  async function submitEditForm() {
    if (!state.selectedVideoId) return;
    const form = document.getElementById('formEditMateri');
    if (!form) return;

    const payload = {
      id: state.selectedVideoId,
      title: form.querySelector('#editJudulMateri')?.value.trim() || '',
      categoryId: Number(form.querySelector('#editKategoriMateri')?.value || 0),
      embedUrl: normalizeYouTubeUrl(form.querySelector('#editLinkEmbedYT')?.value || ''),
      thumbnailUrl: state.thumbnailEditPath || form.querySelector('#editThumbnailMateri')?.value.trim() || '',
      durationMinutes: (() => {
        const value = form.querySelector('#editDurasiMateri')?.value;
        return value ? Number(value) : null;
      })(),
      description: form.querySelector('#editDeskripsiMateri')?.value.trim() || '',
    };

    if (!payload.title || !payload.categoryId) {
      showToast('Lengkapi judul dan kategori.', 'error');
      return;
    }

    if (!payload.embedUrl) {
      showToast('Link YouTube tidak valid.', 'error');
      return;
    }

    payload.slug = generateSlug(payload.title);
    if (!payload.slug) {
      showToast('Judul materi belum valid.', 'error');
      return;
    }

    try {
      await EduTKAdmin.api.updateVideo(payload);
      closeEditModal();
      showToast('Materi berhasil diperbarui', 'success');
      await loadVideos();
    } catch (error) {
      console.error(error);
      showToast(error.message, 'error');
    }
  }

  function renderCategoryTable() {
    const tbody = document.getElementById('kategori-table-body');
    if (!tbody) return;

    if (!state.categories.length) {
      tbody.innerHTML = `<tr><td colspan="4" class="px-6 py-5 text-center text-sm text-gray-400">Belum ada kategori yang terdaftar.</td></tr>`;
      return;
    }

    const formatter = new Intl.DateTimeFormat('id-ID', { dateStyle: 'medium', timeStyle: 'short' });

    tbody.innerHTML = state.categories
      .map((category, index) => {
        const createdAt = category.createdAt ? formatter.format(new Date(category.createdAt)) : '-';
        return `
          <tr class="hover:bg-cyber-bg transition-colors">
            <td class="px-6 py-3 text-sm font-orbitron">${index + 1}</td>
            <td class="px-6 py-3 text-sm font-semibold text-neon-green">${escapeHtml(category.name)}</td>
            <td class="px-6 py-3 text-xs text-gray-400 font-mono">${createdAt}</td>
            <td class="px-6 py-3 text-sm whitespace-nowrap">
              <button data-action="edit-category" data-id="${category.id}" class="text-blue-400 hover:text-blue-300 mr-3" title="Edit kategori">
                <i class="fas fa-edit"></i>
              </button>
              <button data-action="delete-category" data-id="${category.id}" class="text-red-400 hover:text-red-300" title="Hapus kategori">
                <i class="fas fa-trash"></i>
              </button>
            </td>
          </tr>
        `;
      })
      .join('');

    tbody.querySelectorAll('button[data-action="edit-category"]').forEach(button => {
      button.addEventListener('click', () => openEditCategoryModal(Number(button.dataset.id)));
    });

    tbody.querySelectorAll('button[data-action="delete-category"]').forEach(button => {
      button.addEventListener('click', () => openDeleteCategoryModal(Number(button.dataset.id)));
    });
  }

  function openEditCategoryModal(categoryId) {
    const category = state.categories.find(item => item.id === categoryId);
    if (!category) {
      showToast('Kategori tidak ditemukan.', 'error');
      return;
    }

    state.editingCategoryId = categoryId;
    const modal = document.getElementById('modalEditKategori');
    const input = document.getElementById('editNamaKategori');
    if (input) {
      input.value = category.name;
    }
    modal?.classList.remove('hidden');
  }

  async function submitEditCategory() {
    const form = document.getElementById('formEditKategori');
    if (!form || !state.editingCategoryId) return;

    const name = form.editNamaKategori.value.trim();
    if (!name) {
      showToast('Nama kategori wajib diisi.', 'error');
      return;
    }

    try {
      const response = await EduTKAdmin.api.updateCategory({ id: state.editingCategoryId, name });
      showToast(response?.message || 'Kategori berhasil diperbarui.', 'success');
      closeEditCategoryModal();
      await loadCategories();
    } catch (error) {
      console.error(error);
      showToast(error.message || 'Gagal memperbarui kategori.', 'error');
    }
  }

  function openDeleteCategoryModal(categoryId) {
    state.deletingCategoryId = categoryId;
    document.getElementById('modalDeleteKategori')?.classList.remove('hidden');
  }

  async function confirmDeleteCategory() {
    if (!state.deletingCategoryId) return;
    const deletingId = state.deletingCategoryId;
    try {
      const response = await EduTKAdmin.api.deleteCategory({ id: deletingId });
      showToast(response?.message || 'Kategori berhasil dihapus.', 'success');
      if (String(state.filters.categoryId) === String(deletingId)) {
        state.filters.categoryId = '';
      }
      closeDeleteCategoryModal();
      await loadCategories();
    } catch (error) {
      console.error(error);
      showToast(error.message || 'Gagal menghapus kategori.', 'error');
    }
  }

  function closeEditCategoryModal() {
    state.editingCategoryId = null;
    document.getElementById('modalEditKategori')?.classList.add('hidden');
    const form = document.getElementById('formEditKategori');
    if (form) {
      form.reset();
    }
  }

  function closeDeleteCategoryModal() {
    state.deletingCategoryId = null;
    document.getElementById('modalDeleteKategori')?.classList.add('hidden');
  }

  function openDeleteModal(id) {
    state.selectedVideoId = id;
    document.getElementById('deleteModal')?.classList.remove('hidden');
  }

  async function deleteSelectedVideo() {
    if (!state.selectedVideoId) return;

    try {
      await EduTKAdmin.api.deleteVideo({ id: state.selectedVideoId });
      showToast('Materi berhasil dihapus', 'success');
      closeDeleteModal();
      await loadVideos();
    } catch (error) {
      console.error(error);
      showToast(error.message, 'error');
    }
  }

  function closeAddModal() {
    const modal = document.getElementById('modalTambahMateri');
    if (modal) {
      modal.classList.add('hidden');
    }
    resetAddForm();
  }

  function resetEditForm() {
    const form = document.getElementById('formEditMateri');
    if (form) {
      form.reset();
    }
    state.thumbnailEditPath = null;
    const fileInput = document.getElementById('editThumbnailMateriFile');
    if (fileInput) {
      fileInput.value = '';
    }
    const preview = document.getElementById('editThumbnailPreview');
    if (preview) {
      preview.src = '../assets/images/logo.png';
    }
  }

  function closeEditModal() {
    const modal = document.getElementById('modalEditMateri');
    if (modal) {
      modal.classList.add('hidden');
    }
    resetEditForm();
    state.selectedVideoId = null;
  }

  function closeDeleteModal() {
    const modal = document.getElementById('deleteModal');
    if (modal) {
      modal.classList.add('hidden');
    }
    state.selectedVideoId = null;
  }

  function closeCategoryModal() {
    const modal = document.getElementById('modalTambahKategori');
    if (modal) {
      modal.classList.add('hidden');
    }
    const form = document.getElementById('formTambahKategori');
    if (form) {
      form.reset();
    }
  }

  async function handleThumbnailFile(event, previewId, mode) {
    const file = event.target.files?.[0];
    const previewEl = document.getElementById(previewId);
    if (!previewEl) return;

    if (!file) {
      if (mode === 'add') {
        state.thumbnailAddPath = null;
      } else {
        state.thumbnailEditPath = null;
      }
      previewEl.src = '../assets/images/logo.png';
      return;
    }

    const tempUrl = URL.createObjectURL(file);
    previewEl.src = tempUrl;

    try {
      const formData = new FormData();
      formData.append('file', file);

      const response = await EduTKAdmin.api.uploadAsset(formData);
      if (!response?.success || !response?.path) {
        throw new Error(response?.message || 'Upload thumbnail gagal.');
      }

      if (mode === 'add') {
        state.thumbnailAddPath = response.path;
      } else {
        state.thumbnailEditPath = response.path;
      }
    } catch (error) {
      console.error(error);
      showToast(error.message || 'Gagal mengunggah thumbnail.', 'error');
      if (mode === 'add') {
        state.thumbnailAddPath = null;
      } else {
        state.thumbnailEditPath = null;
      }
      previewEl.src = '../assets/images/logo.png';
    }
  }

  function toPreviewSrc(value) {
    if (!value) return '../assets/images/logo.png';
    if (/^(data:|https?:)/i.test(value)) return value;
    return value.startsWith('../') ? value : `../${value.replace(/^\/+/, '')}`;
  }

  function setText(id, value) {
    const el = document.getElementById(id);
    if (el) {
      el.textContent = value;
    }
  }

  function generateSlug(value) {
    if (!value) return '';
    return value
      .toString()
      .normalize('NFD')
      .replace(/[\u0300-\u036f]/g, '')
      .toLowerCase()
      .replace(/[^a-z0-9]+/g, '-')
      .replace(/^-+|-+$/g, '')
      .replace(/-{2,}/g, '-');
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

  async function submitAddCategory() {
    const form = document.getElementById('formTambahKategori');
    if (!form) return;

    const payload = {
      name: form.namaKategori.value.trim(),
    };

    if (!payload.name) {
      showToast('Nama kategori wajib diisi.', 'error');
      return;
    }

    payload.slug = generateSlug(payload.name);
    if (!payload.slug) {
      showToast('Nama kategori belum valid.', 'error');
      return;
    }

    try {
      const response = await EduTKAdmin.api.createCategory(payload);
      showToast('Kategori berhasil ditambahkan.', 'success');
      closeCategoryModal();
      await loadCategories();
      if (response?.data?.id) {
        const selectAdd = document.getElementById('kategoriMateri');
        const selectEdit = document.getElementById('editKategoriMateri');
        if (selectAdd) selectAdd.value = String(response.data.id);
        if (selectEdit) selectEdit.value = String(response.data.id);
      }
    } catch (error) {
      console.error(error);
      showToast(error.message, 'error');
    }
  }
})();
