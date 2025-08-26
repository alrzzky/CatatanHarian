<?php
// Koneksi ke database
$koneksi = new mysqli("localhost", "root", "", "akun_pengguna");

// Data admin baru
$username = 'admin';
$email    = 'admin@gmail.com'; // Email diganti jadi @gmail.com
$password = 'admin123';
$role     = 'admin';

// Hash password
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// Cek apakah email sudah ada
$cek = $koneksi->query("SELECT * FROM users WHERE email = '$email'");
if ($cek->num_rows > 0) {
    echo "Admin dengan email ini sudah terdaftar.";
    exit();
}

// Masukkan ke database
$query = "INSERT INTO users (username, email, password, role) 
          VALUES ('$username', '$email', '$password_hash', '$role')";
          
if ($koneksi->query($query)) {
    echo "Admin berhasil dibuat!";
} else {
    echo "Gagal membuat admin: " . $koneksi->error;
}
?>
