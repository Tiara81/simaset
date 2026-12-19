<?php
require __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php?page=pengguna');
}

$nama  = kapital_nama($_POST['nama'] ?? '');
$email = trim($_POST['email'] ?? '');

// Validasi
$error = [];
if ($nama === '') {
    $error[] = 'Nama wajib diisi.';
} elseif (mb_strlen($nama) > 100) {
    $error[] = 'Nama maksimal 100 karakter.';
} elseif (!preg_match('/^[\p{L}\s.\'-]+$/u', $nama)) {
    $error[] = 'Nama hanya boleh berisi huruf, spasi, titik, tanda hubung, dan apostrof.';
}

if ($email === '') {
    $error[] = 'Email wajib diisi.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error[] = 'Format email tidak valid.';
} elseif (mb_strlen($email) > 100) {
    $error[] = 'Email maksimal 100 karakter.';
}

if ($error) {
    set_old(['nama' => $nama, 'email' => $email]);
    set_flash('error', implode(' ', $error));
    redirect('pengguna/tambah.php');
}

// Simpan dengan prepared statement
try {
    $stmt = $koneksi->prepare("INSERT INTO pengguna (nama_pengguna, email) VALUES (?, ?)");
    $stmt->bind_param('ss', $nama, $email);
    $stmt->execute();
    $stmt->close();

    set_flash('success', 'Data pengguna berhasil ditambahkan.');
    redirect('index.php?page=pengguna');
} catch (mysqli_sql_exception $ex) {
    set_old(['nama' => $nama, 'email' => $email]);
    if ($ex->getCode() == 1062) {
        set_flash('error', 'Email sudah terdaftar. Gunakan email lain.');
    } else {
        set_flash('error', 'Terjadi kesalahan saat menyimpan data.');
    }
    redirect('pengguna/tambah.php');
}