<?php
include "../library/config.php";
include "../library/auth.php";
checkRole(['Admin', 'Kasir', 'Owner']);

$client = getClient();
$data = $client->get(['tabel'=>'transaksi','aksi'=>'tampil']);
?>

<?php include "sidebar.php"; ?>
<div class="content">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white">
            <h1 class="h4 mb-0">💰 Data Transaksi</h1>
        </div>
        <div class="card-body">
            
            <?php if (!isOwner()): ?>
            <a href="../proses/transaksi_proses.php?aksi=form_tambah" class="btn btn-primary mb-3">➕ Tambah Transaksi</a>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Motor</th>
                            <th>Pelanggan</th>
                            <th>Karyawan (Sales)</th> 
                            <th>Tanggal</th>
                            <th>Jumlah</th>
                            <th>Total Harga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($data)): ?>
                            <?php foreach($data as $row): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['id_transaksi']) ?></td>
                                <td><?= htmlspecialchars($row['nama_motor']) ?></td>
                                <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
                                <td><span class="badge bg-info text-dark"><?= htmlspecialchars($row['nama_karyawan']) ?></span></td>
                                <td><?= htmlspecialchars($row['tanggal_transaksi']) ?></td>
                                <td><?= htmlspecialchars($row['jumlah']) ?></td>
                                <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                                <td>
                                    <?php if (isOwner()): ?>
                                        <span class="badge bg-secondary">🔒 Read Only</span>
                                        
                                    <?php elseif (isKasir()): ?>
                                        <a href="../proses/transaksi_proses.php?aksi=form_ubah&id=<?= $row['id_transaksi'] ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
                                        
                                    <?php elseif (isAdmin()): ?>
                                        <a href="../proses/transaksi_proses.php?aksi=form_ubah&id=<?= $row['id_transaksi'] ?>" class="btn btn-warning btn-sm">✏️</a>
                                        <a href="../proses/transaksi_proses.php?aksi=hapus&id=<?= $row['id_transaksi'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')">🗑️</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="8" class="text-center">❌ Data transaksi tidak tersedia</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>