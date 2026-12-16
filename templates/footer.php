</div><!-- /container -->

<footer class="text-center text-muted py-4 mt-5">
    <small>&copy; <?= date('Y') ?> SIMASET - Sistem Manajemen Multi-Tabel Sederhana</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?= BASE_URL ?>assets/js/script.js"></script>

<?php if ($flash = get_flash()): ?>
<script>
    Swal.fire({
        icon: <?= json_encode($flash['tipe'] === 'success' ? 'success' : 'error', JSON_HEX_TAG) ?>,
        title: <?= json_encode($flash['tipe'] === 'success' ? 'Berhasil' : 'Gagal', JSON_HEX_TAG) ?>,
        text: <?= json_encode($flash['pesan'], JSON_HEX_TAG | JSON_HEX_AMP) ?>,
        confirmButtonText: 'OK'
    });
</script>
<?php endif; ?>

</body>
</html>
<?php clear_old(); ?>