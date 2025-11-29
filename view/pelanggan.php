<?php
include "../library/config.php";
include "../library/auth.php";
checkRole(['Admin', 'Kasir', 'Owner']);

$client = getClient();
$data = $client->get(['tabel'=>'pelanggan','aksi'=>'tampil']);
?>

<?php include "sidebar.php"; ?>
<div class="content">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white">
            <h1 class="h4 mb-0">👥 Data Pelanggan</h1>
        </div>
        <div class="card-body">
            <?php if (!isOwner()): ?>
            <a href="../proses/pelanggan_proses.php?aksi=form_tambah" class="btn btn-primary mb-3">➕ Tambah Pelanggan</a>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>No HP</th>
                            <th>Alamat</th>
                            <th>Email</th>
                            <th>NIK</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($data as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id_pelanggan']) ?></td>
                            <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
                            <td><?= htmlspecialchars($row['no_hp']) ?></td>
                            <td><?= htmlspecialchars($row['alamat']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= htmlspecialchars($row['nik']) ?></td>
                            <td>
                                <?php if (isOwner()): ?>
                                    <span class="badge bg-secondary">🔒 Read Only</span>
                                <?php elseif (isKasir()): ?>
                                    <a href="../proses/pelanggan_proses.php?aksi=form_ubah&id=<?= $row['id_pelanggan'] ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
                                <?php elseif (isAdmin()): ?>
                                    <a href="../proses/pelanggan_proses.php?aksi=form_ubah&id=<?= $row['id_pelanggan'] ?>" class="btn btn-warning btn-sm">✏️</a>
                                    <a href="../proses/pelanggan_proses.php?aksi=hapus&id=<?= $row['id_pelanggan'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')">🗑️</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
