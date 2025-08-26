<?php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Koneksi ke database
$koneksi = new mysqli("localhost", "root", "", "akun_pengguna");

// Cek apakah parameter ID tersedia
if (!isset($_GET['id'])) {
    die("ID catatan tidak ditemukan.");
}

$user_id = $_SESSION['user_id'];
$id = intval($_GET['id']);

// Hapus hanya catatan milik user yang sedang login
$query = $koneksi->query("DELETE FROM catatan WHERE id = $id AND user_id = $user_id");

if ($query) {
    header("Location: dashboard.php");
    exit();
} else {
    echo "Gagal menghapus catatan: " . $koneksi->error;
}
?>
