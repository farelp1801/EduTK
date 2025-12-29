(() => {
  const CURRENT_SCRIPT = document.currentScript ?? document.querySelector('script[src*="admin-core"]');
  const SCRIPT_URL = CURRENT_SCRIPT ? CURRENT_SCRIPT.src : new URL('../admin/js/admin-core.js', window.location.href).href;
  const ROOT_URL = new URL('../../', SCRIPT_URL);
  const API_ROOT = new URL('api/', ROOT_URL);
  const LANDING_URL = new URL('index.php', ROOT_URL);

  const AdminAPI = {
    async request(endpoint, { method = 'GET', body, params } = {}) {
      const url = new URL(endpoint.replace(/^\//, ''), API_ROOT);
      if (params && typeof params === 'object') {
        Object.entries(params).forEach(([key, value]) => {
          if (value !== undefined && value !== null && value !== '') {
            url.searchParams.append(key, value);
          }
        });
      }

      const originalMethod = (method || 'GET').toUpperCase();
      let effectiveMethod = originalMethod;
      let payload = body;
      const isFormData = payload instanceof FormData;
      let isJsonPayload = false;

      if (!isFormData && payload !== undefined && payload !== null) {
        if (typeof payload !== 'object') {
          throw new Error('Payload harus berupa object atau FormData');
        }
        payload = { ...payload };
        isJsonPayload = true;
      }

      if (!['GET', 'HEAD', 'POST'].includes(originalMethod)) {
        effectiveMethod = 'POST';
        if (isFormData) {
          if (!payload.has('_method')) {
            payload.append('_method', originalMethod);
          }
        } else {
          const base = isJsonPayload ? payload : {};
          payload = { ...base, _method: originalMethod };
          isJsonPayload = true;
        }
      }

      const options = {
        method: effectiveMethod,
        cache: 'no-store',
        headers: {
          Accept: 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          'Cache-Control': 'no-store',
        },
        credentials: 'same-origin',
      };

      if (isFormData) {
        options.body = payload;
      } else if (isJsonPayload) {
        options.headers['Content-Type'] = 'application/json';
        options.body = JSON.stringify(payload);
      } else if (payload !== undefined && payload !== null) {
        options.body = payload;
      }

      if (['GET', 'HEAD'].includes(originalMethod)) {
        url.searchParams.set('_', Date.now().toString());
      }

      const response = await fetch(url, options);
      const text = await response.text();

      let data = null;
      if (text) {
        try {
          data = JSON.parse(text);
        } catch (error) {
          const snippet = text.trim().slice(0, 120);
          const message = response.ok
            ? 'Gagal memproses respons server. Coba refresh (Ctrl/Cmd + F5).'
            : `Permintaan gagal (${response.status}).`;
          throw new Error(`${message} ${snippet ? `Respons: ${snippet}` : ''}`.trim());
        }
      }

      if (!response.ok) {
        const message = data?.message || `Permintaan gagal (${response.status})`;
        throw new Error(message);
      }

      return data;
    },

    session: () => AdminAPI.request('auth/session.php'),
    logout: () => AdminAPI.request('auth/logout.php', { method: 'POST' }),

    overview: () => AdminAPI.request('admin/overview.php'),
    users: params => AdminAPI.request('admin/users.php', { params }),
    createUser: payload => AdminAPI.request('admin/users.php', { method: 'POST', body: payload }),
    updateUser: payload => AdminAPI.request('admin/users.php', { method: 'PATCH', body: payload }),
    deleteUser: payload => AdminAPI.request('admin/users.php', { method: 'DELETE', body: payload }),

    categories: () => AdminAPI.request('admin/categories.php'),
    createCategory: payload => AdminAPI.request('admin/categories.php', { method: 'POST', body: payload }),
    updateCategory: payload => AdminAPI.request('admin/categories.php', { method: 'PATCH', body: payload }),
    deleteCategory: payload => AdminAPI.request('admin/categories.php', { method: 'DELETE', body: payload }),

    videos: () => AdminAPI.request('admin/videos.php'),
    createVideo: payload => AdminAPI.request('admin/videos.php', { method: 'POST', body: payload }),
    updateVideo: payload => AdminAPI.request('admin/videos.php', { method: 'PATCH', body: payload }),
    deleteVideo: payload => AdminAPI.request('admin/videos.php', { method: 'DELETE', body: payload }),

    quiz: params => AdminAPI.request('admin/quiz.php', { params }),
    createQuestion: payload => AdminAPI.request('admin/quiz.php', { method: 'POST', body: payload }),
    updateQuestion: payload => AdminAPI.request('admin/quiz.php', { method: 'PATCH', body: payload }),
    deleteQuestion: payload => AdminAPI.request('admin/quiz.php', { method: 'DELETE', body: payload }),
    uploadAsset: formData => AdminAPI.request('admin/upload.php', { method: 'POST', body: formData }),
  };

  function showToast(message, type = 'info') {
    if (!message) {
      return;
    }

    let container = document.getElementById('toast-container');
    if (!container) {
      container = document.createElement('div');
      container.id = 'toast-container';
      container.style.position = 'fixed';
      container.style.top = '';
      container.style.right = '1.25rem';
      container.style.bottom = '1.25rem';
      container.style.zIndex = '9999';
      container.style.display = 'flex';
      container.style.flexDirection = 'column';
      container.style.gap = '0.5rem';
      document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    toast.textContent = message;
    toast.className = `px-4 py-2 rounded-lg shadow-lg font-mono text-sm transition ${
      type === 'error'
        ? 'bg-red-600 text-white'
        : type === 'success'
        ? 'bg-neon-green/90 text-cyber-bg font-semibold'
        : 'bg-gray-900/90 text-white'
    }`;

    container.appendChild(toast);

    requestAnimationFrame(() => {
      toast.style.opacity = '1';
    });

    setTimeout(() => {
      toast.style.opacity = '0';
      toast.style.transform = 'translateY(-6px)';
      setTimeout(() => {
        toast.remove();
        if (!container.hasChildNodes()) {
          container.remove();
        }
      }, 250);
    }, 3500);
  }

  async function ensureAdminSession() {
    try {
      const session = await AdminAPI.session();
      if (!session?.authenticated || session.user?.role !== 'admin') {
        window.location.href = new URL('index.php?login=admin', ROOT_URL).toString();
        return null;
      }
      return session.user;
    } catch (error) {
      window.location.href = new URL('index.php?login=admin', ROOT_URL).toString();
      return null;
    }
  }

  function queueToast(message, type = 'info') {
    try {
      sessionStorage.setItem('edutk_toast', JSON.stringify({ message, type }));
    } catch (error) {
      console.error('Failed to store toast message', error);
    }
  }

  function flushQueuedToast() {
    try {
      const stored = sessionStorage.getItem('edutk_toast');
      if (!stored) {
        return;
      }
      sessionStorage.removeItem('edutk_toast');
      const payload = JSON.parse(stored);
      if (payload?.message) {
        showToast(payload.message, payload.type);
      }
    } catch (error) {
      console.error('Failed to display queued toast', error);
    }
  }

  async function initializeAdminPage(callback) {
    const user = await ensureAdminSession();
    if (!user) return;

    flushQueuedToast();
    document.body?.classList.remove('is-preload');

    if (typeof callback === 'function') {
      callback(user);
    }
  }

  function markDataPending() {
    if (document.body) {
      document.body.classList.add('admin-data-pending');
      document.body.classList.remove('admin-data-ready');
    }
  }

  function markDataReady() {
    if (document.body) {
      document.body.classList.add('admin-data-ready');
      document.body.classList.remove('admin-data-pending');
    }
  }

  window.EduTKAdmin = {
    api: AdminAPI,
    init: initializeAdminPage,
    ensureAdminSession,
    queueToast,
    showToast,
    markDataPending,
    markDataReady,
  };

  window.showToast = showToast;
})();
