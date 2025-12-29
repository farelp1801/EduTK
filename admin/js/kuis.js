(() => {
  const state = {
    videos: [],
    questions: [],
    selectedVideoId: null,
    selectedQuestionId: null,
    overview: null,
  };

  function resetState() {
    state.videos = [];
    state.questions = [];
    state.selectedVideoId = null;
    state.selectedQuestionId = null;
    state.overview = null;
  }

  function mountKuisPage() {
    if (!window.EduTKAdmin) {
      console.error('EduTKAdmin core is not available.');
      return;
    }

    EduTKAdmin.init(async () => {
      resetState();
      await initKuisPage();
    });
  }

  if (window.EduTKAdminPages && typeof window.EduTKAdminPages.register === 'function') {
    window.EduTKAdminPages.register('kuis', mountKuisPage);
  } else {
    document.addEventListener('DOMContentLoaded', mountKuisPage);
  }

  async function initKuisPage() {
    bindControls();
    try {
      await loadOverview();
      await loadVideos();
      await loadQuestions();
    } catch (error) {
      console.error(error);
    } finally {
      if (typeof EduTKAdmin.markDataReady === 'function') {
        EduTKAdmin.markDataReady();
      }
    }
  }

  function bindControls() {
    document.getElementById('selectVideo')?.addEventListener('change', async event => {
      state.selectedVideoId = Number(event.target.value) || null;
      await loadQuestions();
    });

    document.getElementById('btnRefreshQuiz')?.addEventListener('click', async () => {
      await loadVideos();
      await loadQuestions();
    });

    document.getElementById('btnTambahSoal')?.addEventListener('click', () => {
      if (!state.selectedVideoId) {
        showToast('Pilih materi terlebih dahulu.', 'error');
        return;
      }
      resetAddForm();
      document.getElementById('modalTambahSoal')?.classList.remove('hidden');
    });

    const hideTambahModal = () => {
      document.getElementById('modalTambahSoal')?.classList.add('hidden');
      resetAddForm();
    };
    document.getElementById('closeModalTambahSoal')?.addEventListener('click', hideTambahModal);
    document.getElementById('cancelTambahSoal')?.addEventListener('click', hideTambahModal);

    const hideEditModal = () => {
      document.getElementById('modalEditSoal')?.classList.add('hidden');
      state.selectedQuestionId = null;
      document.getElementById('formEditSoal')?.reset();
      const container = document.getElementById('editOptionsContainer');
      if (container) {
        container.innerHTML = '';
      }
    };
    document.getElementById('closeModalEditSoal')?.addEventListener('click', hideEditModal);
    document.getElementById('cancelEditSoal')?.addEventListener('click', hideEditModal);

    const hideDeleteModal = () => {
      document.getElementById('modalHapusSoal')?.classList.add('hidden');
      state.selectedQuestionId = null;
    };
    document.getElementById('closeModalHapusSoal')?.addEventListener('click', hideDeleteModal);
    document.getElementById('batalHapusSoal')?.addEventListener('click', hideDeleteModal);

    document.getElementById('formTambahSoal')?.addEventListener('submit', async event => {
      event.preventDefault();
      await submitAddQuestion();
    });

    document.getElementById('formEditSoal')?.addEventListener('submit', async event => {
      event.preventDefault();
      await submitEditQuestion();
    });

    document.getElementById('konfirmasiHapusSoal')?.addEventListener('click', async () => {
      if (!state.selectedQuestionId) return;
      try {
        await EduTKAdmin.api.deleteQuestion({ id: state.selectedQuestionId });
        showToast('Pertanyaan berhasil dihapus.', 'success');
        document.getElementById('modalHapusSoal')?.classList.add('hidden');
        state.selectedQuestionId = null;
        await loadQuestions();
      } catch (error) {
        console.error(error);
        showToast(error.message, 'error');
      }
    });
  }

  async function loadOverview() {
    try {
      const response = await EduTKAdmin.api.overview();
      state.overview = response.data;
      updateGlobalStats();
    } catch (error) {
      console.error(error);
    }
  }

  async function loadVideos() {
    const select = document.getElementById('selectVideo');
    if (!select) return;

    try {
      const response = await EduTKAdmin.api.videos();
      state.videos = response.data || [];

      select.innerHTML =
        '<option value="">-- Pilih materi --</option>' +
        state.videos.map(video => `<option value="${video.id}">${escapeHtml(video.title)}</option>`).join('');

        if (state.selectedVideoId) {
          const exists = state.videos.some(video => video.id === state.selectedVideoId);
          if (!exists) {
            state.selectedVideoId = null;
          }
        }

        if (!state.selectedVideoId && state.videos.length) {
          state.selectedVideoId = state.videos[0].id;
        }

        if (state.selectedVideoId) {
          select.value = String(state.selectedVideoId);
        } else {
          select.value = '';
        }

        updateGlobalStats();
      } catch (error) {
        console.error(error);
        showToast('Gagal memuat daftar materi.', 'error');
      }
  }

  async function loadQuestions() {
    const tbody = document.getElementById('quiz-table-body');
    if (!tbody) return;

    if (!state.selectedVideoId) {
    tbody.innerHTML = `<tr><td colspan="3" class="px-4 md:px-6 py-6 text-center text-sm text-gray-400">Pilih materi untuk melihat daftar pertanyaan.</td></tr>`;
      return;
    }

    tbody.innerHTML = `<tr><td colspan="3" class="px-4 md:px-6 py-6 text-center text-sm text-gray-400">Memuat pertanyaan...</td></tr>`;

    try {
      const response = await EduTKAdmin.api.quiz({ videoId: state.selectedVideoId });
      state.questions = response.data || [];

      if (!state.questions.length) {
        tbody.innerHTML = `<tr><td colspan="3" class="px-4 md:px-6 py-6 text-center text-sm text-gray-400">Belum ada pertanyaan untuk materi ini.</td></tr>`;
        updateGlobalStats();
        return;
      }

      tbody.innerHTML = state.questions
        .map((question, index) => {
          const optionsList = question.options
            .map(
              option => `
            <li class="flex items-center gap-2 text-xs md:text-sm ${option.isCorrect ? 'text-neon-green font-semibold' : 'text-gray-300'}">
              <span class="material-symbols-outlined text-sm md:text-base">${option.isCorrect ? 'check_circle' : 'radio_button_unchecked'}</span>
              ${escapeHtml(option.text)}
            </li>
          `
            )
            .join('');

          return `
            <tr class="hover:bg-cyber-bg transition-colors align-top">
              <td class="px-4 md:px-6 py-3 text-xs md:text-sm font-orbitron">${index + 1}</td>
              <td class="px-4 md:px-6 py-3">
                <p class="font-semibold text-neon-green mb-2 text-sm md:text-base break-words">${escapeHtml(question.questionText)}</p>
                <ul class="space-y-1 pl-3 md:pl-4 text-xs md:text-sm">${optionsList}</ul>
              </td>
              <td class="px-4 md:px-6 py-3 text-xs md:text-sm">
                <div class="flex flex-col sm:flex-row sm:items-center gap-2">
                  <button data-action="edit" data-id="${question.id}" class="inline-flex items-center justify-center gap-1 rounded-lg bg-blue-600/15 px-3 py-2 text-blue-300 hover:bg-blue-600/25 transition" title="Edit" data-sound="select">
                    <i class="fas fa-edit"></i>
                    <span>Edit</span>
                  </button>
                  <button data-action="delete" data-id="${question.id}" class="inline-flex items-center justify-center gap-1 rounded-lg bg-red-600/15 px-3 py-2 text-red-300 hover:bg-red-600/25 transition" title="Hapus" data-sound="click">
                    <i class="fas fa-trash"></i>
                    <span>Hapus</span>
                  </button>
                </div>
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

      updateGlobalStats();
    } catch (error) {
      console.error(error);
      tbody.innerHTML = `<tr><td colspan="3" class="px-6 py-6 text-center text-sm text-red-400">Gagal memuat pertanyaan.</td></tr>`;
    }
  }

  function updateGlobalStats() {
    const totalMateri = state.videos.length;
    const totalQuestions = state.videos.reduce((sum, video) => sum + (video.questionCount || 0), 0);
    const totalAttempts = state.overview ? state.overview.totalAttempts : 0;

    setText('quiz-total-materi', totalMateri);
    setText('quiz-total-soal', totalQuestions);
    setText('quiz-total-attempts', totalAttempts);
  }

  async function submitAddQuestion() {
    const form = document.getElementById('formTambahSoal');
    if (!form || !state.selectedVideoId) return;

    const questionText = form.tambahQuestionText.value.trim();
    const correctRadio = form.querySelector('input[name="correctOption"]:checked');

    if (!questionText || !correctRadio) {
      showToast('Lengkapi pertanyaan dan pilih jawaban benar.', 'error');
      return;
    }

    const correctIndex = correctRadio.value;

    const options = [0, 1, 2, 3].map(index => ({
      text: form[`option${index}`].value.trim(),
      isCorrect: String(index) === correctIndex,
    }));

    if (options.some(option => !option.text)) {
      showToast('Semua pilihan jawaban wajib diisi.', 'error');
      return;
    }

    try {
      await EduTKAdmin.api.createQuestion({
        videoId: state.selectedVideoId,
        questionText,
        options,
      });
      showToast('Pertanyaan berhasil ditambahkan.', 'success');
      document.getElementById('modalTambahSoal')?.classList.add('hidden');
      resetAddForm();
      await loadVideos(); // refresh count
      await loadQuestions();
    } catch (error) {
      console.error(error);
      showToast(error.message, 'error');
    }
  }

  function openEditModal(questionId) {
    const question = state.questions.find(item => item.id === questionId);
    if (!question) {
      showToast('Pertanyaan tidak ditemukan.', 'error');
      return;
    }

    state.selectedQuestionId = questionId;

    document.getElementById('editQuestionId').value = question.id;
    document.getElementById('editQuestionText').value = question.questionText || '';

    const container = document.getElementById('editOptionsContainer');
    container.innerHTML = question.options
      .map(
        option => `
        <div class="bg-cyber-bg border border-border-color rounded-lg p-4">
          <label class="block text-sm font-semibold mb-2">Pilihan</label>
          <input
            type="text"
            data-option-id="${option.id}"
            value="${escapeHtml(option.text)}"
            class="w-full bg-card-bg border border-border-color rounded-lg px-3 py-2 text-white focus:border-neon-yellow focus:outline-none"
          />
          <label class="mt-2 inline-flex items-center gap-2 text-sm text-gray-300">
            <input type="radio" name="editCorrectOption" value="${option.id}" class="text-neon-yellow focus:ring-neon-yellow" ${option.isCorrect ? 'checked' : ''} />
            Jawaban benar
          </label>
        </div>
      `
      )
      .join('');

    document.getElementById('modalEditSoal')?.classList.remove('hidden');
  }

  async function submitEditQuestion() {
    const form = document.getElementById('formEditSoal');
    if (!form) return;

    const questionId = Number(form.editQuestionId.value);
    const questionText = form.editQuestionText.value.trim();
    const correctRadio = form.querySelector('input[name="editCorrectOption"]:checked');

    if (!questionId || !questionText || !correctRadio) {
      showToast('Lengkapi data pertanyaan dan pilih jawaban benar.', 'error');
      return;
    }

    const options = Array.from(document.querySelectorAll('#editOptionsContainer input[data-option-id]')).map(input => ({
      id: Number(input.dataset.optionId),
      text: input.value.trim(),
      isCorrect: input.parentElement.querySelector('input[type="radio"]').checked,
    }));

    if (options.some(option => !option.text)) {
      showToast('Semua jawaban harus diisi.', 'error');
      return;
    }

    if (!options.some(option => option.isCorrect)) {
      showToast('Tandai salah satu jawaban sebagai benar.', 'error');
      return;
    }

    try {
      await EduTKAdmin.api.updateQuestion({
        id: questionId,
        questionText,
        options: options.map(option => ({
      id: option.id,
      text: option.text,
      isCorrect: option.isCorrect,
        })),
      });
      showToast('Pertanyaan berhasil diperbarui.', 'success');
      document.getElementById('modalEditSoal')?.classList.add('hidden');
      document.getElementById('formEditSoal')?.reset();
      const editContainer = document.getElementById('editOptionsContainer');
      if (editContainer) {
        editContainer.innerHTML = '';
      }
      state.selectedQuestionId = null;
      await loadVideos();
      await loadQuestions();
    } catch (error) {
      console.error(error);
      showToast(error.message, 'error');
    }
  }

  function openDeleteModal(questionId) {
    state.selectedQuestionId = questionId;
    document.getElementById('modalHapusSoal')?.classList.remove('hidden');
  }

  function resetAddForm() {
    const form = document.getElementById('formTambahSoal');
    if (!form) return;
    form.reset();
    const firstRadio = form.querySelector('input[name="correctOption"][value="0"]');
    if (firstRadio) {
      firstRadio.checked = true;
    }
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
