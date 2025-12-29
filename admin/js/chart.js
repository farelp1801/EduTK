(() => {
  const chartState = {
    userGrowth: null,
    quizCompletion: null,
    categoryDistribution: null,
  };

  function render(charts) {
    if (!charts || typeof Chart === 'undefined') {
      return;
    }

    if (charts.userGrowth) {
      chartState.userGrowth = upsertChart({
        instance: chartState.userGrowth,
        type: 'line',
        canvasId: 'userGrowthChart',
        data: {
          labels: charts.userGrowth.labels || [],
          datasets: [
            {
              label: 'Pengguna Baru',
              data: charts.userGrowth.values || [],
              borderColor: '#00ff7f',
              backgroundColor: 'rgba(0, 255, 127, 0.12)',
              borderWidth: 2,
              fill: true,
              tension: 0.35,
            },
          ],
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              labels: {
                color: '#cbd5f5',
                font: { family: 'JetBrains Mono', size: 11 },
              },
            },
          },
          scales: {
            x: {
              ticks: { color: '#94a3b8', font: { family: 'JetBrains Mono' } },
              grid: { color: 'rgba(148, 163, 184, 0.15)' },
            },
            y: {
              ticks: { color: '#94a3b8', font: { family: 'JetBrains Mono' } },
              grid: { color: 'rgba(148, 163, 184, 0.1)' },
              beginAtZero: true,
              suggestedMax: Math.max(...(charts.userGrowth.values || [0])) + 3,
            },
          },
        },
      });
    }

    if (charts.quizCompletion) {
      chartState.quizCompletion = upsertChart({
        instance: chartState.quizCompletion,
        type: 'bar',
        canvasId: 'quizCompletionChart',
        data: {
          labels: charts.quizCompletion.labels || [],
          datasets: [
            {
              label: 'Kuis Selesai',
              data: charts.quizCompletion.values || [],
              backgroundColor: 'rgba(59, 130, 246, 0.75)',
              borderColor: '#3b82f6',
              borderWidth: 1.5,
              borderRadius: 6,
            },
          ],
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              labels: { color: '#cbd5f5', font: { family: 'JetBrains Mono', size: 11 } },
            },
          },
          scales: {
            x: {
              ticks: { color: '#94a3b8', font: { family: 'JetBrains Mono' } },
              grid: { color: 'rgba(148, 163, 184, 0.1)' },
            },
            y: {
              beginAtZero: true,
              ticks: { color: '#94a3b8', font: { family: 'JetBrains Mono' } },
              grid: { color: 'rgba(148, 163, 184, 0.15)' },
            },
          },
        },
      });
    }

    if (charts.categoryDistribution) {
      const baseColors = [
        'rgba(0, 255, 127, 0.85)',
        'rgba(59, 130, 246, 0.85)',
        'rgba(250, 204, 21, 0.85)',
        'rgba(168, 85, 247, 0.85)',
        'rgba(239, 68, 68, 0.85)',
        'rgba(125, 211, 252, 0.85)',
      ];

      chartState.categoryDistribution = upsertChart({
        instance: chartState.categoryDistribution,
        type: 'doughnut',
        canvasId: 'categoryChart',
        data: {
          labels: charts.categoryDistribution.labels || [],
          datasets: [
            {
              data: charts.categoryDistribution.values || [],
              backgroundColor: charts.categoryDistribution.labels?.map((_, index) => baseColors[index % baseColors.length]) || baseColors,
              borderWidth: 2,
              borderColor: '#020617',
            },
          ],
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              position: 'bottom',
              labels: {
                color: '#94a3b8',
                font: { family: 'JetBrains Mono', size: 11 },
                padding: 18,
              },
            },
          },
        },
      });
    }
  }

  function upsertChart({ instance, type, canvasId, data, options }) {
    const canvas = document.getElementById(canvasId);
    if (!canvas) {
      return instance;
    }

    const context = canvas.getContext('2d');
    if (!context) {
      return instance;
    }

    if (instance) {
      const isSameCanvas = instance.canvas === canvas;
      if (!isSameCanvas) {
        instance.destroy();
        instance = null;
      }
    }

    if (instance) {
      instance.data = data;
      instance.options = options;
      instance.update();
      return instance;
    }

    return new Chart(context, {
      type,
      data,
      options,
    });
  }

  window.EduTKAdminCharts = {
    render,
  };
})();
