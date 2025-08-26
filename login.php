<?php
session_start();

// Koneksi ke database
$koneksi = new mysqli("localhost", "root", "", "akun_pengguna");

// Tangkap data dari form login
$email = $_POST['email'];
$password = $_POST['password'];

// Query ke tabel users berdasarkan email
$query = "SELECT * FROM users WHERE email='$email'";
$result = $koneksi->query($query);

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    // Verifikasi password
    if (password_verify($password, $user['password'])) {
        // Simpan data ke session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['username'] = $user['username'];

        // Redirect berdasarkan role
        if ($user['role'] === 'admin') {
            header("Location: dashboard_admin.php");
        } else {
            header("Location: dashboard.php");
        }
        exit();
    }
}

// Jika gagal
echo "<script>alert('Email atau Password salah.'); window.location.href='index.html';</script>";
