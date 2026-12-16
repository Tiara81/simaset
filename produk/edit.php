<?php
require __DIR__ . '/../config/database.php';

$id = $_GET['id'] ?? '';
if (!ctype_digit((string)$id)) {
    set_flash('error', 'ID produk tidak valid.');
    redirect('index.php?page=produk');
}
$id = (int)$id;

$stmt = $koneksi->prepare("SELECT id_produk, nama_produk, harga, stok FROM produk WHERE id_produk = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$data) {
    set_flash('error', 'Data produk tidak ditemukan.');
    redirect('index.php?page=produk');
}

$halaman = 'produk';
$judul   = 'Edit Produk';
include __DIR__ . '/../templates/header.php';
?>

<div class="card">
    <div class="card-body">
        <h4 class="mb-3">Edit Produk</h4>

        <form action="<?= BASE_URL ?>produk/update.php" method="post">
            <input type="hidden" name="id" value="<?= (int)$data['id_produk'] ?>">
            <div class="mb-3">
                <label for="nama_produk" class="form-label">Nama Produk</label>
                <input type="text" class="form-control" id="nama_produk" name="nama_produk" maxlength="100"
                       value="<?= e(old('nama_produk', $data['nama_produk'])) ?>" required>
            </div>
            <div class="mb-3">
                <label for="harga" class="form-label">Harga (Rp)</label>
                <input type="text" inputmode="numeric" class="form-control" id="harga" name="harga"
                       value="<?= e(old('harga', $data['harga'])) ?>" required>
            </div>
            <div class="mb-3">
                <label for="stok" class="form-label">Stok</label>
                <input type="text" inputmode="numeric" class="form-control" id="stok" name="stok"
                       value="<?= e(old('stok', $data['stok'])) ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="<?= BASE_URL ?>index.php?page=produk" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>