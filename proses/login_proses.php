<?php
session_start();
include "../library/config.php";
$client = getClient();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Kirim username & password (plain) ke API Server
    $response = $client->post([
        'tabel' => 'user',
        'aksi' => 'login',
        'username' => $username,
        'password' => $password
    ]);
    
    // Cek response dari server
    if ($response && isset($response['status']) && $response['status'] === 'success') {
        // Login berhasil - buat session
        $_SESSION['logged_in'] = true;
        $_SESSION['id_user'] = $response['data']['id_user'];
        $_SESSION['username'] = $response['data']['username'];
        $_SESSION['nama_lengkap'] = $response['data']['nama_lengkap'];
        $_SESSION['role'] = $response['data']['role'];
        $_SESSION['status'] = $response['data']['status'];
        
        header("Location: ../view/index.php");
        exit;
    } else {
        // Login gagal
        $_SESSION['error'] = $response['message'] ?? 'Username atau password salah!';
        header("Location: ../view/login.php");
        exit;
    }
} else {
    header("Location: ../view/login.php");
    exit;
}
