(() => {
  const formatter = new Intl.NumberFormat('id-ID');

  function mountLaporanPage() {
    if (!window.EduTKAdmin) {
      console.error('EduTKAdmin core not available.');
      return;
    }

    EduTKAdmin.init(async user => {
      if (user && typeof EduTKAdmin.populateProfile === 'function') {
        EduTKAdmin.populateProfile(user);
      }
      await loadReport();
    });
  }

  if (window.EduTKAdminPages && typeof window.EduTKAdminPages.register === 'function') {
    window.EduTKAdminPages.register('laporan', mountLaporanPage);
  } else {
    document.addEventListener('DOMContentLoaded', mountLaporanPage);
  }

  async function loadReport() {
    try {
      const response = await EduTKAdmin.api.overview();
      const data = response.data || {};

      if (response.admin && typeof EduTKAdmin.populateProfile === 'function') {
        EduTKAdmin.populateProfile(response.admin);
      }

      setStat('report-total-participants', data.totalQuizParticipants ?? data.totalLearners ?? 0);
      setStat('report-total-quiz', data.totalAttempts ?? 0);
      setStat('report-total-categories', data.totalCategories ?? 0);

      if (data.charts && window.EduTKAdminCharts && typeof window.EduTKAdminCharts.render === 'function') {
        window.EduTKAdminCharts.render(data.charts);
      }
    } catch (error) {
      console.error(error);
      showErrorState();
      if (typeof EduTKAdmin.showToast === 'function') {
        EduTKAdmin.showToast(error.message || 'Gagal memuat data laporan.', 'error');
      }
    } finally {
      if (typeof EduTKAdmin.markDataReady === 'function') {
        EduTKAdmin.markDataReady();
      }
    }
  }

  function setStat(elementId, value) {
    const el = document.getElementById(elementId);
    if (!el) {
      return;
    }
    const numericValue = Number(value) || 0;
    el.textContent = formatter.format(numericValue);
  }

  function showErrorState() {
    ['report-total-participants', 'report-total-quiz', 'report-total-categories'].forEach(id => {
      const el = document.getElementById(id);
      if (el) {
        el.textContent = '—';
      }
    });
  }
})();
