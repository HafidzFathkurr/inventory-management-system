/**
 * confirm-delete.js
 * Saat tombol hapus ditekan, modal diisi id dan nama data yang dipilih.
 * Tombol hapus harus punya atribut: data-id dan data-name.
 */
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('deleteModal');
    if (!modal) return;

    // Event dari Bootstrap: dipanggil tepat sebelum modal tampil
    modal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget; // tombol yang memicu modal

        modal.querySelector('#deleteItemId').value = button.getAttribute('data-id');
        // textContent (bukan innerHTML) -> aman dari XSS
        modal.querySelector('#deleteItemName').textContent = button.getAttribute('data-name');
    });
});