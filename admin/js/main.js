function populateAdminProfile(user) {
  if (!user) {
    return;
  }

  const name = user.username || 'Admin';
  const roleText = user.role === 'admin' ? 'Administrator' : 'Pengelola';

  const sidebarName = document.getElementById('adminSidebarName');
  const sidebarRole = document.getElementById('adminSidebarRole');
  const welcome = document.getElementById('adminWelcome');

  if (sidebarName) {
    sidebarName.textContent = name;
  }
  if (sidebarRole) {
    sidebarRole.textContent = roleText;
  }
  if (welcome) {
    const label = welcome.querySelector('span:last-child');
    if (label) {
      label.textContent = `Halo, ${name}`;
    }
  }
}

function updateWelcomeVisibility() {
  const welcome = document.getElementById('adminWelcome');
  if (!welcome) return;
  if (window.matchMedia('(min-width: 1280px)').matches) {
    welcome.classList.remove('hidden');
  } else {
    welcome.classList.add('hidden');
  }
}

function highlightActiveMenu(pageKey) {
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

document.addEventListener('DOMContentLoaded', () => {
  if (typeof EduTKAdmin === 'undefined') {
    console.error('EduTKAdmin core is not loaded.');
    return;
  }

  EduTKAdmin.populateProfile = populateAdminProfile;
  EduTKAdmin.setActivePage = highlightActiveMenu;

  const pageContainer = document.getElementById('admin-app-view');
  const initialPage = pageContainer?.dataset.page || 'dashboard';
  highlightActiveMenu(initialPage);

  EduTKAdmin.init(user => {
    populateAdminProfile(user);
    updateWelcomeVisibility();
    window.addEventListener('resize', updateWelcomeVisibility);

    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.getElementById('toggleSidebar');
    const overlay = document.getElementById('overlay');
    const menuLinks = document.querySelectorAll('.menu-link');

    if (toggleBtn && sidebar && overlay) {
      toggleBtn.addEventListener('click', () => {
        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
      });

      overlay.addEventListener('click', () => {
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('hidden');
      });

      menuLinks.forEach(link => {
        link.addEventListener('click', () => {
          if (window.innerWidth < 1024) {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
          }
        });
      });
    }

    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', event => {
        event.preventDefault();
        const target = document.querySelector(anchor.getAttribute('href'));
        if (target) {
          target.scrollIntoView({ behavior: 'smooth' });
        }
      });
    });

    const cards = document.querySelectorAll('.neon-card');
    cards.forEach(card => {
      card.addEventListener('mouseenter', () => {
        card.style.boxShadow = '0 0 20px rgba(0, 255, 127, 0.5)';
      });
      card.addEventListener('mouseleave', () => {
        card.style.boxShadow = '';
      });
    });

    const logoutModal = document.getElementById('logoutModal');
    const logoutBtn = document.getElementById('logoutBtn');
    const logoutBtnSidebar = document.getElementById('logoutBtnSidebar');
    const closeLogoutModal = document.getElementById('closeLogoutModal');
    const cancelLogout = document.getElementById('cancelLogout');
    const confirmLogout = document.getElementById('confirmLogout');

    const bindLogoutButton = button => {
      if (!button) return;
      const showModal = () => logoutModal.classList.remove('hidden');
      const hideModal = () => logoutModal.classList.add('hidden');

      button.addEventListener('click', showModal);
      closeLogoutModal?.addEventListener('click', hideModal);
      cancelLogout?.addEventListener('click', hideModal);
      confirmLogout?.addEventListener('click', async () => {
        confirmLogout.disabled = true;
        try {
          await EduTKAdmin.api.logout();
          EduTKAdmin.queueToast('Berhasil logout dari EDUTK.', 'success');
        } catch (error) {
          console.error(error);
          EduTKAdmin.queueToast(error.message || 'Logout gagal.', 'error');
        } finally {
          confirmLogout.disabled = false;
          hideModal();
          window.location.href = '../index.php?login=admin';
        }
      });
    };

    if (logoutModal) {
      bindLogoutButton(logoutBtn);
      bindLogoutButton(logoutBtnSidebar);
    }
  });
});
