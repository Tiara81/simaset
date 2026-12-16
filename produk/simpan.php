<?php
require __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php?page=produk');
}

$nama  = trim($_POST['nama_produk'] ?? '');
$harga = trim($_POST['harga'] ?? '');
$stok  = trim($_POST['stok'] ?? '');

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
    $error[] = 'Harga harus berupa angka (tidak boleh negatif).';
}

if ($stok === '') {
    $error[] = 'Stok wajib diisi.';
} elseif (!ctype_digit($stok) || strlen($stok) > 9) {
    $error[] = 'Stok harus berupa angka (tidak boleh negatif).';
}

if ($error) {
    set_old(['nama_produk' => $nama, 'harga' => $harga, 'stok' => $stok]);
    set_flash('error', implode(' ', $error));
    redirect('produk/tambah.php');
}

$harga = (int)$harga;
$stok  = (int)$stok;

try {
    $stmt = $koneksi->prepare("INSERT INTO produk (nama_produk, harga, stok) VALUES (?, ?, ?)");
    $stmt->bind_param('sii', $nama, $harga, $stok);
    $stmt->execute();
    $stmt->close();

    set_flash('success', 'Data produk berhasil ditambahkan.');
    redirect('index.php?page=produk');
} catch (mysqli_sql_exception $ex) {
    set_old(['nama_produk' => $nama, 'harga' => $harga, 'stok' => $stok]);
    set_flash('error', 'Terjadi kesalahan saat menyimpan data.');
    redirect('produk/tambah.php');
}