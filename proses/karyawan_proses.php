<?php
include "../library/config.php";
include "../library/auth.php";
checkRole(['Admin']); // Hanya Admin yang bisa akses

$client = getClient();

$aksi = $_GET['aksi'] ?? $_POST['aksi'] ?? '';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Form Karyawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/form-style.css">
</head>
<body class="bg-light">
<?php
// === TAMBAH DATA ===
if ($aksi === 'tambah' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $client->post([
        'tabel'          => 'karyawan',
        'aksi'           => 'tambah',
        'nama_karyawan'  => $_POST['nama_karyawan'],
        'jabatan'        => $_POST['jabatan'],
        'no_hp'          => $_POST['no_hp'],
        'status'         => $_POST['status']
    ]);
    header("Location: ../view/karyawan.php");
    exit;
}

// === UBAH DATA ===
elseif ($aksi === 'ubah' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $client->post([
        'tabel'          => 'karyawan',
        'aksi'           => 'ubah',
        'id_karyawan'    => $_POST['id_karyawan'],
        'nama_karyawan'  => $_POST['nama_karyawan'],
        'jabatan'        => $_POST['jabatan'],
        'no_hp'          => $_POST['no_hp'],
        'status'         => $_POST['status']
    ]);
    header("Location: ../view/karyawan.php");
    exit;
}

// === HAPUS DATA ===
elseif ($aksi === 'hapus' && isset($_GET['id'])) {
    // Security Check: Only Admin can delete
    if (!isAdmin()) {
        die("<div style='text-align:center; margin-top:50px;'><h2>❌ Akses Ditolak</h2><p>Hanya Admin yang dapat menghapus data.</p><a href='../view/karyawan.php'>← Kembali</a></div>");
    }
    $client->get([
        'tabel' => 'karyawan',
        'aksi'  => 'hapus',
        'id'    => $_GET['id']
    ]);
    header("Location: ../view/karyawan.php");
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
                    <h4 class="mb-0">👷 Tambah Data Karyawan</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <input type="hidden" name="aksi" value="tambah">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Karyawan</label>
                            <input type="text" name="nama_karyawan" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Jabatan</label>
                            <input type="text" name="jabatan" class="form-control" required placeholder="Contoh: Sales, Mekanik, Admin">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">No HP</label>
                            <input type="text" name="no_hp" class="form-control" required placeholder="Contoh: 081234567890">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="">-- Pilih Status --</option>
                                <option value="Aktif">Aktif</option>
                                <option value="Cuti">Cuti</option>
                            </select>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">💾 Simpan</button>
                            <a href="../view/karyawan.php" class="btn btn-secondary">↩️ Kembali</a>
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
        'tabel' => 'karyawan',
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
                    <h4 class="mb-0">✏️ Ubah Data Karyawan</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <input type="hidden" name="aksi" value="ubah">
                        <input type="hidden" name="id_karyawan" value="<?= $row['id_karyawan'] ?>">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Karyawan</label>
                            <input type="text" name="nama_karyawan" value="<?= htmlspecialchars($row['nama_karyawan']) ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Jabatan</label>
                            <input type="text" name="jabatan" value="<?= htmlspecialchars($row['jabatan']) ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">No HP</label>
                            <input type="text" name="no_hp" value="<?= htmlspecialchars($row['no_hp']) ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="">-- Pilih Status --</option>
                                <option value="Aktif" <?= $row['status'] == 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                                <option value="Cuti" <?= $row['status'] == 'Cuti' ? 'selected' : '' ?>>Cuti</option>
                            </select>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-warning">💾 Update</button>
                            <a href="../view/karyawan.php" class="btn btn-secondary">↩️ Kembali</a>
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
