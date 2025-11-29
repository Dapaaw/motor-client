<?php
include "../library/config.php";
include "../library/auth.php";
checkRole(['Admin', 'Kasir']);

$client = getClient();

$aksi = $_GET['aksi'] ?? $_POST['aksi'] ?? '';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Form Pelanggan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/form-style.css">
</head>
<body class="bg-light">
<?php
// === TAMBAH DATA ===
// Security Check: Owner is Read Only
if (($aksi === 'tambah' || $aksi === 'ubah' || $aksi === 'form_tambah' || $aksi === 'form_ubah') && isOwner()) {
    die("<div style='text-align:center; margin-top:50px;'><h2>👁️ Owner - Read Only</h2><p>Owner hanya dapat melihat data, tidak dapat menambah atau mengubah.</p><a href='../view/pelanggan.php'>← Kembali</a></div>");
}

if ($aksi === 'tambah' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $client->post([
        'tabel'          => 'pelanggan',
        'aksi'           => 'tambah',
        'nama_pelanggan' => $_POST['nama_pelanggan'],
        'no_hp'          => $_POST['no_hp'],
        'alamat'         => $_POST['alamat'],
        'email'          => $_POST['email'],
        'nik'            => $_POST['nik']
    ]);
    header("Location: ../view/pelanggan.php");
    exit;
}

// === UBAH DATA ===
elseif ($aksi === 'ubah' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $client->post([
        'tabel'          => 'pelanggan',
        'aksi'           => 'ubah',
        'id_pelanggan'   => $_POST['id_pelanggan'],
        'nama_pelanggan' => $_POST['nama_pelanggan'],
        'no_hp'          => $_POST['no_hp'],
        'alamat'         => $_POST['alamat'],
        'email'          => $_POST['email'],
        'nik'            => $_POST['nik']
    ]);
    header("Location: ../view/pelanggan.php");
    exit;
}

// === HAPUS DATA ===
elseif ($aksi === 'hapus' && isset($_GET['id'])) {
    // Security Check: Only Admin can delete
    if (!isAdmin()) {
        die("<div style='text-align:center; margin-top:50px;'><h2>❌ Akses Ditolak</h2><p>Hanya Admin yang dapat menghapus data.</p><a href='../view/pelanggan.php'>← Kembali</a></div>");
    }
    $client->get([
        'tabel' => 'pelanggan',
        'aksi'  => 'hapus',
        'id'    => $_GET['id']
    ]);
    header("Location: ../view/pelanggan.php");
    exit;
}

// === FORM TAMBAH ===
elseif ($aksi === 'form_tambah') {
?>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">👥 Tambah Data Pelanggan</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="pelanggan_proses.php?aksi=tambah">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama</label>
                            <input type="text" name="nama_pelanggan" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">No HP</label>
                            <input type="text" name="no_hp" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Alamat</label>
                            <textarea name="alamat" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">NIK</label>
                            <input type="text" name="nik" class="form-control" required>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">💾 Simpan</button>
                            <a href="../view/pelanggan.php" class="btn btn-secondary">↩️ Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
}

// === FORM UBAH ===
elseif ($aksi === 'form_ubah' && isset($_GET['id'])) {
    $data = $client->get(['tabel'=>'pelanggan','aksi'=>'detail','id'=>$_GET['id']]);
    if ($data) {
?>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0">✏️ Ubah Data Pelanggan</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="pelanggan_proses.php?aksi=ubah">
                        <input type="hidden" name="id_pelanggan" value="<?= htmlspecialchars($data['id_pelanggan']) ?>">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama</label>
                            <input type="text" name="nama_pelanggan" value="<?= htmlspecialchars($data['nama_pelanggan']) ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">No HP</label>
                            <input type="text" name="no_hp" value="<?= htmlspecialchars($data['no_hp']) ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Alamat</label>
                            <textarea name="alamat" class="form-control" rows="3" required><?= htmlspecialchars($data['alamat']) ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Email</label>
                            <input type="email" name="email" value="<?= htmlspecialchars($data['email']) ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">NIK</label>
                            <input type="text" name="nik" value="<?= htmlspecialchars($data['nik']) ?>" class="form-control" required>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-warning">💾 Update</button>
                            <a href="../view/pelanggan.php" class="btn btn-secondary">↩️ Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
    } else {
        echo "<div class='form-container'><p>❌ Data pelanggan tidak ditemukan.</p></div>";
    }
}
?>
</body>
</html>
