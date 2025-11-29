<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Motor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/sidebar.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
    <?php
    include_once __DIR__ . "/../library/auth.php";
    checkLogin();
    ?>
    <div class="sidebar">
        <h2 class="h4 text-center">🏍️ MOTOR</h2>
        <div class="user-info">
            <p class="mb-1"><strong><?= getUserName() ?></strong></p>
            <p class="mb-0">
                <?php
                $role = getUserRole();
                $badge = ($role == 'Admin') ? 'danger' : (($role == 'Owner') ? 'warning' : 'primary');
                ?>
                <span class="badge bg-<?= $badge ?> text-dark"><?= $role ?></span>
            </p>
        </div>
        <nav class="nav flex-column">
            <a class="nav-link" href="index.php">🏠 Dashboard</a>

            <?php if (isAdmin() || isKasir() || isOwner()): ?>
                <a class="nav-link" href="motor.php">🚗 Data Motor</a>
                <a class="nav-link" href="pelanggan.php">👥 Data Pelanggan</a>
                <a class="nav-link" href="stok.php">📦 Data Stok</a>
                <a class="nav-link" href="transaksi.php">💰 Data Transaksi</a>
            <?php endif; ?>

            <?php if (isAdmin()): ?>
                <div class="menu-label mt-3 mb-1 text-muted small px-3">ADMIN AREA</div>
                <a class="nav-link" href="karyawan.php">👷 Data Karyawan</a>
                <a class="nav-link" href="user.php">👤 Data User</a>
            <?php endif; ?>

        </nav>
        <div class="p-3 mt-3">
            <a href="../proses/logout_proses.php" class="btn btn-danger w-100">🚪 Logout</a>
        </div>
    </div>