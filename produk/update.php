<?php
require __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php?page=produk');
}

$id    = $_POST['id'] ?? '';
$nama  = trim($_POST['nama_produk'] ?? '');
$harga = trim($_POST['harga'] ?? '');
$stok  = trim($_POST['stok'] ?? '');

if (!ctype_digit((string)$id)) {
    set_flash('error', 'ID produk tidak valid.');
    redirect('index.php?page=produk');
}
$id = (int)$id;

// Validasi
$error = [];
if ($nama === '') {
    $error[] = 'Nama produk wajib diisi.';
} elseif (mb_strlen($nama) > 100) {
    $error[] = 'Nama produk maksimal 100 karakter.';
}

if ($harga === '') {
    $error[] = 'Harga wajib diisi.';
} elseif (!ctype_digit($harga) || strlen($harga) > 10) {
    $error[] = 'Harga harus berupa angka dan tidak boleh negatif!';
}

if ($stok === '') {
    $error[] = 'Stok wajib diisi.';
} elseif (!ctype_digit($stok) || strlen($stok) > 9) {
    $error[] = 'Stok harus berupa angka dan tidak boleh negatif!';
}

if ($error) {
    set_old(['nama_produk' => $nama, 'harga' => $harga, 'stok' => $stok]);
    set_flash('error', implode(' ', $error));
    redirect('produk/edit.php?id=' . $id);
}

$harga = (int)$harga;
$stok  = (int)$stok;

try {
    $cek = $koneksi->prepare("SELECT id_produk FROM produk WHERE id_produk = ?");
    $cek->bind_param('i', $id);
    $cek->execute();
    $ada = $cek->get_result()->num_rows > 0;
    $cek->close();

    if (!$ada) {
        set_flash('error', 'Data produk tidak ditemukan.');
        redirect('index.php?page=produk');
    }

    $stmt = $koneksi->prepare("UPDATE produk SET nama_produk = ?, harga = ?, stok = ? WHERE id_produk = ?");
    $stmt->bind_param('siii', $nama, $harga, $stok, $id);
    $stmt->execute();
    $stmt->close();
    set_flash('success', 'Data produk berhasil diperbarui.');
    redirect('index.php?page=produk');
} catch (mysqli_sql_exception $ex) {
    set_old(['nama_produk' => $nama, 'harga' => $harga, 'stok' => $stok]);
    set_flash('error', 'Terjadi kesalahan saat memperbarui data.');
    redirect('produk/edit.php?id=' . $id);
}