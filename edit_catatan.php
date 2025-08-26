<?php
session_start();

// Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Koneksi ke database
$koneksi = new mysqli("localhost", "root", "", "akun_pengguna");

// Ambil dan amankan ID catatan dari URL
if (!isset($_GET['id'])) {
    die("ID catatan tidak ditemukan.");
}
$id = intval($_GET['id']); // Pastikan integer

// Ambil data catatan berdasarkan ID
$query = $koneksi->query("SELECT * FROM catatan WHERE id = $id");
if (!$query) {
    die("Query error: " . $koneksi->error);
}

$catatan = $query->fetch_assoc();

// Cek jika data tidak ditemukan
if (!$catatan) {
    die("Catatan tidak ditemukan.");
}

// Jika form dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = $koneksi->real_escape_string($_POST['judul']);
    $isi   = $koneksi->real_escape_string($_POST['isi']);

    // Update catatan
    $update = $koneksi->query("UPDATE catatan SET judul='$judul', isi='$isi' WHERE id=$id");

    if ($update) {
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Gagal mengupdate catatan: " . $koneksi->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Catatan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Efek bintang & bulan jatuh */
        .star, .moon {
            position: absolute;
            top: -40px;
            will-change: transform, opacity;
            opacity: 0.9;
            pointer-events: none;
        }
        .star {
            color: #FFD700;
            text-shadow: 0 0 5px #FFD700, 0 0 10px #FFD700;
        }
        .moon {
            color: #FFFACD;
            text-shadow: 0 0 10px #FFFACD, 0 0 20px #FFD700;
        }
        @keyframes fall {
            0% {
                transform: translate3d(0, 0, 0) rotate(0deg);
                opacity: 0.9;
            }
            100% {
                transform: translate3d(var(--x-shift), 110vh, 0) rotate(360deg);
                opacity: 0.2;
            }
        }
    </style>
</head>
<body class="relative min-h-screen overflow-hidden bg-gradient-to-b from-indigo-900 via-purple-900 to-black p-6">

    <!-- Container bintang & bulan jatuh -->
    <div id="sky"></div>

    <!-- Card form edit catatan -->
    <div class="max-w-xl mx-auto bg-white/10 backdrop-blur-xl border border-white/20 p-6 rounded-2xl shadow-md relative z-10 text-white">
        <h2 class="text-2xl font-bold text-yellow-300 mb-4">Edit Catatan</h2>

        <form method="POST" class="space-y-4">
            <input type="text" name="judul" required
                   value="<?= htmlspecialchars($catatan['judul']) ?>"
                   class="w-full px-4 py-2 border border-yellow-300 bg-white/20 text-white placeholder-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-yellow-400">

            <textarea name="isi" required
                      class="w-full px-4 py-2 border border-yellow-300 bg-white/20 text-white placeholder-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-yellow-400"><?= htmlspecialchars($catatan['isi']) ?></textarea>

            <button type="submit"
                    class="w-full bg-gradient-to-r from-yellow-400 to-yellow-600 text-black py-2 rounded-md hover:scale-105 hover:brightness-110 transition duration-300">
                Simpan Perubahan
            </button>

            <a href="dashboard.php" class="block text-center text-sm text-gray-300 hover:underline mt-2">← Kembali ke Dashboard</a>
        </form>
    </div>

<script>
// Efek bintang & bulan jatuh
const sky = document.getElementById('sky');
const starSymbol = "★";
const moonSymbol = "🌙";

// Tambahkan bintang
for (let i = 0; i < 25; i++) {
    let star = document.createElement('div');
    star.classList.add('star');
    star.innerText = starSymbol;
    star.style.left = Math.random() * 100 + "vw";
    star.style.fontSize = (Math.random() * 15 + 10) + "px";
    star.style.setProperty('--x-shift', (Math.random() * 60 - 30) + "px");
    star.style.animation = `fall ${(Math.random() * 4 + 4).toFixed(2)}s linear ${(Math.random() * 5).toFixed(2)}s infinite`;
    sky.appendChild(star);
}

// Tambahkan bulan
for (let i = 0; i < 3; i++) {
    let moon = document.createElement('div');
    moon.classList.add('moon');
    moon.innerText = moonSymbol;
    moon.style.left = Math.random() * 100 + "vw";
    moon.style.fontSize = (Math.random() * 20 + 30) + "px";
    moon.style.setProperty('--x-shift', (Math.random() * 50 - 25) + "px");
    moon.style.animation = `fall ${(Math.random() * 6 + 5).toFixed(2)}s linear ${(Math.random() * 5).toFixed(2)}s infinite`;
    sky.appendChild(moon);
}
</script>

</body>
</html>
