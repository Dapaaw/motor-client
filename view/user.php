<?php
include "../library/config.php";
include "../library/auth.php";
checkLogin();

if (!isAdmin()) {
    die("<div style='text-align:center; margin-top:50px; font-family:Arial;'><h2>❌ Akses Ditolak</h2><p>Hanya Admin yang dapat mengakses halaman User Management.</p><a href='index.php'>← Kembali ke Dashboard</a></div>");
}

if (function_exists('checkRole')) {
    checkRole(['Admin']);
}

$client = getClient();

$data = $client->get(['tabel' => 'user', 'aksi' => 'tampil']);
?>

<?php include "sidebar.php"; ?>
<div class="content">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white">
            <h1 class="h4 mb-0">🔐 Data User System</h1>
        </div>
        <div class="card-body">
            <?php if (isAdmin()): ?>
                <a href="../proses/user_proses.php?aksi=form_tambah" class="btn btn-primary mb-3">➕ Tambah User</a>
            <?php endif; ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Nama Lengkap</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($data) && is_array($data)): ?>
                            <?php foreach ($data as $row): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['id_user']) ?></td>
                                    <td><strong><?= htmlspecialchars($row['username']) ?></strong></td>
                                    <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                                    <td>
                                        <?php
                                        $badgeColor = 'secondary';
                                        if ($row['role'] == 'Admin')
                                            $badgeColor = 'danger';
                                        if ($row['role'] == 'Kasir')
                                            $badgeColor = 'primary';
                                        if ($row['role'] == 'Owner')
                                            $badgeColor = 'warning';
                                        ?>
                                        <span class="badge bg-<?= $badgeColor ?>"><?= htmlspecialchars($row['role']) ?></span>
                                    </td>
                                    <td>
                                        <?php if ($row['status'] == 'Aktif'): ?>
                                            <span class="badge bg-success">Aktif</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Nonaktif</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (isAdmin()): ?>
                                            <a href="../proses/user_proses.php?aksi=form_ubah&id=<?= $row['id_user'] ?>"
                                                class="btn btn-warning btn-sm">✏️</a>
                                            <?php $currentUser = $_SESSION['user']['username'] ?? $_SESSION['username']; ?>

                                            <?php if ($row['username'] !== $currentUser): ?>
                                                <a href="../proses/user_proses.php?aksi=hapus&id=<?= $row['id_user'] ?>"
                                                    class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Yakin hapus user ini?')">🗑️</a>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">❌ Belum ada data user</td>
                            </tr>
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