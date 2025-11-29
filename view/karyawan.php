<?php
include "../library/config.php";
include "../library/auth.php";
checkLogin();

// Security Check: Only Admin can access Employee Management
if (!isAdmin()) {
    die("<div style='text-align:center; margin-top:50px; font-family:Arial;'><h2>❌ Akses Ditolak</h2><p>Hanya Admin yang dapat mengakses halaman Karyawan Management.</p><a href='index.php'>← Kembali ke Dashboard</a></div>");
}

if (function_exists('checkRole')) {
    checkRole(['Admin']);
}

$client = getClient();

$data = $client->get(['tabel'=>'karyawan', 'aksi'=>'tampil']);
?>

<?php include "sidebar.php"; ?>
<div class="content">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white">
            <h1 class="h4 mb-0">👥 Data Karyawan</h1>
        </div>
        <div class="card-body">
            <?php if (isAdmin()): ?>
            <a href="../proses/karyawan_proses.php?aksi=form_tambah" class="btn btn-primary mb-3">➕ Tambah Karyawan</a>
            <?php endif; ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Jabatan</th>
                            <th>No HP</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($data) && is_array($data)): ?>
                            <?php foreach($data as $row): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['id_karyawan']) ?></td>
                                <td><?= htmlspecialchars($row['nama_karyawan']) ?></td>
                                <td><span class="badge bg-secondary"><?= htmlspecialchars($row['jabatan']) ?></span></td>
                                <td><?= htmlspecialchars($row['no_hp']) ?></td>
                                <td>
                                    <?php if($row['status'] == 'Aktif'): ?>
                                        <span class="badge bg-success">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Cuti</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (isAdmin()): ?>
                                        <a href="../proses/karyawan_proses.php?aksi=form_ubah&id=<?= $row['id_karyawan'] ?>" class="btn btn-warning btn-sm">✏️</a>
                                        <a href="../proses/karyawan_proses.php?aksi=hapus&id=<?= $row['id_karyawan'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus karyawan ini?')">🗑️</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="6" class="text-center">❌ Belum ada data karyawan</td></tr>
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