<?php
require __DIR__ . '/../config/database.php';

$halaman = 'pengguna';
$judul   = 'Tambah Pengguna';
include __DIR__ . '/../templates/header.php';
?>

<div class="card">
    <div class="card-body">
        <h4 class="mb-3">Tambah Pengguna</h4>

        <form action="<?= BASE_URL ?>pengguna/simpan.php" method="post">
            <div class="mb-3">
                <label for="nama" class="form-label">Nama</label>
                <input type="text" class="form-control input-nama" id="nama" name="nama" maxlength="100"
                       autocapitalize = "words" value="<?= e(old('nama')) ?>" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" maxlength="100"
                       value="<?= e(old('email')) ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= BASE_URL ?>index.php?page=pengguna" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>