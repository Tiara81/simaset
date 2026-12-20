<?php
require __DIR__ . '/../config/database.php';

$id = $_GET['id'] ?? '';
if (!ctype_digit((string)$id)) {
    set_flash('error', 'ID pengguna tidak valid.');
    redirect('index.php?page=pengguna');
}
$id = (int)$id;

// Ambil data pengguna berdasarkan ID
$stmt = $koneksi->prepare("SELECT id_pengguna, nama_pengguna, email FROM pengguna WHERE id_pengguna = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$data) {
    set_flash('error', 'Data pengguna tidak ditemukan.');
    redirect('index.php?page=pengguna');
}

$halaman = 'pengguna';
$judul   = 'Edit Pengguna';

include __DIR__ . '/../templates/header.php';
?>

<div class="card">
    <div class="card-body">
        <h4 class="mb-3">Edit Pengguna</h4>

        <form action="<?= BASE_URL ?>pengguna/update.php" method="post">
            <input type="hidden" name="id" value="<?= (int)$data['id_pengguna'] ?>">
            <div class="mb-3">
                <label for="nama" class="form-label">Nama</label>
                <input type="text" class="form-control input-nama" id="nama" name="nama" maxlength="100"
                       autocapitalize="words" value="<?= e(old('nama', $data['nama_pengguna'])) ?>" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" maxlength="100"
                       value="<?= e(old('email', $data['email'])) ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="<?= BASE_URL ?>index.php?page=pengguna" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>