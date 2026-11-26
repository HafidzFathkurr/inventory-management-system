<?php

/**
 * views/layouts/footer.php
 * Bagian bawah semua halaman: menutup tag dan memuat JavaScript.
 *
 * Variabel opsional dari halaman:
 *   $inlineScript -> kode JS singkat (misal data grafik)
 *   $pageScripts  -> daftar file JS khusus halaman tersebut
 */
?>
</main>

<footer class="text-center text-muted small py-3">
    &copy; <?= date('Y') ?> <?= e(APP_NAME) ?>
</footer>
</div><!-- /.main-content -->

<!-- JavaScript: Bootstrap, Chart.js, lalu kode kita -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/app.js"></script>

<?php if (!empty($inlineScript)): ?>
    <script>
        <?= $inlineScript ?>
    </script>
<?php endif; ?>

<?php foreach (($pageScripts ?? []) as $script): ?>
    <script src="<?= BASE_URL ?>/assets/<?= e($script) ?>"></script>
<?php endforeach; ?>

</body>

</html>