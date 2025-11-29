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
    <title>Form Stok</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/form-style.css">
</head>
<body class="bg-light">
<?php
// === TAMBAH DATA ===
// Security Check: Owner is Read Only
if (($aksi === 'tambah' || $aksi === 'ubah' || $aksi === 'form_tambah' || $aksi === 'form_ubah') && isOwner()) {
    die("<div style='text-align:center; margin-top:50px;'><h2>👁️ Owner - Read Only</h2><p>Owner hanya dapat melihat data, tidak dapat menambah atau mengubah.</p><a href='../view/stok.php'>← Kembali</a></div>");
}

if ($aksi === 'tambah' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $client->post([
        'tabel'         => 'stok',
        'aksi'          => 'tambah',
        'id_motor'      => $_POST['id_motor'],
        'jumlah'        => $_POST['jumlah'],
        'tanggal_masuk' => $_POST['tanggal_masuk'],
        'keterangan'    => $_POST['keterangan']
    ]);
    header("Location: ../view/stok.php");
    exit;
}

// === UBAH DATA ===
elseif ($aksi === 'ubah' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $client->post([
        'tabel'         => 'stok',
        'aksi'          => 'ubah',
        'id_stok'       => $_POST['id_stok'],
        'id_motor'      => $_POST['id_motor'],
        'jumlah'        => $_POST['jumlah'],
        'tanggal_masuk' => $_POST['tanggal_masuk'],
        'keterangan'    => $_POST['keterangan']
    ]);
    header("Location: ../view/stok.php");
    exit;
}

// === HAPUS DATA ===
elseif ($aksi === 'hapus' && isset($_GET['id'])) {
    // Security Check: Only Admin can delete
    if (!isAdmin()) {
        die("<div style='text-align:center; margin-top:50px;'><h2>❌ Akses Ditolak</h2><p>Hanya Admin yang dapat menghapus data.</p><a href='../view/stok.php'>← Kembali</a></div>");
    }
    $client->get([
        'tabel' => 'stok',
        'aksi'  => 'hapus',
        'id'    => $_GET['id']
    ]);
    header("Location: ../view/stok.php");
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
                    <h4 class="mb-0">📦 Tambah Data Stok</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="stok_proses.php?aksi=tambah">
                        <div class="mb-3">
                            <label class="form-label fw-bold">ID Motor</label>
                            <input type="text" name="id_motor" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Jumlah</label>
                            <input type="number" name="jumlah" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Tanggal Masuk</label>
                            <input type="date" name="tanggal_masuk" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Keterangan</label>
                            <input type="text" name="keterangan" class="form-control">
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">💾 Simpan</button>
                            <a href="../view/stok.php" class="btn btn-secondary">↩️ Kembali</a>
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
    $data = $client->get(['tabel'=>'stok','aksi'=>'detail','id'=>$_GET['id']]);
    if ($data) {
?>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0">✏️ Ubah Data Stok</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="stok_proses.php?aksi=ubah">
                        <input type="hidden" name="id_stok" value="<?= htmlspecialchars($data['id_stok']) ?>">
                        <div class="mb-3">
                            <label class="form-label fw-bold">ID Motor</label>
                            <input type="text" name="id_motor" value="<?= htmlspecialchars($data['id_motor']) ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Jumlah</label>
                            <input type="number" name="jumlah" value="<?= htmlspecialchars($data['jumlah']) ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Tanggal Masuk</label>
                            <input type="date" name="tanggal_masuk" value="<?= htmlspecialchars($data['tanggal_masuk']) ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Keterangan</label>
                            <input type="text" name="keterangan" value="<?= htmlspecialchars($data['keterangan']) ?>" class="form-control">
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-warning">💾 Update</button>
                            <a href="../view/stok.php" class="btn btn-secondary">↩️ Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
    } else {
        echo "<div class='form-container'><p>❌ Data stok tidak ditemukan.</p></div>";
    }
}
?>
</body>
</html>
