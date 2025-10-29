<!-- untuk Form Tambah/Edit Anime -->
<div id="animeFormModal" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="formModalTitle">Tambah Anime</h2>
        </div>
        <form id="animeForm" autocomplete="off">
            <input type="hidden" id="animeId" name="id">
            <div class="form-row">
                <div class="form-group">
                    <label for="title" class="form-label">Judul Anime</label>
                    <input type="text" id="title" name="title" class="form-control" maxlength="255" required>
                </div>
                <div class="form-group">
                    <label for="genre" class="form-label">Genre</label>
                    <input type="text" id="genre" name="genre" class="form-control" maxlength="100">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="rating" class="form-label">Rating</label>
                    <input type="number" id="rating" name="rating" class="form-control" min="0" max="10" step="0.1" required>
                </div>
                <div class="form-group">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-control" required>
                        <option value="">Pilih Status</option>
                        <option value="Plan to Watch">Plan to Watch</option>
                        <option value="Watching">Watching</option>
                        <option value="Completed">Completed</option>
                        <option value="On-Hold">On-Hold</option>
                        <option value="Dropped">Dropped</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="review" class="form-label">Review</label>
                <textarea id="review" name="review" class="form-control" rows="3"></textarea>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <button type="button" id="cancelForm" class="btn btn-secondary">Batal</button>
            </div>
        </form>
    </div>
</div>

<!-- Lihat Detail -->
<div id="detailViewModal" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="detailModalTitle">Detail Anime</h2>
        </div>
        <div class="modal-body detail-modal-body">
            <p><strong>Genre:</strong> <span id="detailGenre"></span></p>
            <p><strong>Rating:</strong> <span id="detailRating"></span></p>
            <p><strong>Status:</strong> <span id="detailStatus"></span></p>
            <p><strong>Review:</strong></p>
            <div id="detailReview" class="detail-review"></div>
            <p id="detailTimestamp" class="detail-timestamp"></p>
        </div>
        <div class="modal-footer">
            <button type="button" id="closeDetailModal" class="btn btn-secondary">Tutup</button>
        </div>
    </div>
</div>

<!-- Konfirmasi Hapus -->
<div id="deleteConfirmModal" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Konfirmasi Hapus</h2>
        </div>
        <div class="modal-body">
            <p>Apakah Anda yakin ingin menghapus anime ini?</p>
        </div>
        <div class="modal-footer">
            <button type="button" id="confirmDeleteButton" class="btn btn-danger">Hapus</button>
            <button type="button" id="cancelDelete" class="btn btn-secondary">Batal</button>
        </div>
    </div>
</div>

<!-- Menu Aksi Mobile -->
<div id="actionMenu" class="action-menu-popup">
    <button type="button" id="actionMenuView" class="action-menu-item">👁️ Lihat Detail</button>
    <button type="button" id="actionMenuEdit" class="action-menu-item">✏️ Edit</button>
    <button type="button" id="actionMenuDelete" class="action-menu-item action-menu-item-danger">🗑️ Hapus</button>
</div>

<footer style="text-align: center; padding: 2rem 0; margin-top: 2rem; border-top: 1px solid #333;">
    <p style="color: #888;">&copy; <?php echo date('Y'); ?> AniWatch. Anime-Watchlist.</p>
</footer>
<script src="/anime-watchlist/public/js/script.js?v=<?php echo time(); ?>"></script>
</body>
</html>