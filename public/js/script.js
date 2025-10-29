document.addEventListener('DOMContentLoaded', function() {
    // --- Helper Function untuk Menampilkan Notifikasi ---
    const showNotification = (message, type, duration = 3000) => {
        const container = document.getElementById('notification-container');
        if (!container) return;
        const notification = document.createElement('div');
        notification.className = `notification ${type}`;
        notification.textContent = message;
        container.appendChild(notification);
        setTimeout(() => notification.classList.add('show'), 10);

        setTimeout(() => {
            notification.classList.remove('show');
            notification.addEventListener('transitionend', () => notification.remove());
        }, duration);
    };

    // --- Variabel Global ---
    const animeFormModal = document.getElementById('animeFormModal');
    const deleteConfirmModal = document.getElementById('deleteConfirmModal');
    const detailViewModal = document.getElementById('detailViewModal');
    const animeTableBody = document.getElementById('animeTableBody');
    let animeIdToDelete = null;

    // --- Helper Functions untuk Tabel ---
    const getRatingBadgeClass = (rating) => {
        if (rating >= 7.5) return 'rating-high';
        if (rating >= 5.0) return 'rating-mid';
        return 'rating-low';
    };

    // Fungsi untuk membuat satu baris tabel HTML dari data anime
    const createAnimeRowHTML = (anime) => {
        const formattedDate = new Date(anime.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
        return `
            <td data-label="Judul" class="cell-title">
                <span class="truncate-text">${anime.title}</span>
            </td>
            <td data-label="Rating">
                <div class="rating-badge ${getRatingBadgeClass(anime.rating)}">${anime.rating}</div>
            </td>
            <td data-label="Status">${anime.status}</td>
            <td data-label="Genre" class="cell-genre">
                <span title="${anime.genre}" class="truncate-text">${anime.genre || ''}</span>
            </td>
            <td data-label="Ditambahkan">${formattedDate}</td>
            <td data-label="Aksi" class="cell-actions">
                <div class="action-buttons-desktop">
                    <button type="button" class="action-btn view-btn" title="Lihat Detail">👁️</button>
                    <button type="button" class="action-btn edit-btn" title="Edit">✏️</button>
                    <button type="button" class="action-btn delete-btn" title="Hapus">🗑️</button>
                </div>
                <div class="action-menu-mobile">
                    <button type="button" class="action-menu-btn">⋮</button>
                </div>
            </td>
        `;
    };

    // --- Logika untuk Form Anime (Tambah/Edit) ---
    const openFormModal = () => animeFormModal?.classList.add('is-visible');
    const closeFormModal = () => animeFormModal?.classList.remove('is-visible');

    document.getElementById('addAnimeBtn')?.addEventListener('click', () => {
        document.getElementById('formModalTitle').textContent = 'Tambah Anime Baru';
        document.getElementById('animeForm').reset();
        document.getElementById('animeId').value = '';
        openFormModal();
    });

    document.getElementById('cancelForm')?.addEventListener('click', closeFormModal);
    animeFormModal?.addEventListener('click', (e) => {
        if (e.target === animeFormModal) closeFormModal();
    });

    document.getElementById('animeForm')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(document.getElementById('animeForm'));
        try {
            const response = await fetch('/anime-watchlist/public/process_anime.php', { method: 'POST', body: formData });
            const result = await response.json();

            if (result.status === 'success') {
                showNotification(result.message, 'success', 3000);
                closeFormModal();
                const anime = result.anime;

                if (result.operation === 'update') {
                    const rowToUpdate = document.querySelector(`tr[data-id="${anime.id}"]`);
                    if (rowToUpdate) {
                        rowToUpdate.innerHTML = createAnimeRowHTML(anime);
                    }
                } else if (result.operation === 'insert') {
                    const emptyRow = document.getElementById('empty-row');
                    if (emptyRow) {
                        emptyRow.remove();
                    }
                    const newRow = document.createElement('tr');
                    newRow.dataset.id = anime.id;
                    newRow.innerHTML = createAnimeRowHTML(anime);
                    animeTableBody.prepend(newRow);
                }
            } else {
                showNotification(result.message, 'error', 3000);
            }
        } catch (error) {
            showNotification('Terjadi kesalahan jaringan.', 'error', 3000);
        }
    });

    // --- Logika untuk Konfirmasi Hapus ---
    const openDeleteModal = (id) => {
        animeIdToDelete = id;
        deleteConfirmModal?.classList.add('is-visible');
    };
    const closeDeleteModal = () => {
        animeIdToDelete = null;
        deleteConfirmModal?.classList.remove('is-visible');
    };

    document.getElementById('cancelDelete')?.addEventListener('click', closeDeleteModal);
    deleteConfirmModal?.addEventListener('click', (e) => {
        if (e.target === deleteConfirmModal) closeDeleteModal();
    });

    document.getElementById('confirmDeleteButton')?.addEventListener('click', async () => {
        if (!animeIdToDelete) return;
        const formData = new FormData();
        formData.append('id', animeIdToDelete);
        try {
            const response = await fetch('/anime-watchlist/public/delete.php', { method: 'POST', body: formData });
            const result = await response.json();
            if (result.status === 'success') {
                showNotification(result.message, 'success', 3000);
                const rowToDelete = document.querySelector(`tr[data-id="${animeIdToDelete}"]`);
                if (rowToDelete) {
                    rowToDelete.style.opacity = '0';
                    rowToDelete.addEventListener('transitionend', () => rowToDelete.remove());
                }
            } else {
                showNotification(result.message, 'error', 3000);
            }
        } catch (error) {
            showNotification('Terjadi kesalahan jaringan.', 'error', 3000);
        } finally {
            closeDeleteModal();
        }
    });

    // --- Logika untuk Detail ---
    const openDetailModal = () => detailViewModal?.classList.add('is-visible');
    const closeDetailModal = () => detailViewModal?.classList.remove('is-visible');

    document.getElementById('closeDetailModal')?.addEventListener('click', closeDetailModal);
    detailViewModal?.addEventListener('click', (e) => {
        if (e.target === detailViewModal) closeDetailModal();
    });

    // --- MENU AKSI MOBILE ---
    const actionMenu = document.getElementById('actionMenu');
    let currentActionId = null;

    const showActionMenu = (target) => {
        const rect = target.getBoundingClientRect();
        actionMenu.style.display = 'block';
        actionMenu.style.top = `${rect.bottom + window.scrollY}px`;
        actionMenu.style.left = `${rect.left + window.scrollX - actionMenu.offsetWidth + target.offsetWidth}px`;
    };

    const hideActionMenu = () => {
        actionMenu.style.display = 'none';
        currentActionId = null;
    };

    document.addEventListener('click', (e) => {
        if (!actionMenu.contains(e.target) && !e.target.closest('.action-menu-btn')) {
            hideActionMenu();
        }
    });

    document.getElementById('actionMenuView').addEventListener('click', () => triggerAction('view-btn'));
    document.getElementById('actionMenuEdit').addEventListener('click', () => triggerAction('edit-btn'));
    document.getElementById('actionMenuDelete').addEventListener('click', () => triggerAction('delete-btn'));

    function triggerAction(actionClass) {
        if (!currentActionId) return;
        const targetButton = document.querySelector(`tr[data-id="${currentActionId}"] .${actionClass}`);
        if (targetButton) {
            targetButton.click();
        }
        hideActionMenu();
    }

    // --- Event Listener Utama di Tabel (Event Delegation) ---
    animeTableBody?.addEventListener('click', async (e) => {
        const row = e.target.closest('tr');
        if (!row) return;
        const id = row.dataset.id;

        if (e.target.closest('.action-menu-btn')) {
            currentActionId = id;
            showActionMenu(e.target.closest('.action-menu-btn'));
            return;
        }

        const viewBtn = e.target.closest('.view-btn');
        const editBtn = e.target.closest('.edit-btn');
        const deleteBtn = e.target.closest('.delete-btn');
        if (!viewBtn && !editBtn && !deleteBtn) return;

        if (deleteBtn) {
            openDeleteModal(id);
            return;
        }

        try {
            const response = await fetch(`/anime-watchlist/public/process_anime.php?id=${id}`);
            const result = await response.json();
            if (result.status === 'success' && result.anime) {
                const anime = result.anime;
                if (viewBtn) {
                    document.getElementById('detailModalTitle').textContent = anime.title;
                    document.getElementById('detailGenre').textContent = anime.genre || '-';
                    document.getElementById('detailRating').textContent = anime.rating + ' / 10';
                    document.getElementById('detailStatus').textContent = anime.status;
                    document.getElementById('detailReview').textContent = anime.review || 'Tidak ada review.';
                    const formattedDate = new Date(anime.created_at).toLocaleString('id-ID', { day: '2-digit', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit' });
                    document.getElementById('detailTimestamp').textContent = formattedDate;
                    openDetailModal();
                }
                if (editBtn) {
                    document.getElementById('formModalTitle').textContent = 'Edit Anime';
                    document.getElementById('animeId').value = anime.id;
                    document.getElementById('title').value = anime.title;
                    document.getElementById('genre').value = anime.genre;
                    document.getElementById('rating').value = anime.rating;
                    document.getElementById('status').value = anime.status;
                    document.getElementById('review').value = anime.review;
                    openFormModal();
                }
            } else {
                showNotification(result.message || 'Gagal mengambil data.', 'error', 3000);
            }
        } catch (error) {
            showNotification('Kesalahan jaringan.', 'error', 3000);
        }
    });

    // --- Logika untuk Auto-Submit Filter Status ---
    const statusFilter = document.getElementById('statusFilter');
    const filterForm = document.getElementById('filterForm');
    if (statusFilter && filterForm) {
        statusFilter.addEventListener('change', () => {
            filterForm.submit();
        });
    }

    // --- Menampilkan Notifikasi dari URL ---
    const urlParams = new URLSearchParams(window.location.search);
    const status = urlParams.get('status');
    const message = urlParams.get('message');
    if (status && message) {
        showNotification(message, status, 3000);
        window.history.replaceState({}, document.title, window.location.pathname);
    }
});