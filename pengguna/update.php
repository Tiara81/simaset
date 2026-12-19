<?php
require __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php?page=pengguna');
}

$id    = $_POST['id'] ?? '';
$nama  = kapital_nama($_POST['nama'] ?? '');
$email = trim($_POST['email'] ?? '');

if (!ctype_digit((string)$id)) {
    set_flash('error', 'ID pengguna tidak valid.');
    redirect('index.php?page=pengguna');
}
$id = (int)$id;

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
    redirect('pengguna/edit.php?id=' . $id);
}

try {
    // Pastikan data ada
    $cek = $koneksi->prepare("SELECT id_pengguna FROM pengguna WHERE id_pengguna = ?");
    $cek->bind_param('i', $id);
    $cek->execute();
    $ada = $cek->get_result()->num_rows > 0;
    $cek->close();

    if (!$ada) {
        set_flash('error', 'Data pengguna tidak ditemukan.');
        redirect('index.php?page=pengguna');
    }

    $stmt = $koneksi->prepare("UPDATE pengguna SET nama_pengguna = ?, email = ? WHERE id_pengguna = ?");
    $stmt->bind_param('ssi', $nama, $email, $id);
    $stmt->execute();
    $stmt->close();

    set_flash('success', 'Data pengguna berhasil diperbarui.');
    redirect('index.php?page=pengguna');
} catch (mysqli_sql_exception $ex) {
    set_old(['nama' => $nama, 'email' => $email]);
    if ($ex->getCode() == 1062) {
        set_flash('error', 'Email sudah digunakan pengguna lain.');
    } else {
        set_flash('error', 'Terjadi kesalahan saat memperbarui data.');
    }
    redirect('pengguna/edit.php?id=' . $id);
}