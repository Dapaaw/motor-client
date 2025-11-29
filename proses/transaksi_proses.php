<?php
include "../library/config.php";
include "../library/auth.php";
checkLogin();

$client = getClient();
$aksi = $_GET['aksi'] ?? $_POST['aksi'] ?? '';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Form Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/form-style.css">
</head>
<body class="bg-light">
<?php
// Security Check: Owner is Read Only
if (($aksi === 'tambah' || $aksi === 'ubah' || $aksi === 'form_tambah' || $aksi === 'form_ubah') && isOwner()) {
    die("<div style='text-align:center; margin-top:50px;'><h2>👁️ Owner - Read Only</h2><p>Owner hanya dapat melihat data, tidak dapat menambah atau mengubah.</p><a href='../view/transaksi.php'>← Kembali</a></div>");
}

// === PROSES SIMPAN & UPDATE (TIDAK BERUBAH) ===
if ($aksi === 'tambah' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $client->post([
        'tabel' => 'transaksi', 'aksi' => 'tambah',
        'id_motor' => $_POST['id_motor'],
        'id_pelanggan' => $_POST['id_pelanggan'],
        'id_karyawan' => $_POST['id_karyawan'], // Kirim ID Karyawan
        'tanggal_transaksi' => $_POST['tanggal_transaksi'],
        'jumlah' => $_POST['jumlah'],
        'total_harga' => $_POST['total_harga']
    ]);
    header("Location: ../view/transaksi.php");
    exit;
}
elseif ($aksi === 'ubah' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $client->post([
        'tabel' => 'transaksi', 'aksi' => 'ubah',
        'id_transaksi' => $_POST['id_transaksi'],
        'id_motor' => $_POST['id_motor'],
        'id_pelanggan' => $_POST['id_pelanggan'],
        'id_karyawan' => $_POST['id_karyawan'], // Kirim ID Karyawan
        'tanggal_transaksi' => $_POST['tanggal_transaksi'],
        'jumlah' => $_POST['jumlah'],
        'total_harga' => $_POST['total_harga']
    ]);
    header("Location: ../view/transaksi.php");
    exit;
}
elseif ($aksi === 'hapus' && isset($_GET['id'])) {
    // Security Check: Only Admin can delete
    if (!isAdmin()) {
        die("<div style='text-align:center; margin-top:50px;'><h2>❌ Akses Ditolak</h2><p>Hanya Admin yang dapat menghapus data.</p><a href='../view/transaksi.php'>← Kembali</a></div>");
    }
    $client->get(['tabel' => 'transaksi', 'aksi'  => 'hapus', 'id' => $_GET['id']]);
    header("Location: ../view/transaksi.php");
    exit;
}

// === FORM TAMBAH ===
elseif ($aksi === 'form_tambah') {
    // Ambil data untuk dropdown (Langsung array, tanpa ['data'])
    $dataKaryawan = $client->get(['tabel'=>'karyawan','aksi'=>'tampil']) ?? [];
    $dataMotor = $client->get(['tabel'=>'motor','aksi'=>'tampil']) ?? [];
    $dataPelanggan = $client->get(['tabel'=>'pelanggan','aksi'=>'tampil']) ?? [];
?>
<div class="container mt-5">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white"><h4>💰 Tambah Data Transaksi</h4></div>
        <div class="card-body">
            <form method="POST" action="transaksi_proses.php?aksi=tambah">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Motor</label>
                        <select name="id_motor" class="form-select" required>
                            <option value="">-- Pilih Motor --</option>
                            <?php foreach($dataMotor as $motor): ?>
                                <option value="<?= $motor['id_motor'] ?>">
                                    <?= htmlspecialchars($motor['nama_motor'] ?? $motor['merek']) ?> - Rp <?= number_format($motor['harga']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Pelanggan</label>
                        <select name="id_pelanggan" class="form-select" required>
                            <option value="">-- Pilih Pelanggan --</option>
                            <?php foreach($dataPelanggan as $p): ?>
                                <option value="<?= $p['id_pelanggan'] ?>"><?= htmlspecialchars($p['nama_pelanggan']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Karyawan Sales</label>
                        <select name="id_karyawan" class="form-select" required>
                            <option value="">-- Pilih Karyawan --</option>
                            <?php foreach($dataKaryawan as $k): 
                                if($k['status'] == 'Aktif'): ?>
                                <option value="<?= $k['id_karyawan'] ?>">
                                    <?= htmlspecialchars($k['nama_karyawan']) ?> (<?= $k['jabatan'] ?>)
                                </option>
                            <?php endif; endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Tanggal</label>
                        <input type="date" name="tanggal_transaksi" value="<?= date('Y-m-d') ?>" class="form-control" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Jumlah</label>
                        <input type="number" name="jumlah" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Total Harga</label>
                        <input type="number" name="total_harga" class="form-control" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">💾 Simpan</button>
                <a href="../view/transaksi.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<?php
}

// === FORM UBAH ===
elseif ($aksi === 'form_ubah' && isset($_GET['id'])) {
    $data = $client->get(['tabel'=>'transaksi','aksi'=>'ambil','id'=>$_GET['id']]);
    
    // Ambil data dropdown
    $dataKaryawan = $client->get(['tabel'=>'karyawan','aksi'=>'tampil']) ?? [];
    $dataMotor = $client->get(['tabel'=>'motor','aksi'=>'tampil']) ?? [];
    $dataPelanggan = $client->get(['tabel'=>'pelanggan','aksi'=>'tampil']) ?? [];

    if ($data) {
?>
<div class="container mt-5">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-warning"><h4>✏️ Ubah Data Transaksi</h4></div>
        <div class="card-body">
            <form method="POST" action="transaksi_proses.php?aksi=ubah">
                <input type="hidden" name="id_transaksi" value="<?= $data['id_transaksi'] ?>">
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Motor</label>
                        <select name="id_motor" class="form-select" required>
                            <?php foreach($dataMotor as $motor): ?>
                                <option value="<?= $motor['id_motor'] ?>" <?= ($data['id_motor'] == $motor['id_motor']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($motor['nama_motor'] ?? $motor['merek']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Pelanggan</label>
                        <select name="id_pelanggan" class="form-select" required>
                            <?php foreach($dataPelanggan as $p): ?>
                                <option value="<?= $p['id_pelanggan'] ?>" <?= ($data['id_pelanggan'] == $p['id_pelanggan']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($p['nama_pelanggan']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Karyawan Sales</label>
                        <select name="id_karyawan" class="form-select" required>
                            <?php foreach($dataKaryawan as $k): 
                                if($k['status'] == 'Aktif'): ?>
                                <option value="<?= $k['id_karyawan'] ?>" <?= ($data['id_karyawan'] == $k['id_karyawan']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($k['nama_karyawan']) ?>
                                </option>
                            <?php endif; endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Tanggal</label>
                        <input type="date" name="tanggal_transaksi" value="<?= $data['tanggal_transaksi'] ?>" class="form-control" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Jumlah</label>
                        <input type="number" name="jumlah" value="<?= $data['jumlah'] ?>" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Total Harga</label>
                        <input type="number" name="total_harga" value="<?= $data['total_harga'] ?>" class="form-control" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-warning">💾 Update</button>
                <a href="../view/transaksi.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
<?php
    } else {
        echo "Data tidak ditemukan";
    }
}
?>
</body>
</html>