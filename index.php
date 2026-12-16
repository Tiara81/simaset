<?php
require __DIR__ . '/config/database.php';

$halaman = (($_GET['page'] ?? 'pengguna') === 'produk') ? 'produk' : 'pengguna';
$judul   = ucfirst($halaman);

include __DIR__ . '/templates/header.php';
?>

<!-- halaman pengguna -->
<?php if ($halaman === 'pengguna'): ?>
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
                                        <a href="<?= BASE_URL ?>pengguna/edit.php?id=<?= (int)$row['id_pengguna'] ?>"
                                            class="btn btn-sm btn-warning" title="Edit">
                                            <i class="bi bi-pencil-square"></i><span class="d-none d-md-inline ms-1">Edit</span>
                                        </a>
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
                                        <a href="<?= BASE_URL ?>pengguna/edit.php?id=<?= (int)$row['id_pengguna'] ?>"
                                            class="btn btn-sm btn-warning" title="Edit">
                                            <i class="bi bi-pencil-square"></i><span class="d-none d-md-inline ms-1">Edit</span>
                                        </a>
                                        <form action="<?= BASE_URL ?>pengguna/hapus.php" method="post"
                                            class="d-inline form-hapus" data-nama="<?= e($row['nama']) ?>">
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
<?php endif; ?>

<?php include __DIR__ . '/templates/footer.php'; ?>