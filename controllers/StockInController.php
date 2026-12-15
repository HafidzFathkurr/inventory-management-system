<?php
/**
 * controllers/StockInController.php
 * Mengatur alur pencatatan barang masuk: validasi input lalu memanggil model.
 */
require_once __DIR__ . '/../models/StockTransaction.php';

class StockInController
{
    private const PER_PAGE = 10;

    private StockTransaction $model;

    public function __construct(PDO $pdo)
    {
        $this->model = new StockTransaction($pdo);
    }

    /** Menyiapkan data halaman daftar (pencarian + pagination). */
    public function index(array $query): array
    {
        $search = is_string($query['search'] ?? null) ? trim($query['search']) : '';
        $page   = (int) ($query['page'] ?? 1);

        $total        = $this->model->countStockIn($search);
        $pagination   = paginate($total, self::PER_PAGE, $page);
        $transactions = $this->model->getStockInPaginated($search, $pagination['per_page'], $pagination['offset']);

        return [
            'search'       => $search,
            'pagination'   => $pagination,
            'transactions' => $transactions,
        ];
    }

    /** Daftar barang untuk dropdown form. */
    public function productOptions(): array
    {
        return $this->model->getProductOptions();
    }

    /** Mengambil satu isian form sebagai teks yang sudah di-trim. */
    private function field(array $input, string $key): string
    {
        return is_string($input[$key] ?? null) ? trim($input[$key]) : '';
    }

    /** Memeriksa tanggal berformat Y-m-d yang benar-benar ada di kalender. */
    private function isValidDate(string $date): bool
    {
        $parsed = DateTime::createFromFormat('Y-m-d', $date);
        // Format ulang harus sama persis (menolak 2026-02-30 yang "meluber" ke Maret)
        return $parsed !== false && $parsed->format('Y-m-d') === $date;
    }

    /**
     * Menyimpan barang masuk.
     * Berhasil -> redirect ke daftar. Gagal -> mengembalikan error dan isian lama.
     */
    public function save(array $input): array
    {
        $old = [
            'product_id'       => $this->field($input, 'product_id'),
            'quantity'         => $this->field($input, 'quantity'),
            'transaction_date' => $this->field($input, 'transaction_date'),
            'note'             => $this->field($input, 'note'),
        ];
        $errors = [];

        // 1. Periksa token CSRF
        if (!verifyCsrf($input['csrf_token'] ?? null)) {
            $errors['general'] = 'Sesi formulir tidak valid. Silakan muat ulang halaman lalu coba lagi.';
            return ['errors' => $errors, 'old' => $old];
        }

        // 2. Validasi di sisi server
        $productId = filter_var($old['product_id'], FILTER_VALIDATE_INT);
        if ($old['product_id'] === '') {
            $errors['product_id'] = 'Barang wajib dipilih.';
        } elseif ($productId === false || $productId < 1) {
            $errors['product_id'] = 'Barang tidak valid.';
        }

        $quantity = filter_var(
            $old['quantity'],
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1, 'max_range' => 1000000]]
        );
        if ($quantity === false) {
            $errors['quantity'] = 'Jumlah harus bilangan bulat 1 sampai 1.000.000.';
        }

        if ($old['transaction_date'] === '') {
            $errors['transaction_date'] = 'Tanggal wajib diisi.';
        } elseif (!$this->isValidDate($old['transaction_date'])) {
            $errors['transaction_date'] = 'Format tanggal tidak valid.';
        } elseif ($old['transaction_date'] > date('Y-m-d')) {
            // Teks tanggal Y-m-d bisa dibandingkan langsung seperti teks biasa
            $errors['transaction_date'] = 'Tanggal tidak boleh melewati hari ini.';
        }

        if (mb_strlen($old['note']) > 255) {
            $errors['note'] = 'Catatan maksimal 255 karakter.';
        }

        if (!empty($errors)) {
            return ['errors' => $errors, 'old' => $old];
        }

        // 3. Catat transaksi (di dalam database transaction)
        try {
            $result = $this->model->recordStockIn(
                $productId,
                (int) currentUser()['id'],
                $quantity,
                $old['transaction_date'],
                $old['note'] !== '' ? $old['note'] : null
            );
        } catch (StockException $e) {
            // Kesalahan yang pesannya aman ditampilkan
            $errors['general'] = $e->getMessage();
            return ['errors' => $errors, 'old' => $old];
        }

        setFlash(
            'success',
            'Barang masuk dicatat: ' . $result['product_name'] . ' +' . $quantity
            . ' (stok ' . $result['stock_before'] . ' → ' . $result['stock_after'] . ').'
        );
        redirect('/stock-in.php');
    }
}