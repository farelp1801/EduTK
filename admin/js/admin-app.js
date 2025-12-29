(() => {
  const container = document.getElementById('admin-app-view');

  const loadedScripts = new Map();
  const pageRegistry = new Map();
  const state = {
    currentPage: container?.dataset.page || 'dashboard',
    isNavigating: false,
  };

  function absoluteSrc(src) {
    try {
      return new URL(src, window.location.href).href;
    } catch (error) {
      return src;
    }
  }

  function parseJsonAttribute(value) {
    if (!value) return [];
    try {
      return JSON.parse(value);
    } catch (error) {
      console.warn('Gagal parsing metadata SPA admin', error);
      return [];
    }
  }

  function preloadExistingScripts() {
    document.querySelectorAll('script[src]').forEach(script => {
      const src = script.getAttribute('src');
      if (!src) return;
      const absolute = absoluteSrc(src);
      if (!loadedScripts.has(absolute)) {
        loadedScripts.set(absolute, Promise.resolve());
      }
    });
  }

  function setLoading(active) {
    if (!container) {
      return;
    }
    if (active) {
      container.classList.add('admin-view-hidden');
    } else {
      requestAnimationFrame(() => container.classList.remove('admin-view-hidden'));
    }
  }

  async function ensureScripts(descriptors) {
    if (!descriptors?.length) {
      return;
    }

    const promises = descriptors.map(descriptor => {
      if (!descriptor?.src) {
        return Promise.resolve();
      }

      const absolute = absoluteSrc(descriptor.src);
      if (loadedScripts.has(absolute)) {
        return loadedScripts.get(absolute);
      }

      if (document.querySelector(`script[src="${descriptor.src}"]`)) {
        const cached = Promise.resolve();
        loadedScripts.set(absolute, cached);
        return cached;
      }

      const promise = new Promise((resolve, reject) => {
        const script = document.createElement('script');
        script.src = descriptor.src;
        script.async = false;
        if (descriptor.attrs && typeof descriptor.attrs === 'object') {
          Object.entries(descriptor.attrs).forEach(([key, value]) => {
            if (value !== undefined && value !== null) {
              script.setAttribute(key, value);
            }
          });
        }
        script.onload = () => resolve();
        script.onerror = () => reject(new Error(`Gagal memuat script ${descriptor.src}`));
        document.head.appendChild(script);
      });

      loadedScripts.set(absolute, promise);
      return promise;
    });

    await Promise.all(promises.filter(Boolean));
  }

  function updateActiveMenu(pageKey) {
    if (window.EduTKAdmin && typeof window.EduTKAdmin.setActivePage === 'function') {
      window.EduTKAdmin.setActivePage(pageKey);
      return;
    }

    document.querySelectorAll('.menu-link[data-admin-link]').forEach(link => {
      if (link.getAttribute('data-admin-link') === pageKey) {
        link.classList.add('neon-text', 'bg-card-bg/40', 'ring-1', 'ring-neon-green/40');
        link.classList.remove('text-gray-400');
      } else {
        link.classList.remove('neon-text', 'bg-card-bg/40', 'ring-1', 'ring-neon-green/40');
        link.classList.add('text-gray-400');
      }
    });
  }

  function markAdminDataPending() {
    if (window.EduTKAdmin && typeof window.EduTKAdmin.markDataPending === 'function') {
      window.EduTKAdmin.markDataPending();
    }
  }

  function registerPage(pageKey, initializer) {
    if (!pageKey || typeof initializer !== 'function') {
      return;
    }
    pageRegistry.set(pageKey, initializer);
  }

  async function runPage(pageKey) {
    const initializer = pageRegistry.get(pageKey);
    if (typeof initializer !== 'function') {
      console.warn(`Tidak ada inisialisasi untuk halaman admin "${pageKey}".`);
      return;
    }
    try {
      await initializer({
        page: pageKey,
        root: container,
      });
    } catch (error) {
      console.error(error);
      if (typeof window.showToast === 'function') {
        window.showToast(error.message || 'Terjadi kesalahan saat memuat halaman.', 'error');
      }
    }
  }

  function buildPageUrl(pageKey) {
    const url = new URL(window.location.href);
    url.searchParams.set('page', pageKey);
    url.searchParams.delete('fragment');
    return url.toString();
  }

  function parseFragmentPayload(html) {
    const template = document.createElement('template');
    template.innerHTML = html.trim();
    const wrapper = template.content.firstElementChild;
    if (!wrapper || wrapper.dataset.adminFragment !== '1') {
      return null;
    }
    return {
      html: wrapper.innerHTML,
      meta: {
        page: wrapper.dataset.page || 'dashboard',
        scripts: parseJsonAttribute(wrapper.dataset.scripts),
        vendors: parseJsonAttribute(wrapper.dataset.vendors),
      },
    };
  }

  async function navigateTo(pageKey, targetHref, options = {}) {
    if (!container || state.isNavigating) {
      return;
    }

    if (!pageKey) {
      pageKey = state.currentPage;
    }

    const destinationHref = targetHref || buildPageUrl(pageKey);

    if (pageKey === state.currentPage && !options.force) {
      if (!options.skipHistory) {
        history.pushState({ page: state.currentPage }, '', destinationHref);
      }
      return;
    }

    state.isNavigating = true;
    markAdminDataPending();
    setLoading(true);

    try {
      const fragmentUrl = new URL(destinationHref, window.location.href);
      fragmentUrl.searchParams.set('fragment', '1');
      fragmentUrl.searchParams.set('_', Date.now().toString());

      const response = await fetch(fragmentUrl.toString(), {
        credentials: 'same-origin',
        cache: 'no-store',
        headers: {
          'X-Requested-With': 'fetch',
          'Cache-Control': 'no-store',
        },
      });

      if (!response.ok) {
        throw new Error(`Gagal memuat halaman ${pageKey}.`);
      }

      const html = await response.text();
      const fragment = parseFragmentPayload(html);

      if (!fragment) {
        throw new Error('Fragmen halaman tidak valid.');
      }

      container.innerHTML = fragment.html;
      container.dataset.page = fragment.meta.page;
      container.dataset.scripts = JSON.stringify(fragment.meta.scripts ?? []);
      container.dataset.vendors = JSON.stringify(fragment.meta.vendors ?? []);
      window.__EDUTK_ADMIN_PAGE = fragment.meta.page;

      if (!options.skipHistory) {
        const historyState = { page: fragment.meta.page };
        if (options.replace) {
          history.replaceState(historyState, '', destinationHref);
        } else {
          history.pushState(historyState, '', destinationHref);
        }
      }

      state.currentPage = fragment.meta.page;

      await ensureScripts([...(fragment.meta.vendors ?? []), ...(fragment.meta.scripts ?? [])]);
      updateActiveMenu(state.currentPage);
      await runPage(state.currentPage);
    } catch (error) {
      console.error(error);
      const message = error instanceof Error ? error.message : 'Gagal memuat halaman admin.';
      if (typeof window.showToast === 'function') {
        window.showToast(message, 'error');
      } else {
        alert(message);
      }
    } finally {
      state.isNavigating = false;
      setLoading(false);
    }
  }

  function handleLinkClick(event) {
    if (event.defaultPrevented || event.button !== 0) {
      return;
    }
    if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
      return;
    }
    const anchor = event.target instanceof Element ? event.target.closest('a[data-admin-link]') : null;
    if (!anchor) {
      return;
    }
    const pageKey = anchor.getAttribute('data-admin-link');
    const href = anchor.getAttribute('href');
    if (!pageKey || !href) {
      return;
    }
    event.preventDefault();
    navigateTo(pageKey, href);
  }

  function hydrateHistory() {
    const initialUrl = buildPageUrl(state.currentPage);
    history.replaceState({ page: state.currentPage }, '', initialUrl);
  }

  function initRouter() {
    if (!container) {
      return;
    }

    preloadExistingScripts();
    hydrateHistory();
    updateActiveMenu(state.currentPage);

    const initialScripts = [
      ...parseJsonAttribute(container.dataset.vendors),
      ...parseJsonAttribute(container.dataset.scripts),
    ];

    ensureScripts(initialScripts)
      .then(() => runPage(state.currentPage))
      .catch(error => console.error(error));

    document.addEventListener('click', handleLinkClick);

    window.addEventListener('popstate', event => {
      const page = event.state?.page;
      if (!page || page === state.currentPage) {
        return;
      }
      const currentHref = window.location.href;
      navigateTo(page, currentHref, { replace: true, skipHistory: true }).catch(() => {});
    });
  }

  if (container) {
    window.EduTKAdminPages = {
      register(pageKey, initializer) {
        registerPage(pageKey, initializer);
      },
    };
    initRouter();
  }
})();
