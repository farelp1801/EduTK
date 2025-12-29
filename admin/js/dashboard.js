(() => {
  const numberFormatter = new Intl.NumberFormat('id-ID');

  function initDashboardPage() {
    if (!window.EduTKAdmin) {
      console.error('EduTKAdmin core not available');
      return;
    }

    EduTKAdmin.ensureAdminSession().then(user => {
      if (!user) return;
      if (typeof EduTKAdmin.populateProfile === 'function') {
        EduTKAdmin.populateProfile(user);
      }
      loadOverview();
    });
  }

  if (window.EduTKAdminPages && typeof window.EduTKAdminPages.register === 'function') {
    window.EduTKAdminPages.register('dashboard', initDashboardPage);
  } else {
    document.addEventListener('DOMContentLoaded', initDashboardPage);
  }

async function loadOverview() {
  try {
    const response = await EduTKAdmin.api.overview();
    const data = response.data || {};

    if (response.admin && typeof EduTKAdmin.populateProfile === 'function') {
      EduTKAdmin.populateProfile(response.admin);
    }

    setText('stat-total-users', numberFormatter.format(data.totalUsers ?? 0));
    setText(
      'stat-role-breakdown',
      `Admin: ${numberFormatter.format(data.totalAdmins ?? 0)} \u00B7 Pelajar: ${numberFormatter.format(data.totalLearners ?? 0)}`
    );
    setText('stat-total-admins-label', `${numberFormatter.format(data.totalAdmins ?? 0)} Admin Aktif`);
    setText('stat-total-videos', numberFormatter.format(data.totalVideos ?? 0));
    setText('stat-total-categories', `Kategori: ${numberFormatter.format(data.totalCategories ?? 0)}`);
    setText('stat-total-questions', numberFormatter.format(data.totalQuestions ?? 0));
    setText('stat-total-attempts', numberFormatter.format(data.totalAttempts ?? 0));
    setText('stat-average-score', `Rata-rata skor: ${Math.round(data.averageScore ?? 0)}%`);

    renderRecentActivities(data.recentAttempts || []);

    updateSummaryInsights(data);
    if (typeof EduTKAdmin.markDataReady === 'function') {
      EduTKAdmin.markDataReady();
    }
  } catch (error) {
    console.error(error);
    setText('stat-total-users', '\u2014');
    const container = document.getElementById('recent-activities');
    if (container) {
      container.innerHTML = `<p class="text-sm text-red-400">Gagal memuat data dashboard.</p>`;
    }
    if (typeof EduTKAdmin.markDataReady === 'function') {
      EduTKAdmin.markDataReady();
    }
  }
}

function renderRecentActivities(attempts) {
  const container = document.getElementById('recent-activities');
  if (!container) return;

  if (!attempts.length) {
    container.innerHTML = `<p class="text-sm text-gray-400">Belum ada aktivitas terbaru.</p>`;
    return;
  }

  const formatter = new Intl.DateTimeFormat('id-ID', {
    dateStyle: 'medium',
    timeStyle: 'short',
  });

  container.innerHTML = attempts
    .map(attempt => {
      const score = Math.round(attempt.score);
      return `
        <div class="flex items-start gap-3 pb-3 border-b border-border-color last:border-none">
          <div class="w-2 h-2 rounded-full bg-neon-green mt-2"></div>
          <div class="flex-1">
            <p class="text-sm">
              <span class="text-neon-green font-semibold">${escapeHtml(attempt.username)}</span>
              menyelesaikan kuis
              <span class="text-neon-yellow">${escapeHtml(attempt.videoTitle)}</span>
              dengan skor ${score}% (${attempt.correctAnswers}/${attempt.totalQuestions})
            </p>
            <p class="text-xs text-gray-400 mt-1">${formatter.format(new Date(attempt.createdAt))}</p>
          </div>
        </div>
      `;
    })
    .join('');
}

function updateSummaryInsights(data) {
  const monthGrowth = Array.isArray(data.charts?.userGrowth?.values)
    ? data.charts.userGrowth.values.at(-1)
    : null;
  const weeklyQuizzes = Array.isArray(data.charts?.quizCompletion?.values)
    ? data.charts.quizCompletion.values.at(-1)
    : null;
  const topCategoryName =
    Array.isArray(data.charts?.categoryDistribution?.labels) && Array.isArray(data.charts?.categoryDistribution?.values)
      ? findTopCategory(data.charts.categoryDistribution.labels, data.charts.categoryDistribution.values)
      : null;

  const userGrowthValue = monthGrowth ?? 0;
  const weeklyQuizzesValue = weeklyQuizzes ?? 0;

  setText('stat-user-growth', numberFormatter.format(userGrowthValue));
  setText('stat-weekly-quizzes', numberFormatter.format(weeklyQuizzesValue));
  setText('stat-top-category', topCategoryName ?? 'Belum ada data');
}

function findTopCategory(labels, values) {
  if (!Array.isArray(labels) || !Array.isArray(values) || !labels.length) {
    return null;
  }
  let index = 0;
  let max = values[0] ?? 0;
  for (let i = 1; i < values.length; i += 1) {
    if ((values[i] ?? 0) > max) {
      max = values[i];
      index = i;
    }
  }
  return labels[index] ?? null;
}

function setText(id, value) {
  const el = document.getElementById(id);
  if (el === null || el === undefined) {
    return;
  }
  el.textContent = value;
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
