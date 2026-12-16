<?php
require __DIR__ . '/../config/database.php';

// Hanya terima POST dengan id valid (akses langsung lewat URL ditolak)
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id']) || !ctype_digit((string)$_POST['id'])) {
    set_flash('error', 'Permintaan hapus tidak valid. ID pengguna tidak ditemukan.');
    redirect('index.php?page=pengguna');
}

$id = (int)$_POST['id'];

try {
    $stmt = $koneksi->prepare("DELETE FROM pengguna WHERE id_pengguna = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $terhapus = $stmt->affected_rows;
    $stmt->close();

    if ($terhapus > 0) {
        set_flash('success', 'Data pengguna berhasil dihapus.');
    } else {
        set_flash('error', 'Data pengguna tidak ditemukan.');
    }
} catch (mysqli_sql_exception $ex) {
    set_flash('error', 'Terjadi kesalahan saat menghapus data.');
}

redirect('index.php?page=pengguna');