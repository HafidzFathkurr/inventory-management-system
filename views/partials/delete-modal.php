<?php

/**
 * views/partials/delete-modal.php
 * Modal (kotak dialog) konfirmasi hapus yang bisa dipakai ulang.
 * Variabel yang dibutuhkan:
 *   $deleteAction -> alamat tujuan form hapus
 *   $deleteLabel  -> nama jenis data, misal "kategori"
 *
 * Isi id dan nama diisi oleh assets/js/confirm-delete.js
 */
?>
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="post" action="<?= e($deleteAction) ?>" class="modal-content">
            <?= csrfField() ?>
            <input type="hidden" name="id" id="deleteItemId" value="">

            <div class="modal-header">
                <h2 class="modal-title h5">Hapus <?= e($deleteLabel) ?></h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                Yakin ingin menghapus <?= e($deleteLabel) ?> <strong id="deleteItemName"></strong>?
                Tindakan ini tidak dapat dibatalkan.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger">Ya, Hapus</button>
            </div>
        </form>
    </div>
</div>