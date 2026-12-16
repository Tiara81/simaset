<?php
require __DIR__ . '/../config/database.php';

$halaman = 'produk';
$judul   = 'Tambah Produk';
include __DIR__ . '/../templates/header.php';
?>

<div class="card">
    <div class="card-body">
        <h4 class="mb-3">Tambah Produk</h4>

        <form action="<?= BASE_URL ?>produk/simpan.php" method="post">
            <div class="mb-3">
                <label for="nama_produk" class="form-label">Nama Produk</label>
                <input type="text" class="form-control" id="nama_produk" name="nama_produk" maxlength="100"
                       value="<?= e(old('nama_produk')) ?>" required>
            </div>
            <div class="mb-3">
                <label for="harga" class="form-label">Harga (Rp)</label>
                <input type="text" inputmode="numeric" class="form-control" id="harga" name="harga"
                       value="<?= e(old('harga')) ?>" required>
            </div>
            <div class="mb-3">
                <label for="stok" class="form-label">Stok</label>
                <input type="text" inputmode="numeric" class="form-control" id="stok" name="stok"
                       value="<?= e(old('stok')) ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= BASE_URL ?>index.php?page=produk" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>