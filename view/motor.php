<?php
include "../library/config.php";
include "../library/auth.php";
checkRole(['Admin', 'Kasir', 'Owner']);

$client = getClient();
$data = $client->get(['tabel'=>'motor','aksi'=>'tampil']);
?>

<?php include "sidebar.php"; ?>
<div class="content">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white">
            <h1 class="h4 mb-0">🚗 Data Motor</h1>
        </div>
        <div class="card-body">
            <?php if (!isOwner()): ?>
            <a href="../proses/motor_proses.php?aksi=form_tambah" class="btn btn-primary mb-3">➕ Tambah Motor</a>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Motor</th>
                            <th>Merk</th>
                            <th>Tipe</th>
                            <th>Harga</th>
                            <th>Tahun</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($data as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id_motor']) ?></td>
                            <td><?= htmlspecialchars($row['nama_motor']) ?></td>
                            <td><?= htmlspecialchars($row['merk']) ?></td>
                            <td><?= htmlspecialchars($row['tipe']) ?></td>
                            <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                            <td><?= htmlspecialchars($row['tahun']) ?></td>
                            <td>
                                <?php if (isOwner()): ?>
                                    <span class="badge bg-secondary">🔒 Read Only</span>
                                <?php elseif (isKasir()): ?>
                                    <a href="../proses/motor_proses.php?aksi=form_ubah&id=<?= $row['id_motor'] ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
                                <?php elseif (isAdmin()): ?>
                                    <a href="../proses/motor_proses.php?aksi=form_ubah&id=<?= $row['id_motor'] ?>" class="btn btn-warning btn-sm">✏️</a>
                                    <a href="../proses/motor_proses.php?aksi=hapus&id=<?= $row['id_motor'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')">🗑️</a>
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
