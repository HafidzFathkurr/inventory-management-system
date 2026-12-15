/**
 * stock-form.js
 * 1. Menampilkan pratinjau stok sebelum/sesudah transaksi.
 * 2. Mencegah klik ganda pada tombol Simpan.
 *
 * Form harus punya id="stockForm" dan data-mode="in" atau "out".
 * Pratinjau ini HANYA bantuan tampilan. Perhitungan resmi tetap di server.
 */
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('stockForm');
    if (!form) return;

    const mode     = form.dataset.mode;                       // "in" = masuk, "out" = keluar
    const select   = document.getElementById('product_id');
    const quantity = document.getElementById('quantity');
    const preview  = document.getElementById('stockPreview');

    function updatePreview() {
        const option = select.options[select.selectedIndex];

        // Belum ada barang yang dipilih
        if (!option || option.value === '') {
            preview.textContent = '';
            return;
        }

        const stock = parseInt(option.dataset.stock, 10);
        const unit  = option.dataset.unit;
        const qty   = parseInt(quantity.value, 10);

        let text = 'Stok saat ini: ' + stock + ' ' + unit;
        let isProblem = false;

        if (!isNaN(qty) && qty > 0) {
            const after = (mode === 'in') ? stock + qty : stock - qty;
            text += '  →  setelah transaksi: ' + after + ' ' + unit;
            isProblem = after < 0;
        }

        // textContent (bukan innerHTML) -> aman dari XSS
        preview.textContent = text;
        preview.classList.toggle('text-danger', isProblem);
        preview.classList.toggle('text-muted', !isProblem);
    }

    select.addEventListener('change', updatePreview);
    quantity.addEventListener('input', updatePreview);
    updatePreview(); // tampilkan juga saat halaman pertama dibuka

    // Cegah klik ganda: tombol dinonaktifkan sesaat setelah form dikirim
    form.addEventListener('submit', function () {
        const button = form.querySelector('button[type="submit"]');
        if (button) button.disabled = true;
    });
});