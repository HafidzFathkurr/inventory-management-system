<?php

/**
 * helpers/pagination.php
 * Fungsi untuk membagi data menjadi beberapa halaman.
 */

/**
 * Menghitung informasi halaman.
 *
 * @param int $totalItems  jumlah seluruh data
 * @param int $perPage     jumlah data per halaman
 * @param int $currentPage halaman yang diminta pengguna
 */
function paginate(int $totalItems, int $perPage, int $currentPage): array
{
    // Total halaman (minimal 1, walau data kosong)
    $totalPages = max(1, (int) ceil($totalItems / $perPage));

    // Pastikan halaman tidak kurang dari 1 dan tidak melebihi total
    $currentPage = min(max(1, $currentPage), $totalPages);

    return [
        'total_items'  => $totalItems,
        'per_page'     => $perPage,
        'current_page' => $currentPage,
        'total_pages'  => $totalPages,
        'offset'       => ($currentPage - 1) * $perPage, // data yang dilewati
    ];
}

/**
 * Membuat HTML tombol pagination (gaya Bootstrap).
 *
 * @param array $pg    hasil dari paginate()
 * @param array $query parameter URL lain yang harus dipertahankan (misal search)
 */
function renderPagination(array $pg, array $query = []): string
{
    if ($pg['total_pages'] <= 1) {
        return ''; // satu halaman saja, tidak perlu tombol
    }

    // Membuat link: ?search=abc&page=2
    $makeUrl = function (int $page) use ($query): string {
        return '?' . http_build_query(array_merge($query, ['page' => $page]));
    };

    $current = $pg['current_page'];
    $total   = $pg['total_pages'];

    // Tampilkan 2 halaman di kiri dan kanan halaman aktif
    $start = max(1, $current - 2);
    $end   = min($total, $current + 2);

    $html  = '<nav aria-label="Navigasi halaman"><ul class="pagination pagination-sm mb-0">';

    // Tombol "Sebelumnya"
    $html .= '<li class="page-item ' . ($current <= 1 ? 'disabled' : '') . '">'
        . '<a class="page-link" href="' . e($makeUrl(max(1, $current - 1))) . '">&laquo;</a></li>';

    for ($i = $start; $i <= $end; $i++) {
        $html .= '<li class="page-item ' . ($i === $current ? 'active' : '') . '">'
            . '<a class="page-link" href="' . e($makeUrl($i)) . '">' . $i . '</a></li>';
    }

    // Tombol "Berikutnya"
    $html .= '<li class="page-item ' . ($current >= $total ? 'disabled' : '') . '">'
        . '<a class="page-link" href="' . e($makeUrl(min($total, $current + 1))) . '">&raquo;</a></li>';

    $html .= '</ul></nav>';

    return $html;
}
