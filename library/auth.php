<?php
// File untuk cek autentikasi
session_start();

function checkLogin() {
    if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
        header("Location: login.php");
        exit;
    }
}

function checkRole($allowedRoles = []) {
    checkLogin();
    
    if (!empty($allowedRoles) && !in_array($_SESSION['role'], $allowedRoles)) {
        die("Akses ditolak! Anda tidak memiliki izin untuk mengakses halaman ini.");
    }
}

function getUserRole() {
    return $_SESSION['role'] ?? '';
}

function getUserName() {
    return $_SESSION['nama_lengkap'] ?? '';
}

function isAdmin() {
    return getUserRole() === 'Admin';
}

function isKasir() {
    return getUserRole() === 'Kasir';
}

function isOwner() {
    return getUserRole() === 'Owner';
}
