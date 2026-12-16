<?php
require __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id']) || !ctype_digit((string)$_POST['id'])) {
    set_flash('error', 'Permintaan hapus tidak valid. ID produk tidak ditemukan.');
    redirect('index.php?page=produk');
}

$id = (int)$_POST['id'];

try {
    $stmt = $koneksi->prepare("DELETE FROM produk WHERE id_produk = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $terhapus = $stmt->affected_rows;
    $stmt->close();

    if ($terhapus > 0) {
        set_flash('success', 'Data produk berhasil dihapus.');
    } else {
        set_flash('error', 'Data produk tidak ditemukan.');
    }
} catch (mysqli_sql_exception $ex) {
    set_flash('error', 'Terjadi kesalahan saat menghapus data.');
}

redirect('index.php?page=produk');