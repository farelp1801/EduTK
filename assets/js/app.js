
(() => {
  'use strict';

  const CURRENT_SCRIPT = document.currentScript ?? document.querySelector('script[src*="assets/js/app.js"]');
  const SCRIPT_URL = CURRENT_SCRIPT ? CURRENT_SCRIPT.src : new URL('assets/js/app.js', window.location.href).href;
  const ROOT_URL = new URL('../../', SCRIPT_URL);
  const API_ROOT = new URL('api/', ROOT_URL);
  const ASSET_ROOT = new URL('assets/', ROOT_URL);

  const PAGE_URLS = {
    index: { path: 'index.php' },
    dashboard: { path: 'main.php', params: { page: 'dashboard' } },
    leaderboard: { path: 'main.php', params: { page: 'leaderboard' } },
    video: { path: 'main.php', params: { page: 'video' } },
    result: { path: 'main.php', params: { page: 'result' } },
    about: { path: 'main.php', params: { page: 'about' } },
  };

  const ADMIN_PAGE_URLS = {
    dashboard: 'admin/dashboard.php',
  };

  const state = {
    page: getCurrentPage(),
    user: null,
    categories: [],
    videoFilters: {
      search: '',
      categoryId: null,
    },
    videos: [],
    currentVideo: null,
    quiz: [],
    quizIndex: 0,
    quizAnswers: new Map(),
    quizStartTime: null,
    leaderboardCategory: null,
    leaderboardData: [],
  };

  let spaEnabled = false;
  let viewContainer = null;
  let isSpaNavigating = false;
  let viewLoadingDelayTimeout = null;

  function initSpaRouter() {
    viewContainer = document.getElementById('app-view');
    spaEnabled = Boolean(viewContainer);

    if (!spaEnabled) {
      return;
    }

    if (!viewContainer.classList.contains('transition-opacity')) {
      viewContainer.classList.add('transition-opacity', 'duration-200', 'ease-out');
    }

    document.addEventListener('click', handleSpaLinkClick);
    window.addEventListener('popstate', event => {
      if (!spaEnabled) {
        return;
      }
      const stateData = event.state || {};
      const targetPage = normalizePageName(stateData.page ?? state.page);
      const params = stateData.params ?? parseUrlParams(new URL(window.location.href, window.location.origin));
      spaNavigate(targetPage, params, {
        replace: true,
        skipHistory: true,
        silent: true,
      }).catch(error => {
        console.error('SPA navigation (popstate) failed', error);
      });
    });

    const currentUrl = new URL(window.location.href);
    const initialParams = parseUrlParams(currentUrl);

    if (!window.history.state || window.history.state.page !== state.page) {
      window.history.replaceState(createHistoryState(state.page, initialParams), '', currentUrl.pathname + currentUrl.search);
    }

    updateNavActive(state.page);
  }

  function handleSpaLinkClick(event) {
    if (!spaEnabled || event.defaultPrevented || event.button !== 0) {
      return;
    }

    if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
      return;
    }

    const anchor = event.target instanceof Element ? event.target.closest('a[data-spa-link]') : null;
    if (!anchor) {
      return;
    }

    if (anchor.dataset.spaLink === 'false') {
      return;
    }

    if (anchor.hasAttribute('download')) {
      return;
    }

    if (anchor.target && anchor.target !== '_self') {
      return;
    }

    const href = anchor.getAttribute('href');
    if (!href || href.startsWith('#')) {
      return;
    }

    const url = new URL(href, window.location.href);
    if (url.origin !== window.location.origin) {
      return;
    }

    const pageParam = url.searchParams.get('page');
    const pathPart = url.pathname.substring(url.pathname.lastIndexOf('/') + 1);
    const targetPage = normalizePageName(pageParam || pathPart);
    if (!targetPage || targetPage === 'index') {
      return;
    }

    event.preventDefault();
    const params = parseUrlParams(url);

    spaNavigate(targetPage, params, {
      sourceAnchor: anchor,
    }).catch(error => {
      console.error('SPA navigation failed', error);
      window.location.href = url.pathname + url.search;
    });
  }

  function parseUrlParams(url) {
    const params = {};
    const source = url instanceof URL ? url : new URL(String(url), window.location.origin);
    source.searchParams.forEach((value, key) => {
      if (key === 'fragment' || key === 'page') {
        return;
      }
      params[key] = value;
    });
    return params;
  }

  function createHistoryState(pageKey, params = {}) {
    return {
      page: normalizePageName(pageKey),
      params: { ...params },
    };
  }

  function mapPageToNavKey(pageKey) {
    switch (pageKey) {
      case 'leaderboard':
        return 'leaderboard';
      case 'about':
        return 'about';
      default:
        return 'main';
    }
  }

  function updateNavActive(pageKey) {
    const navKey = mapPageToNavKey(pageKey);
    document.querySelectorAll('[data-nav-key]').forEach(link => {
      if (!(link instanceof HTMLElement)) {
        return;
      }

      const isNavLink = link.classList.contains('nav-link');
      const isMain = link.dataset.navKey === 'main';

      if (isMain && !isNavLink) {
        link.classList.remove('nav-active');
        link.removeAttribute('aria-current');
        link.classList.remove('text-neon-green');
        return;
      }

      if (link.dataset.navKey === navKey) {
        link.classList.add('nav-active');
        link.setAttribute('aria-current', 'page');
        if (!isNavLink) {
          link.classList.add('text-neon-green');
        }
      } else {
        link.classList.remove('nav-active');
        link.removeAttribute('aria-current');
        if (!isNavLink) {
          link.classList.remove('text-neon-green');
        }
      }
    });
  }

  function setViewLoading(isLoading) {
    if (!spaEnabled || !viewContainer) {
      return;
    }

    if (isLoading) {
      if (viewLoadingDelayTimeout) {
        clearTimeout(viewLoadingDelayTimeout);
      }
      viewLoadingDelayTimeout = setTimeout(() => {
        viewContainer.classList.add('app-view-hidden');
      }, 60);
    } else {
      if (viewLoadingDelayTimeout) {
        clearTimeout(viewLoadingDelayTimeout);
        viewLoadingDelayTimeout = null;
      }
      requestAnimationFrame(() => {
        viewContainer.classList.remove('app-view-hidden');
      });
    }
  }

  function bindOnce(element, eventName, handler, key = '') {
    if (!element) {
      return;
    }
    const flagKey = key ? `bound${key}` : 'boundListener';
    if (element.dataset[flagKey]) {
      return;
    }
    element.dataset[flagKey] = 'true';
    element.addEventListener(eventName, handler);
  }

  function bindPersistent(element, eventName, key, handler) {
    if (!element) {
      return;
    }
    const prop = `__edutk_${key}`;
    if (element[prop]) {
      element.removeEventListener(eventName, element[prop]);
    }
    element[prop] = handler;
    element.addEventListener(eventName, handler);
  }

  async function spaNavigate(pageKey, params = {}, options = {}) {
    if (!spaEnabled) {
      const targetUrl = getPageUrl(pageKey, params);
      if (options.replace) {
        window.location.replace(targetUrl);
      } else {
        window.location.href = targetUrl;
      }
      return;
    }

    if (isSpaNavigating) {
      return;
    }

    const normalized = normalizePageName(pageKey);
    const destination = new URL(getPageUrl(normalized, params), window.location.origin);
    const fragmentUrl = new URL(destination.href);
    fragmentUrl.searchParams.set('fragment', '1');
    fragmentUrl.searchParams.set('_', Date.now().toString());

    const previousState = window.history.state;
    const previousUrl = window.location.pathname + window.location.search;

    try {
      isSpaNavigating = true;
      setViewLoading(true);

      const response = await fetch(fragmentUrl, {
        credentials: 'same-origin',
        cache: 'no-store',
        headers: {
          'X-Requested-With': 'fetch',
          'Cache-Control': 'no-store',
        },
      });

      if (!response.ok) {
        throw new Error(`Gagal memuat halaman ${normalized}.`);
      }

      const html = await response.text();

      if (!options.skipHistory) {
        const historyState = createHistoryState(normalized, params);
        if (options.replace) {
          window.history.replaceState(historyState, '', destination.pathname + destination.search);
        } else {
          window.history.pushState(historyState, '', destination.pathname + destination.search);
        }
      }

      viewContainer.innerHTML = html;
      viewContainer.dataset.page = normalized;
      window.__EDUTK_PAGE = normalized;
      state.page = normalized;

      updateNavActive(normalized);
      updateAdminAccess();
      initLogoutModal();
      initUserModal();
      initializeAudio();
      window.scrollTo({ top: 0, behavior: 'smooth' });

      await routeCurrentPage();
    } catch (error) {
      console.error(error);
      if (!options.silent) {
        showToast(error.message || 'Terjadi kesalahan saat memuat halaman.', 'error');
      }
      if (!options.skipHistory) {
        const fallbackState =
          previousState ??
          createHistoryState(normalizePageName(previousUrl.split('?')[0].split('/').pop() || ''), parseUrlParams(new URL(previousUrl, window.location.origin)));
        window.history.replaceState(fallbackState, '', previousUrl);
      }
      if (!options.allowFallback) {
        window.location.href = destination.pathname + destination.search;
      }
    } finally {
      setViewLoading(false);
      isSpaNavigating = false;
    }
  }

  async function goToPage(pageKey, params = {}, options = {}) {
    return spaNavigate(pageKey, params, options);
  }

  function normalizeVideoId(value) {
    const id = Number(value);
    if (!Number.isFinite(id) || id <= 0) {
      return null;
    }
    return id;
  }

  function openVideoDetail(videoId, options = {}) {
    const id = normalizeVideoId(videoId);
    if (!id) {
      showToast('Materi belum tersedia.', 'error');
      return;
    }
    goToPage('video', { id }, options);
  }

  const audioSources = {
    click: new URL('audio/pop_100ms_440Hz.wav', ASSET_ROOT).href,
    start: new URL('audio/tick_120ms_650Hz.wav', ASSET_ROOT).href,
    select: new URL('audio/blip_80ms_glide_500_to_700.wav', ASSET_ROOT).href,
    submit: new URL('audio/chime_200ms_C_to_E.wav', ASSET_ROOT).href,
    success: new URL('audio/success_arpeggio_300ms_CEG.wav', ASSET_ROOT).href,
    neutral: new URL('audio/neutral_200ms_500Hz.wav', ASSET_ROOT).href,
    error: new URL('audio/error_buzz_150ms_200Hz.wav', ASSET_ROOT).href,
  };

  const DEFAULT_THUMBNAIL = new URL('images/logo.png', ASSET_ROOT).href;

  function getPageUrl(key, extraParams = {}) {
    const entry = PAGE_URLS[key];
    if (!entry) {
      return key;
    }

    const url = new URL(entry.path, ROOT_URL);
    const params = new URLSearchParams(entry.params || {});
    Object.entries(extraParams).forEach(([paramKey, value]) => {
      if (value !== undefined && value !== null) {
        params.set(paramKey, value);
      }
    });

    url.search = params.toString();
    return `${url.pathname}${url.search}`;
  }

  function getAdminPageUrl(key) {
    const target = ADMIN_PAGE_URLS[key] ?? key;
    const url = new URL(target, ROOT_URL);
    return url.pathname + url.search;
  }

  function normalizePageName(page) {
    const cleaned = (page || '').split('?')[0].toLowerCase();
    if (!cleaned || cleaned === 'index.php' || cleaned === 'index.html' || cleaned === 'index') {
      return 'index';
    }

    if (cleaned === 'main.php' || cleaned === 'main' || cleaned === 'dashboard') {
      return 'dashboard';
    }

    const mapping = {
      'video.php': 'video',
      'leaderboard.php': 'leaderboard',
      'result.php': 'result',
      'about.php': 'about',
    };

    return mapping[cleaned] ?? cleaned;
  }

  function resolveAssetPath(path) {
    if (!path) {
      return '';
    }
    if (/^(?:[a-z]+:)?\/\//i.test(path) || path.startsWith('data:')) {
      return path;
    }
    return new URL(path.replace(/^\/+/, ''), ROOT_URL).href;
  }

  const audioCache = new Map();
  let audioReady = false;

  function initializeAudio() {
    if (audioReady) {
      bindSoundAttributes();
      return;
    }

    Object.entries(audioSources).forEach(([key, src]) => {
      const audio = new Audio(src);
      audio.preload = 'auto';
      audio.load();
      audioCache.set(key, audio);
    });

    document.addEventListener(
      'click',
      event => {
        if (!(event.target instanceof Element)) {
          return;
        }

        const interactive = event.target.closest('[data-sound], button, a, [role="button"], .neon-btn');
        if (!interactive) {
          return;
        }

        if (interactive.hasAttribute('data-sound-skip') || interactive.dataset.sound === 'skip') {
          return;
        }

        if (interactive instanceof HTMLButtonElement && interactive.disabled) {
          return;
        }

        const disabledAncestor = interactive.closest('button[disabled]');
        if (disabledAncestor) {
          return;
        }

        const soundKey = interactive.dataset.sound || determineDefaultSound(interactive);
        const shouldWait = interactive.dataset.soundWait === 'true';

        if (soundKey) {
          playSound(soundKey);
          if (shouldWait && interactive instanceof HTMLAnchorElement) {
            event.preventDefault();
            const href = interactive.getAttribute('href');
            if (href) {
              setTimeout(() => {
                window.location.href = href;
              }, 140);
            }
            return;
          }
        }
      },
      true
    );

    audioReady = true;
    bindSoundAttributes();
  }

  function determineDefaultSound(element) {
    const tagName = element.tagName;
    if (tagName === 'BUTTON') {
      return 'click';
    }
    if (tagName === 'A') {
      if (element.classList.contains('nav-link') || element.classList.contains('neon-btn')) {
        return 'click';
      }
      const href = element.getAttribute('href') || '';
      if (href && !href.startsWith('#')) {
        return 'click';
      }
    }
    if (element.classList.contains('neon-btn') || element.classList.contains('filter-btn')) {
      return 'click';
    }
    if (element.hasAttribute('role') && element.getAttribute('role') === 'button') {
      return 'click';
    }
    return null;
  }

  function bindSoundAttributes() {
    const prevBtn = document.getElementById('prev-btn');
    const nextBtn = document.getElementById('next-btn');
    const submitBtn = document.getElementById('submit-quiz');

    prevBtn?.setAttribute('data-sound', 'start');
    nextBtn?.setAttribute('data-sound', 'start');
    submitBtn?.setAttribute('data-sound-skip', 'true');
  }

  function playSound(key) {
    const source = audioCache.get(key);
    if (!source) {
      return;
    }

    try {
      source.currentTime = 0;
      const promise = source.play();
      if (promise instanceof Promise) {
        promise.catch(() => {});
      }
      return;
    } catch (error) {
      // Continue to fallback
    }

    try {
      const fallback = new Audio(source.src);
      fallback.volume = source.volume ?? 1;
      const attempt = fallback.play();
      if (attempt instanceof Promise) {
        attempt.catch(() => {});
      }
    } catch (error) {
      // Ignore playback errors caused by browser policies
    }
  }

  const API = {
    async request(endpoint, { method = 'GET', body, params } = {}) {
      const url = new URL(endpoint.replace(/^\//, ''), API_ROOT);
      const normalizedMethod = (method || 'GET').toUpperCase();

      if (params && typeof params === 'object') {
        Object.entries(params).forEach(([key, value]) => {
          if (value !== undefined && value !== null && value !== '') {
            url.searchParams.append(key, value);
          }
        });
      }

      if (['GET', 'HEAD'].includes(normalizedMethod)) {
        url.searchParams.set('_', Date.now().toString());
      }

      const options = {
        method: normalizedMethod,
        cache: 'no-store',
        headers: {
          Accept: 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          'Cache-Control': 'no-store',
        },
        credentials: 'same-origin',
      };

      if (body !== undefined && body !== null) {
        options.headers['Content-Type'] = 'application/json';
        options.body = JSON.stringify(body);
      }

      const response = await fetch(url.toString(), options);
      const text = await response.text();
      let data = null;

      if (text) {
        try {
          data = JSON.parse(text);
        } catch (error) {
          const snippet = text.trim().slice(0, 140);
          console.error('Gagal parsing JSON', { endpoint, snippet });
          throw new Error('Server mengirim data lawas. Silakan refresh (Ctrl/Cmd + F5) untuk memuat versi terbaru.');
        }
      }

      if (!response.ok) {
        const message = data?.message || `Permintaan gagal (${response.status})`;
        throw new Error(message);
      }

      return data;
    },

    session: () => API.request('auth/session.php'),
    login: (username, password) => API.request('auth/login.php', { method: 'POST', body: { username, password } }),
    register: (username, password, confirmPassword) =>
      API.request('auth/register.php', { method: 'POST', body: { username, password, confirmPassword } }),
    logout: () => API.request('auth/logout.php', { method: 'POST' }),
    categories: () => API.request('videos/categories.php'),
    videos: params => API.request('videos/list.php', { params }),
    videoDetail: params => API.request('videos/detail.php', { params }),
    submitQuiz: payload => API.request('quizzes/submit.php', { method: 'POST', body: payload }),
    latestAttempt: params => API.request('quizzes/latest.php', { params }),
    leaderboard: params => API.request('leaderboard/list.php', { params }),
    userStats: () => API.request('user/stats.php'),
  };

  document.addEventListener('DOMContentLoaded', () => {
    init().catch(error => {
      console.error(error);
      showToast(error.message, 'error');
    });
  });

  async function init() {
    await hydrateSession();
    setupGlobalUI();
    await routeCurrentPage();
  }

  function getCurrentPage() {
    if (typeof window.__EDUTK_PAGE === 'string' && window.__EDUTK_PAGE) {
      return window.__EDUTK_PAGE.toLowerCase();
    }

    const params = new URLSearchParams(window.location.search);
    const pageParam = params.get('page');
    if (pageParam) {
      return pageParam.toLowerCase();
    }

    const path = window.location.pathname;
    const file = path.substring(path.lastIndexOf('/') + 1);
    if (!file) {
      return 'index.php';
    }
    return file.split('?')[0] || 'index.php';
  }

  async function hydrateSession() {
    try {
      const session = await API.session();
      if (session?.authenticated) {
        state.user = session.user;
      }
    } catch (error) {
      // Session endpoint returns 401 when not authenticated; ignore to allow guest flow on landing page.
    }
  }

  async function routeCurrentPage() {
    const pageKey = normalizePageName(state.page);
    state.page = pageKey;
    updateNavActive(pageKey);

    if (pageKey === 'index' && state.user) {
      window.location.href = getPageUrl('dashboard');
      return;
    }

    const protectedPages = new Set(['dashboard', 'video', 'leaderboard', 'result']);
    if (!state.user && protectedPages.has(pageKey)) {
      window.location.href = getPageUrl('index');
      return;
    }

    switch (pageKey) {
      case 'index':
        initLandingPage();
        break;
      case 'dashboard':
        await initMainPage();
        break;
      case 'video':
        await initVideoPage();
        break;
      case 'leaderboard':
        await initLeaderboardPage();
        break;
      case 'result':
        await initResultPage();
        break;
      default:
        break;
    }
  }

  function setupGlobalUI() {
    flushQueuedToast();
    updateUsernameDisplay();
    updateAdminAccess();
    initMobileMenu();
    initLogoutModal();
    initUserModal();
    initializeAudio();
    initSpaRouter();
    exposeAuthHelpers();
    requestAnimationFrame(() => document.body?.classList.remove('is-preload'));
  }

  function updateUsernameDisplay() {
    const usernameEl = document.getElementById('username');
    if (usernameEl) {
      usernameEl.textContent = state.user ? state.user.username : '';
    }
  }

  function updateAdminAccess() {
    const isAdmin = state.user && state.user.role === 'admin';
    const adminElements = document.querySelectorAll('[data-admin-visible-class]');
    adminElements.forEach(element => {
      const classes = (element.dataset.adminVisibleClass || '').split(/\s+/).filter(Boolean);
      if (isAdmin) {
        element.classList.remove('hidden');
        classes.forEach(cls => element.classList.add(cls));
        element.setAttribute('aria-hidden', 'false');
      } else {
        classes.forEach(cls => element.classList.remove(cls));
        element.classList.add('hidden');
        element.setAttribute('aria-hidden', 'true');
      }
    });
  }

  function initMobileMenu() {
    const toggleButton = document.getElementById('toggleMenu');
    const mobileMenu = document.getElementById('mobileMenu');

    if (!toggleButton || !mobileMenu) {
      return;
    }

    toggleButton.addEventListener('click', () => {
      mobileMenu.classList.toggle('hidden');
    });

    mobileMenu.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', () => mobileMenu.classList.add('hidden'));
    });
  }

  function initLogoutModal() {
    const logoutBtn = document.getElementById('logout-btn');
    const logoutModal = document.getElementById('logout-modal');
    const closeLogoutModal = document.getElementById('closeLogoutModal');
    const cancelLogout = document.getElementById('cancel-logout');
    const confirmLogout = document.getElementById('confirm-logout');

    if (!logoutBtn || !logoutModal) {
      return;
    }

    const hideModal = () => logoutModal.classList.add('hidden');
    const showModal = () => logoutModal.classList.remove('hidden');

    bindPersistent(logoutBtn, 'click', 'logoutShow', showModal);
    closeLogoutModal?.addEventListener('click', hideModal);
    cancelLogout?.addEventListener('click', hideModal);
    confirmLogout?.addEventListener('click', async () => {
      try {
        await API.logout();
        sessionStorage.removeItem('lastAttemptId');
        state.user = null;
        updateUsernameDisplay();
        updateAdminAccess();
        queueToast('Berhasil logout dari EDUTK.', 'success');
        window.location.href = getPageUrl('index');
      } catch (error) {
        showToast(error.message, 'error');
      }
    });
  }

  function initUserModal() {
    const openBtn = document.getElementById('openUserModal');
    const userModal = document.getElementById('userModal');
    const closeBtn = document.getElementById('closeUserModal');
    const tabName = document.getElementById('tabName');
    const tabPassword = document.getElementById('tabPassword');
    const formName = document.getElementById('formName');
    const formPassword = document.getElementById('formPassword');

    if (!userModal) {
      return;
    }

    const hideModal = () => userModal.classList.add('hidden');
    const showModal = () => userModal.classList.remove('hidden');

    bindPersistent(openBtn, 'click', 'userModalOpen', showModal);
    closeBtn?.addEventListener('click', hideModal);
    userModal.addEventListener('click', event => {
      if (event.target === userModal) {
        hideModal();
      }
    });

    if (tabName && tabPassword && formName && formPassword) {
      tabName.addEventListener('click', () => {
        tabName.classList.add('text-neon-green', 'border-b-2', 'border-neon-green');
        tabPassword.classList.remove('text-neon-green', 'border-b-2', 'border-neon-green');
        formName.classList.remove('hidden');
        formPassword.classList.add('hidden');
      });

      tabPassword.addEventListener('click', () => {
        tabPassword.classList.add('text-neon-green', 'border-b-2', 'border-neon-green');
        tabName.classList.remove('text-neon-green', 'border-b-2', 'border-neon-green');
        formPassword.classList.remove('hidden');
        formName.classList.add('hidden');
      });
    }

    formName?.addEventListener('submit', event => {
      event.preventDefault();
      showToast('Fitur ubah nama akan hadir pada versi berikutnya.', 'info');
    });

    formPassword?.addEventListener('submit', event => {
      event.preventDefault();
      showToast('Silakan hubungi admin untuk reset password.', 'info');
    });
  }
  function exposeAuthHelpers() {
    window.showLoginModal = () => toggleAuthModal(true);
    window.hideAuthModal = () => toggleAuthModal(false);
    window.switchAuthTab = tab => switchAuthTab(tab);
    window.previousQuestion = () => changeQuestion(-1);
    window.nextQuestion = () => changeQuestion(1);
    window.submitQuiz = () => submitQuizHandler();
  }

  function toggleAuthModal(show) {
    const modal = document.getElementById('auth-modal');
    if (!modal) return;
    modal.classList[show ? 'remove' : 'add']('hidden');
  }

  function switchAuthTab(tab) {
    const loginTab = document.getElementById('login-tab');
    const registerTab = document.getElementById('register-tab');
    const loginForm = document.getElementById('login-form');
    const registerForm = document.getElementById('register-form');

    if (!loginTab || !registerTab || !loginForm || !registerForm) {
      return;
    }

    if (tab === 'register') {
      registerTab.classList.add('auth-tab-active');
      loginTab.classList.remove('auth-tab-active');
      registerForm.classList.remove('hidden');
      loginForm.classList.add('hidden');
    } else {
      loginTab.classList.add('auth-tab-active');
      registerTab.classList.remove('auth-tab-active');
      loginForm.classList.remove('hidden');
      registerForm.classList.add('hidden');
    }
  }

  function initLandingPage() {
    const loginForm = document.getElementById('login-form');
    const registerForm = document.getElementById('register-form');

    const params = new URLSearchParams(window.location.search);
    const wantAdminLogin = params.get('login') === 'admin';

    if (state.user) {
      if (wantAdminLogin && state.user.role === 'admin') {
        window.location.href = getAdminPageUrl('dashboard');
      } else {
        window.location.href = getPageUrl('dashboard');
      }
      return;
    }

    switchAuthTab('login');

    loginForm?.addEventListener('submit', async event => {
      event.preventDefault();
      const submitButton = loginForm.querySelector('button[type="submit"]');

      const username = loginForm.querySelector('#login-username')?.value.trim();
      const password = loginForm.querySelector('#login-password')?.value;

      if (!username || !password) {
        showToast('Lengkapi username dan password.', 'error');
        return;
      }

      setLoading(submitButton, true);
      try {
        const result = await API.login(username, password);
        state.user = result.user;
        updateUsernameDisplay();
        updateAdminAccess();
        const isAdmin = result.user.role === 'admin';
        const redirectUrl = isAdmin ? getAdminPageUrl('dashboard') : getPageUrl('dashboard');
        const welcomeMessage = isAdmin
          ? `Halo ${result.user.username}! Dashboard admin siap digunakan.`
          : `Selamat datang kembali, ${result.user.username}!`;
        queueToast(welcomeMessage, 'success');
        window.location.href = redirectUrl;
      } catch (error) {
        showToast(error.message, 'error');
      } finally {
        setLoading(submitButton, false);
      }
    });

    registerForm?.addEventListener('submit', async event => {
      event.preventDefault();
      const submitButton = registerForm.querySelector('button[type="submit"]');

      const username = registerForm.querySelector('#register-username')?.value.trim();
      const password = registerForm.querySelector('#register-password')?.value;
      const confirmPassword = registerForm.querySelector('#register-confirm')?.value;

      if (!username || !password || !confirmPassword) {
        showToast('Mohon lengkapi seluruh data.', 'error');
        return;
      }

      setLoading(submitButton, true);
      try {
        const result = await API.register(username, password, confirmPassword);
        state.user = result.user;
        updateUsernameDisplay();
        updateAdminAccess();
        queueToast(`Akun ${result.user.username} berhasil dibuat. Selamat belajar!`, 'success');
        window.location.href = getPageUrl('dashboard');
      } catch (error) {
        showToast(error.message, 'error');
      } finally {
        setLoading(submitButton, false);
      }
    });

    if (wantAdminLogin) {
      showLoginModal();
      showToast('Masuk sebagai admin menggunakan akun EDUTK Anda.', 'info');
      if (window.history.replaceState) {
        const url = new URL(window.location.href);
        url.searchParams.delete('login');
        window.history.replaceState({}, document.title, url.toString());
      }
    }
  }

  async function initMainPage() {
    try {
      await loadCategories();
      bindCategoryFilter();
      bindSearchInput();
      await loadVideos();
    } catch (error) {
      showToast(error.message, 'error');
    }
  }

  async function loadCategories() {
    const response = await API.categories();
    state.categories = response?.data || [];

    const select = document.getElementById('category-filter');
    if (select) {
      select.innerHTML =
        '<option value="">Semua Materi</option>' +
        state.categories.map(category => `<option value="${category.id}">${escapeHtml(category.name)}</option>`).join('');
      select.value = state.videoFilters.categoryId || '';
    }
  }

  function bindCategoryFilter() {
    const select = document.getElementById('category-filter');
    if (!select) return;

    select.addEventListener('change', async event => {
      const value = event.target.value;
      state.videoFilters.categoryId = value ? Number(value) : null;
      await loadVideos();
    });
  }

  function bindSearchInput() {
    const searchInput = document.getElementById('search-input');
    if (!searchInput) return;

    let debounceTimer = null;
    searchInput.addEventListener('input', event => {
      const { value } = event.target;
      clearTimeout(debounceTimer);
      debounceTimer = setTimeout(async () => {
        state.videoFilters.search = value.trim();
        await loadVideos();
      }, 350);
    });
  }

  async function loadVideos() {
    const grid = document.getElementById('video-grid');
    if (!grid) return;

    grid.innerHTML = loadingSkeletonCards(8);

    try {
      const params = {
        limit: 20,
      };

      if (state.videoFilters.search) {
        params.search = state.videoFilters.search;
      }

      if (state.videoFilters.categoryId) {
        params.categoryId = state.videoFilters.categoryId;
      }

      const response = await API.videos(params);
      state.videos = response?.data || [];

      if (!state.videos.length) {
        grid.innerHTML = emptyState('Belum ada materi yang cocok dengan pencarian.');
        return;
      }

      grid.innerHTML = state.videos.map(renderVideoCard).join('');

      grid.querySelectorAll('.video-card').forEach(card => {
        card.addEventListener('click', () => {
          openVideoDetail(card.getAttribute('data-video-id'));
        });
      });

      grid.querySelectorAll('[data-action="open-video"]').forEach(button => {
        button.addEventListener('click', event => {
          event.stopPropagation();
          openVideoDetail(button.getAttribute('data-video-id'));
        });
      });
    } catch (error) {
      grid.innerHTML = emptyState('Gagal memuat daftar materi.');
      showToast(error.message, 'error');
    }
  }

  function renderVideoCard(video) {
    const thumbnail = video.thumbnailUrl ? resolveAssetPath(video.thumbnailUrl) : DEFAULT_THUMBNAIL;
    const category = video.category?.name || 'Tanpa kategori';
    const questionCount = video.questionCount ?? 0;
    const duration = video.durationMinutes ? `${video.durationMinutes} menit` : 'Durasi fleksibel';

    return `
      <article
        class="video-card group relative flex h-full flex-col overflow-hidden rounded-xl border border-neon-green/50 bg-card-bg/95 backdrop-blur shadow-lg shadow-neon-green/15 transition hover:-translate-y-1 hover:border-neon-green/80 cursor-pointer"
        data-video-id="${video.id}"
        data-sound="click"
      >
        <div class="relative h-40 overflow-hidden">
          <img src="${thumbnail}" alt="${escapeHtml(video.title)}" class="w-full h-full object-cover transition duration-500 group-hover:scale-105" />
          <span class="absolute top-3 left-3 px-3 py-1 text-xs font-mono bg-black/70 rounded-full text-neon-green">${escapeHtml(category)}</span>
        </div>

        <div class="flex flex-col gap-3 p-5 flex-1">
          <h3 class="font-orbitron text-lg font-bold neon-text line-clamp-2 min-h-[3.5rem]">${escapeHtml(video.title)}</h3>
          <p class="text-sm text-gray-400 line-clamp-3">${escapeHtml(video.description || 'Materi interaktif untuk meningkatkan kompetensi kamu.')}</p>
          <div class="flex items-center justify-between text-xs font-mono text-gray-400">
            <span class="flex items-center gap-1">
              <span class="material-symbols-outlined text-sm" data-sound="select">quiz</span>
              <span>${questionCount} soal</span>
            </span>
            <span class="flex items-center gap-1">
              <span class="material-symbols-outlined text-sm" data-sound="select">schedule</span>
              <span>${duration}</span>
            </span>
          </div>
        </div>
        <div class="mt-auto px-5 pb-5">
          <button
            type="button"
            class="w-full flex items-center justify-center gap-2 rounded-lg border border-neon-green/90 bg-neon-green/10 text-neon-green font-orbitron text-sm font-semibold py-2 neon-btn"
            data-action="open-video"
            data-video-id="${video.id}"
            data-sound="start"
          >
            <span>Mulai Belajar</span>
            <span class="material-symbols-outlined text-base">play_arrow</span>
          </button>
        </div>
      </article>
    `;
  }
  async function initVideoPage() {
    const videoId = Number(getQueryParam('id'));

    if (!videoId) {
      showToast('Materi tidak ditemukan.', 'error');
      await goToPage('dashboard', {}, { replace: true });
      return;
    }

    resetQuizState();

    try {
      const response = await API.videoDetail({ id: videoId });
      state.currentVideo = response.data;
      state.quiz = response.data.quiz || [];

      renderVideoDetails(response.data);
      renderQuestion();
      loadRelatedVideos(response.data);
    } catch (error) {
      showToast(error.message, 'error');
      await goToPage('dashboard', {}, { replace: true });
    }
  }

  function renderVideoDetails(video) {
    const titleEl = document.getElementById('video-title');
    const player = document.getElementById('video-player');
    const categoryEl = document.getElementById('video-category');
    const durationEl = document.getElementById('video-duration');
    const descriptionEl = document.getElementById('video-description');
    const infoQuestions = document.getElementById('questions-completed');
    const headerTotalEl = document.getElementById('total-questions');

    titleEl && (titleEl.textContent = video.title);
    if (player) {
      player.src = video.embedUrl;
    }
    categoryEl && (categoryEl.textContent = video.category?.name || 'Kategori');
    durationEl && (durationEl.textContent = video.durationMinutes ? `Durasi: ${video.durationMinutes} menit` : 'Durasi: fleksibel');
    descriptionEl && (descriptionEl.textContent = video.description || 'Deskripsi materi belum tersedia.');
    const totalQuestions = state.quiz.length;
    const currentQuestionEl = document.getElementById('current-question');
    currentQuestionEl && (currentQuestionEl.textContent = totalQuestions > 0 ? '1' : '0');
    headerTotalEl && (headerTotalEl.textContent = String(totalQuestions));
    infoQuestions && (infoQuestions.textContent = `0/${totalQuestions}`);
    const progressEl = document.getElementById('quiz-progress');
    progressEl && (progressEl.style.width = '0%');

    state.quizStartTime = Date.now();
  }

  async function loadRelatedVideos(video) {
    const container = document.getElementById('related-videos');
    if (!container) return;

    try {
      const params = {
        categoryId: video.category?.id,
        limit: 4,
      };
      const response = await API.videos(params);

      const related = (response.data || []).filter(item => item.id !== video.id).slice(0, 3);

      if (!related.length) {
        container.innerHTML = emptyState('Belum ada materi terkait lainnya.');
        return;
      }

      container.innerHTML = related
        .map(
          item => `
            <article class="bg-card-bg/60 rounded-lg p-4 border border-border-color hover:border-neon-green/60 hover:-translate-y-1 transition cursor-pointer" data-related-id="${item.id}" data-sound="click">
              <h4 class="font-orbitron font-semibold text-neon-green mb-2 line-clamp-2">${escapeHtml(item.title)}</h4>
              <p class="text-xs text-gray-400 line-clamp-3 mb-3">${escapeHtml(item.description || '')}</p>
              <div class="flex items-center justify-between text-xs text-gray-500 font-mono">
                <span>${item.questionCount || 0} soal</span>
                <span>${item.durationMinutes ? `${item.durationMinutes} menit` : 'Fleksibel'}</span>
              </div>
            </article>
          `
        )
        .join('');

      container.querySelectorAll('[data-related-id]').forEach(card => {
        card.addEventListener('click', () => {
          openVideoDetail(card.getAttribute('data-related-id'));
        });
      });
    } catch (error) {
      container.innerHTML = emptyState('Gagal memuat materi terkait.');
    }
  }

  function resetQuizState() {
    state.quizIndex = 0;
    state.quizAnswers = new Map();
    state.quizStartTime = null;
  }

  function renderQuestion() {
    if (normalizePageName(state.page) !== 'video') return;

    const question = state.quiz[state.quizIndex];
    if (!question) {
      return;
    }

    const currentQuestionEl = document.getElementById('current-question');
    const questionTextEl = document.getElementById('question-text');
    const optionsContainer = document.getElementById('quiz-options');
    const progressBar = document.getElementById('quiz-progress');
    const questionsCompleted = document.getElementById('questions-completed');
    const headerTotalEl = document.getElementById('total-questions');

    const answeredCount = state.quizAnswers.size;
    const totalQuestions = state.quiz.length;

    currentQuestionEl && (currentQuestionEl.textContent = `${state.quizIndex + 1}`);
    headerTotalEl && (headerTotalEl.textContent = String(totalQuestions));
    questionTextEl && (questionTextEl.textContent = question.text);

    if (optionsContainer) {
      optionsContainer.innerHTML = '';
      const selectedOptionId = state.quizAnswers.get(question.id);

      question.options.forEach(option => {
        const button = document.createElement('button');
        button.type = 'button';
        button.textContent = option.text;
        button.className = [
          'w-full',
          'px-4',
          'py-3',
          'bg-card-bg',
          'border',
          'border-border-color',
          'rounded-lg',
          'font-mono',
          'text-left',
          'transition',
          'hover:border-neon-green',
          'hover:bg-neon-green/10',
        ].join(' ');

        if (selectedOptionId === option.id) {
          button.classList.add('border-neon-green', 'bg-neon-green/20', 'text-neon-green');
        }

        button.dataset.sound = 'select';
        button.addEventListener('click', () => {
          state.quizAnswers.set(question.id, option.id);
          renderQuestion();
        });

        optionsContainer.appendChild(button);
      });
    }

    if (progressBar) {
      const percent = totalQuestions ? Math.round((answeredCount / totalQuestions) * 100) : 0;
      progressBar.style.width = `${percent}%`;
    }

    if (questionsCompleted) {
      questionsCompleted.textContent = `${answeredCount}/${totalQuestions}`;
    }

    updateQuizControls();
  }

  function updateQuizControls() {
    const prevBtn = document.getElementById('prev-btn');
    const nextBtn = document.getElementById('next-btn');
    const submitBtn = document.getElementById('submit-quiz');

    if (!prevBtn || !nextBtn || !submitBtn) return;

    const atFirstQuestion = state.quizIndex === 0;
    const atLastQuestion = state.quiz.length === 0 || state.quizIndex >= state.quiz.length - 1;

    prevBtn.disabled = atFirstQuestion;

    if (atLastQuestion) {
      nextBtn.classList.add('pointer-events-none', 'opacity-0');
      nextBtn.setAttribute('tabindex', '-1');
      nextBtn.disabled = true;
      nextBtn.setAttribute('aria-hidden', 'true');
    } else {
      nextBtn.classList.remove('pointer-events-none', 'opacity-0');
      nextBtn.removeAttribute('tabindex');
      nextBtn.disabled = false;
      nextBtn.removeAttribute('aria-hidden');
    }

    if (state.quizAnswers.size === state.quiz.length) {
      submitBtn.classList.remove('hidden');
    } else {
      submitBtn.classList.add('hidden');
    }
  }

  function changeQuestion(delta) {
    if (normalizePageName(state.page) !== 'video') return;
    const nextIndex = state.quizIndex + delta;

    if (nextIndex < 0 || nextIndex >= state.quiz.length) {
      return;
    }

    state.quizIndex = nextIndex;
    renderQuestion();
  }

  async function submitQuizHandler() {
    if (normalizePageName(state.page) !== 'video') return;
    if (!state.quiz.length) return;

    if (state.quizAnswers.size < state.quiz.length) {
      showToast('Masih ada soal yang belum dijawab.', 'error');
      return;
    }

    const submitBtn = document.getElementById('submit-quiz');
    setLoading(submitBtn, true, 'Mengirim...');

    const answers = state.quiz.map(question => ({
      questionId: question.id,
      optionId: state.quizAnswers.get(question.id),
    }));

    const durationSeconds = state.quizStartTime ? Math.max(1, Math.round((Date.now() - state.quizStartTime) / 1000)) : null;

    try {
      playSound('submit');
      const response = await API.submitQuiz({
        videoId: state.currentVideo.id,
        answers,
        durationSeconds,
      });

      if (response?.result?.attemptId) {
        sessionStorage.setItem('lastAttemptId', String(response.result.attemptId));
      }

      await goToPage('result', { attempt: response.result.attemptId });
    } catch (error) {
      showToast(error.message, 'error');
    } finally {
      setLoading(submitBtn, false);
    }
  }

  async function initLeaderboardPage() {
    try {
      setLeaderboardLoading(true);
      setUserStatsLoading(true);
      await loadCategories();
      renderCategoryFilters();
      await loadLeaderboard();
      await loadUserStats();
    } catch (error) {
      showToast(error.message, 'error');
    } finally {
      setLeaderboardLoading(false);
      setUserStatsLoading(false);
    }
  }

  function setLeaderboardLoading(isLoading) {
    const loadingEl = document.getElementById('leaderboard-loading');
    const contentEl = document.getElementById('leaderboard-content');
    if (!loadingEl || !contentEl) return;
    loadingEl.classList.toggle('hidden', !isLoading);
    contentEl.classList.toggle('opacity-0', isLoading);
    contentEl.classList.toggle('pointer-events-none', isLoading);
    contentEl.setAttribute('aria-hidden', String(isLoading));
  }

  function setUserStatsLoading(isLoading) {
    const loadingEl = document.getElementById('user-stats-loading');
    const contentEl = document.getElementById('user-stats-content');
    if (!loadingEl || !contentEl) return;
    loadingEl.classList.toggle('hidden', !isLoading);
    contentEl.classList.toggle('opacity-0', isLoading);
    contentEl.classList.toggle('pointer-events-none', isLoading);
    contentEl.setAttribute('aria-hidden', String(isLoading));
  }

  function renderCategoryFilters() {
    const container = document.getElementById('category-filters');
    if (!container) return;

    const buttons = [
      `<button data-category="" data-sound="select" class="filter-btn px-4 py-2 rounded-md font-mono text-sm ${
        state.leaderboardCategory ? 'hover:bg-gray-600' : 'bg-neon-green text-cyber-bg'
      }">Semua</button>`,
      ...state.categories.map(category => {
        const isActive = Number(state.leaderboardCategory) === category.id;
        return `<button data-category="${category.id}" data-sound="select" class="filter-btn px-4 py-2 rounded-md font-mono text-sm ${
          isActive ? 'bg-neon-green text-cyber-bg' : 'hover:bg-gray-600'
        }">${escapeHtml(category.name)}</button>`;
      }),
    ];

    container.innerHTML = buttons.join('');

    container.querySelectorAll('button[data-category]').forEach(button => {
      button.addEventListener('click', async event => {
        const value = event.currentTarget.getAttribute('data-category');
        state.leaderboardCategory = value ? Number(value) : null;
        renderCategoryFilters();
        await loadLeaderboard();
        await loadUserStats();
      });
    });
  }

  async function loadLeaderboard() {
    const tbody = document.getElementById('leaderboard-tbody');
    if (!tbody) return;

    setLeaderboardLoading(true);
    tbody.innerHTML = '';

    try {
      const params = {};
      if (state.leaderboardCategory) {
        params.categoryId = state.leaderboardCategory;
      }
      const response = await API.leaderboard(params);
      state.leaderboardData = response?.data || [];

      if (!state.leaderboardData.length) {
        tbody.innerHTML = `<tr><td colspan="4" class="px-6 py-8 text-center text-gray-400 font-mono">Belum ada data hasil kuis.</td></tr>`;
        return;
      }

      tbody.innerHTML = state.leaderboardData
        .map(entry => {
          const isCurrentUser = state.user && entry.userId === state.user.id;
          const rank = entry.rank;
          const trophyMap = {
            1: { icon: 'emoji_events', classes: 'text-yellow-300' },
            2: { icon: 'emoji_events', classes: 'text-slate-200' },
            3: { icon: 'emoji_events', classes: 'text-orange-400' },
          };
          const rowHighlightMap = {
            1: 'bg-yellow-500/10 border-l-4 border-yellow-300/60',
            2: 'bg-slate-500/10 border-l-4 border-slate-300/50',
            3: 'bg-orange-500/10 border-l-4 border-orange-300/60',
          };
          const trophyConfig = trophyMap[rank] ?? null;
          const rowHighlight = rowHighlightMap[rank] ?? '';
          const trophyIcon = trophyConfig
            ? `<span class="material-symbols-outlined text-xl ${trophyConfig.classes}">emoji_events</span>`
            : `<span class="material-symbols-outlined text-xl opacity-0">emoji_events</span>`;

          const rawUsername = (entry.username || '').trim();
          let abbreviaton = 'ED';
          if (rawUsername) {
            const parts = rawUsername.split(/\s+/).filter(Boolean);
            if (parts.length >= 2) {
              abbreviaton = (parts[0][0] || '') + (parts[1][0] || '');
            } else if (parts.length === 1) {
              const word = parts[0];
              const first = word[0] || '';
              const second = word[1] || first || '';
              abbreviaton = (first + second).slice(0, 2);
            }
            abbreviaton = abbreviaton.toUpperCase();
            if (abbreviaton.length === 1) {
              abbreviaton = abbreviaton + abbreviaton;
            }
          }

          const avatarClasses = isCurrentUser
            ? 'w-9 h-9 rounded-full border border-neon-green/70 bg-neon-green/20 text-neon-green font-semibold flex items-center justify-center shadow-[0_0_12px_rgba(34,197,94,0.35)]'
            : 'w-8 h-8 rounded-full border border-neon-green/30 bg-neon-green/10 text-neon-green font-semibold flex items-center justify-center';

          return `
            <tr class="hover:bg-gray-600/20 transition ${rowHighlight} ${isCurrentUser ? 'bg-neon-green/10' : ''}">
              <td class="px-6 py-4 font-orbitron font-bold">
                <div class="flex items-center gap-2">
                  ${trophyIcon}
                  <span>${rank}</span>
                </div>
              </td>
              <td class="px-6 py-4">
                <div class="flex items-center gap-3">
                  <span class="${avatarClasses}">${abbreviaton}</span>
                  <span class="font-mono ${isCurrentUser ? 'text-neon-green' : ''}">${escapeHtml(entry.username)}</span>
                </div>
              </td>
              <td class="px-6 py-4 font-orbitron whitespace-nowrap">${Math.round(entry.score)}%</td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="inline-flex items-center px-3 py-1 bg-neon-green/20 text-neon-green text-xs font-mono rounded-full whitespace-nowrap">${escapeHtml(entry.category?.name || '-')}</span>
              </td>
            </tr>
          `;
        })
        .join('');
    } catch (error) {
      tbody.innerHTML = `<tr><td colspan="4" class="px-6 py-8 text-center text-red-400 font-mono">Gagal memuat papan peringkat.</td></tr>`;
      showToast(error.message, 'error');
    } finally {
      setLeaderboardLoading(false);
    }
  }
  async function loadUserStats() {
    const placeholders = {
      rank: document.getElementById('user-rank'),
      bestScore: document.getElementById('user-best-score'),
      quizzes: document.getElementById('user-quizzes-completed'),
      studyTime: document.getElementById('user-study-time'),
    };

    if (!placeholders.rank && !placeholders.bestScore) {
      return;
    }

    setUserStatsLoading(true);
    try {
      const stats = await API.userStats();
      const summary = stats.summary;

      const rankEntry = state.leaderboardData.find(entry => entry.userId === state.user?.id);

      placeholders.rank && (placeholders.rank.textContent = rankEntry ? String(rankEntry.rank) : '--');
      placeholders.bestScore && (placeholders.bestScore.textContent = `${Math.round(summary.bestScore)}%`);
      placeholders.quizzes && (placeholders.quizzes.textContent = String(summary.totalAttempts));
      placeholders.studyTime && (placeholders.studyTime.textContent = `${summary.totalStudyMinutes}m`);
    } catch (error) {
      showToast(error.message, 'error');
    } finally {
      setUserStatsLoading(false);
    }
  }

  async function initResultPage() {
    const queryAttempt = Number(getQueryParam('attempt'));
    const storedAttempt = Number(sessionStorage.getItem('lastAttemptId'));
    const attemptId = Number.isFinite(queryAttempt) && queryAttempt > 0 ? queryAttempt : storedAttempt;

    const params = attemptId ? { attemptId } : {};

    try {
      const response = await API.latestAttempt(params);
      renderResult(response);
    } catch (error) {
      renderResultError(error.message);
    }
  }

  function renderResult({ attempt, video }) {
    const quizTitle = document.getElementById('quiz-title');
    const scoreDisplay = document.getElementById('score-display');
    const percentageDisplay = document.getElementById('percentage-display');
    const progressBar = document.getElementById('progress-bar');
    const correctCount = document.getElementById('correct-count');
    const incorrectCount = document.getElementById('incorrect-count');
    const timeTaken = document.getElementById('time-taken');
    const feedbackMessage = document.getElementById('feedback-message');
    const performanceTips = document.getElementById('performance-tips');

    const percent = Math.round(attempt.score);
    const incorrect = attempt.totalQuestions - attempt.correctAnswers;

    quizTitle && (quizTitle.textContent = `Kuis: ${video.title}`);
    scoreDisplay && (scoreDisplay.textContent = `${attempt.correctAnswers}/${attempt.totalQuestions}`);
    percentageDisplay && (percentageDisplay.textContent = `${percent}% AKURASI`);
    progressBar && (progressBar.style.width = `${percent}%`);
    correctCount && (correctCount.textContent = attempt.correctAnswers);
    incorrectCount && (incorrectCount.textContent = incorrect);
    timeTaken && (timeTaken.textContent = formatDuration(attempt.durationSeconds));

    let feedbackSound = null;
    if (feedbackMessage) {
      if (percent >= 90) {
        feedbackMessage.textContent = 'Luar biasa! Kamu menguasai materi ini.';
        feedbackSound = 'success';
      } else if (percent >= 60) {
        feedbackMessage.textContent = 'Kerja bagus! Tinggal selangkah lagi menuju sempurna.';
        feedbackSound = 'neutral';
      } else {
        feedbackMessage.textContent = 'Semangat! Mulai dari konsep dasar dan coba lagi.';
        feedbackSound = 'error';
      }
    }

    if (performanceTips) {
      const tips = [];
      if (percent < 100) {
        tips.push('Catat soal yang belum benar dan tandai konsep yang perlu direview.');
      }
      tips.push('Manfaatkan fitur pause untuk memahami contoh pada video.');
      if (percent < 60) {
        tips.push('Kerjakan ulang kuis setelah menonton kembali materi agar pemahaman semakin kuat.');
      } else {
        tips.push('Coba tantang diri dengan materi di kategori lain untuk memperluas wawasan.');
      }

      performanceTips.innerHTML = tips
        .map(tip => `<div class="bg-card-bg/60 border border-border-color rounded-lg px-4 py-3 text-left">${escapeHtml(tip)}</div>`)
        .join('');
    }

    if (feedbackSound) {
      playSound(feedbackSound);
    }
  }

  function renderResultError(message) {
    const container = document.querySelector('.min-h-screen.pt-20');
    if (!container) return;
    container.innerHTML = `
      <div class="max-w-xl mx-auto mt-24 text-center bg-card-bg/60 border border-border-color rounded-xl p-8">
        <h2 class="font-orbitron text-2xl text-red-400 mb-4">Hasil kuis tidak ditemukan</h2>
        <p class="text-gray-400 font-mono mb-6">${escapeHtml(message)}</p>
        <a href="${getPageUrl('dashboard')}" data-spa-link="true" class="inline-flex items-center space-x-2 px-4 py-2 bg-neon-green/80 text-black font-semibold rounded-lg hover:bg-neon-green transition">
          <span class="material-symbols-outlined text-sm">arrow_back</span>
          <span>Kembali ke materi</span>
        </a>
      </div>
    `;
  }

  function getQueryParam(key) {
    const params = new URLSearchParams(window.location.search);
    return params.get(key);
  }

  function setLoading(button, isLoading, loadingText = 'Memproses...') {
    if (!button) return;
    if (isLoading) {
      button.dataset.originalText = button.textContent;
      button.textContent = loadingText;
      button.disabled = true;
      button.classList.add('opacity-70');
    } else {
      if (button.dataset.originalText) {
        button.textContent = button.dataset.originalText;
      }
      button.disabled = false;
      button.classList.remove('opacity-70');
    }
  }

  function loadingSkeletonCards(amount) {
    return Array.from({ length: amount })
      .map(
        () => `
        <div class="animate-pulse bg-card-bg/40 border border-border-color rounded-xl p-4 space-y-4">
          <div class="h-24 bg-gray-700/40 rounded"></div>
          <div class="h-4 bg-gray-700/40 rounded w-3/4"></div>
          <div class="h-3 bg-gray-700/40 rounded w-1/2"></div>
          <div class="h-3 bg-gray-700/40 rounded w-2/3"></div>
        </div>
      `
      )
      .join('');
  }

  function loadingRows(amount) {
    return Array.from({ length: amount })
      .map(() => `<tr class="animate-pulse"><td colspan="4" class="px-6 py-4 bg-card-bg/40"></td></tr>`)
      .join('');
  }

  function emptyState(message) {
    return `
      <div class="col-span-full text-center text-gray-400 font-mono py-8">
        ${escapeHtml(message)}
      </div>
    `;
  }

  function formatDuration(seconds) {
    if (!seconds || Number.isNaN(seconds)) return '0:00';
    const mins = Math.floor(seconds / 60);
    const secs = seconds % 60;
    return `${mins}:${secs.toString().padStart(2, '0')}`;
  }

  function escapeHtml(value) {
    if (typeof value !== 'string') {
      return value;
    }
    return value.replace(/[&<>"']/g, char => {
      const entities = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;',
      };
      return entities[char] || char;
    });
  }

  function showToast(message, type = 'info') {
    let container = document.getElementById('toast-container');
    if (!container) {
      container = document.createElement('div');
      container.id = 'toast-container';
      container.style.position = 'fixed';
      container.style.top = '';
      container.style.right = '1.5rem';
      container.style.bottom = '1.5rem';
      container.style.zIndex = '9999';
      container.style.display = 'flex';
      container.style.flexDirection = 'column';
      container.style.gap = '0.5rem';
      document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    toast.textContent = message;
    toast.className = `px-4 py-2 rounded-lg shadow-lg font-mono text-sm ${
      type === 'error' ? 'bg-red-600 text-white' : 'bg-gray-800 text-white'
    }`;

    container.appendChild(toast);

    setTimeout(() => {
      toast.classList.add('opacity-0', 'transition');
      setTimeout(() => toast.remove(), 300);
    }, 3500);
  }

  function queueToast(message, type = 'info') {
    if (!message) {
      return;
    }
    try {
      sessionStorage.setItem('edutk_toast', JSON.stringify({ message, type }));
    } catch (error) {
      console.warn('Gagal menyimpan toast sementara', error);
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
      console.warn('Gagal menampilkan toast yang tersimpan', error);
    }
  }

  window.queueToast = queueToast;
})();

