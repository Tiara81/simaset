<?php
require __DIR__ . '/config/database.php';

// Halaman yang diizinkan; default = dashboard
$daftar_halaman = ['dashboard', 'pengguna', 'produk'];
$halaman = $_GET['page'] ?? 'dashboard';
if (!in_array($halaman, $daftar_halaman, true)) {
    $halaman = 'dashboard';
}
$judul = ucfirst($halaman);

include __DIR__ . '/templates/header.php';
?>

<!-- halaman pengguna -->
<?php if ($halaman === 'dashboard'): ?>
    <?php
    $total_pengguna = (int)$koneksi->query("SELECT COUNT(*) AS total FROM pengguna")->fetch_assoc()['total'];
    $total_produk   = (int)$koneksi->query("SELECT COUNT(*) AS total FROM produk")->fetch_assoc()['total'];
    ?>
    <h4 class="mb-3">Dashboard</h4>

    <div class="row g-3">
        <div class="col-12 col-md-6">
            <a href="<?= BASE_URL ?>index.php?page=pengguna" class="card card-dashboard">
                <div class="card-body d-flex align-items-center gap-3 p-4">
                    <div class="ikon-box bg-primary-subtle text-primary">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div>
                        <div class="label">Pengguna</div>
                        <div class="angka"><?= $total_pengguna ?></div>
                    </div>
                    <i class="bi bi-chevron-right ms-auto text-muted"></i>
                </div>
            </a>
        </div>

        <div class="col-12 col-md-6">
            <a href="<?= BASE_URL ?>index.php?page=produk" class="card card-dashboard">
                <div class="card-body d-flex align-items-center gap-3 p-4">
                    <div class="ikon-box bg-success-subtle text-success">
                        <i class="bi bi-bag-fill"></i>
                    </div>
                    <div>
                        <div class="label">Produk</div>
                        <div class="angka"><?= $total_produk ?></div>
                    </div>
                    <i class="bi bi-chevron-right ms-auto text-muted"></i>
                </div>
            </a>
        </div>
    </div>

<!-- Halaman Pengguna -->
<?php elseif ($halaman === 'pengguna'): ?>
    <?php
    $hasil = $koneksi->query("SELECT id_pengguna, nama_pengguna, email FROM pengguna ORDER BY id_pengguna DESC");
    ?>
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0">Data Pengguna</h4>
                <a href="<?= BASE_URL ?>pengguna/tambah.php" class="btn btn-primary"
                    title="Tambah Pengguna" aria-label="Tambah Pengguna">
                    <i class="bi bi-plus-lg"></i>
                    <span class="d-none d-sm-inline ms-1">Tambah Pengguna</span>
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width:60px">No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th style="width:180px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($hasil->num_rows === 0): ?>
                            <tr><td colspan="4" class="text-center text-muted">Tidak ada data...</td></tr>
                        <?php else: ?>
                            <?php $no = 1; while ($row = $hasil->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= e($row['nama_pengguna']) ?></td>
                                    <td><?= e($row['email']) ?></td>
                                    <td class="aksi-btn">
                                        <!-- tombol edit -->
                                        <a href="<?= BASE_URL ?>pengguna/edit.php?id=<?= (int)$row['id_pengguna'] ?>"
                                            class="btn btn-sm btn-warning" title="Edit">
                                            <i class="bi bi-pencil-square"></i><span class="d-none d-md-inline ms-1">Edit</span>
                                        </a>
                                        <!-- tombol hapus -->
                                        <form action="<?= BASE_URL ?>pengguna/hapus.php" method="post"
                                            class="d-inline form-hapus" data-nama="<?= e($row['nama_pengguna']) ?>">
                                            <input type="hidden" name="id" value="<?= (int)$row['id_pengguna'] ?>">
                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                                <i class="bi bi-trash-fill"></i><span class="d-none d-md-inline ms-1">Hapus</span>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>


<!-- Halaman produk -->
<?php else: ?>
    <?php
    $hasil = $koneksi->query("SELECT id_produk, nama_produk, harga, stok FROM produk ORDER BY id_produk DESC");
    ?>
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0">Data Produk</h4>
                <a href="<?= BASE_URL ?>produk/tambah.php" class="btn btn-primary"
                    title="Tambah Produk" aria-label="Tambah Produk">
                    <i class="bi bi-plus-lg"></i>
                    <span class="d-none d-sm-inline ms-1">Tambah Produk</span>
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width:60px">No</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th style="width:180px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($hasil->num_rows === 0): ?>
                            <tr><td colspan="5" class="text-center text-muted">Tidak ada data...</td></tr>
                        <?php else: ?>
                            <?php $no = 1; while ($row = $hasil->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= e($row['nama_produk']) ?></td>
                                    <td>Rp <?= number_format((int)$row['harga'], 0, ',', '.') ?></td>
                                    <td><?= (int)$row['stok'] ?></td>
                                    <td class="aksi-btn">
                                        <a href="<?= BASE_URL ?>produk/edit.php?id=<?= (int)$row['id_produk'] ?>"
                                            class="btn btn-sm btn-warning" title="Edit">
                                            <i class="bi bi-pencil-square"></i><span class="d-none d-md-inline ms-1">Edit</span>
                                        </a>
                                        <form action="<?= BASE_URL ?>produk/hapus.php" method="post"
                                            class="d-inline form-hapus" data-nama="<?= e($row['nama_produk']) ?>">
                                            <input type="hidden" name="id" value="<?= (int)$row['id_produk'] ?>">
                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                            <i class="bi bi-trash-fill"></i><span class="d-none d-md-inline ms-1">Hapus</span>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/templates/footer.php'; ?>