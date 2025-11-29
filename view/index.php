<?php
include "../library/auth.php";
checkLogin();
?>
<?php include "sidebar.php"; ?>
<div class="content">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white">
            <h1 class="h4 mb-0">Sistem Manajemen Stok & Penjualan Motor</h1>
        </div>
        <div class="card-body">
            <h2 class="h5">Selamat Datang</h2>
            <p class="mb-0">Aplikasi ini digunakan untuk mengelola data motor, pelanggan, stok, dan transaksi penjualan.</p>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
