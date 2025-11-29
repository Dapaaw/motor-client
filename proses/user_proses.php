<?php
include "../library/config.php";
include "../library/auth.php";
checkRole(['Admin']); // Hanya Admin yang bisa menambah user

$client = getClient();

$aksi = $_GET['aksi'] ?? $_POST['aksi'] ?? '';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Form User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/form-style.css">
</head>
<body class="bg-light">
<?php
// === TAMBAH DATA USER ===
if ($aksi === 'tambah' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    // Hash password sebelum disimpan
    $password_hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    $client->post([
        'tabel'         => 'user',
        'aksi'          => 'tambah',
        'username'      => $_POST['username'],
        'password'      => $password_hash,
        'nama_lengkap'  => $_POST['nama_lengkap'],
        'role'          => $_POST['role'],
        'status'        => $_POST['status']
    ]);
    header("Location: ../view/user.php");
    exit;
}

// === UBAH DATA USER ===
elseif ($aksi === 'ubah' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'tabel'         => 'user',
        'aksi'          => 'ubah',
        'id_user'       => $_POST['id_user'],
        'username'      => $_POST['username'],
        'nama_lengkap'  => $_POST['nama_lengkap'],
        'role'          => $_POST['role'],
        'status'        => $_POST['status']
    ];
    
    // Hanya hash password jika user mengisi password baru
    if (!empty($_POST['password'])) {
        $data['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);
    }
    
    $client->post($data);
    header("Location: ../view/user.php");
    exit;
}

// === HAPUS DATA USER ===
elseif ($aksi === 'hapus' && isset($_GET['id'])) {
    // Security Check: Only Admin can delete
    if (!isAdmin()) {
        die("<div style='text-align:center; margin-top:50px;'><h2>❌ Akses Ditolak</h2><p>Hanya Admin yang dapat menghapus data.</p><a href='../view/user.php'>← Kembali</a></div>");
    }
    $client->get([
        'tabel' => 'user',
        'aksi'  => 'hapus',
        'id'    => $_GET['id']
    ]);
    header("Location: ../view/user.php");
    exit;
}

// === FORM TAMBAH DATA ===
elseif ($aksi === 'form_tambah') {
?>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">👤 Tambah User Baru</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <input type="hidden" name="aksi" value="tambah">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Username</label>
                            <input type="text" name="username" class="form-control" required placeholder="Masukkan username">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Password</label>
                            <input type="password" name="password" class="form-control" required placeholder="Masukkan password">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control" required placeholder="Masukkan nama lengkap">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Role</label>
                            <select name="role" class="form-select" required>
                                <option value="">-- Pilih Role --</option>
                                <option value="Admin">Admin</option>
                                <option value="Kasir">Kasir</option>
                                <option value="Owner">Owner</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="">-- Pilih Status --</option>
                                <option value="Aktif">Aktif</option>
                                <option value="Nonaktif">Nonaktif</option>
                            </select>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">💾 Simpan</button>
                            <a href="../view/user.php" class="btn btn-secondary">↩️ Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
}

// === FORM UBAH DATA ===
elseif ($aksi === 'form_ubah' && isset($_GET['id'])) {
    $result = $client->get([
        'tabel' => 'user',
        'aksi'  => 'ambil',
        'id'    => $_GET['id']
    ]);
    $row = $result['data'];
?>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0">✏️ Ubah Data User</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <input type="hidden" name="aksi" value="ubah">
                        <input type="hidden" name="id_user" value="<?= $row['id_user'] ?>">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Username</label>
                            <input type="text" name="username" value="<?= htmlspecialchars($row['username']) ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Password Baru</label>
                            <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah password">
                            <div class="form-text text-muted">
                                * Kosongkan jika tidak ingin mengubah password
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" value="<?= htmlspecialchars($row['nama_lengkap']) ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Role</label>
                            <select name="role" class="form-select" required>
                                <option value="">-- Pilih Role --</option>
                                <option value="Admin" <?= $row['role'] == 'Admin' ? 'selected' : '' ?>>Admin</option>
                                <option value="Kasir" <?= $row['role'] == 'Kasir' ? 'selected' : '' ?>>Kasir</option>
                                <option value="Owner" <?= $row['role'] == 'Owner' ? 'selected' : '' ?>>Owner</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="">-- Pilih Status --</option>
                                <option value="Aktif" <?= $row['status'] == 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                                <option value="Nonaktif" <?= $row['status'] == 'Nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                            </select>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-warning">💾 Update</button>
                            <a href="../view/user.php" class="btn btn-secondary">↩️ Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
}
?>
</body>
</html>
