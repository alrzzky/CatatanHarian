<?php
session_start();

// Cek apakah user sudah login dan admin
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.html");
    exit();
}

// Koneksi database
$koneksi = new mysqli("localhost", "root", "", "akun_pengguna");

// Ambil semua catatan + informasi user
$result = $koneksi->query("
    SELECT catatan.*, users.username, users.email 
    FROM catatan 
    JOIN users ON catatan.user_id = users.id 
    ORDER BY catatan.tanggal DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin - Catatan Harian</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- jsPDF & AutoTable -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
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
<body class="relative min-h-screen p-6 text-gray-800 overflow-hidden bg-gradient-to-b from-indigo-900 via-purple-900 to-black">

  <!-- Container bintang & bulan jatuh -->
  <div id="sky"></div>

  <!-- Card dashboard -->
  <div class="max-w-6xl mx-auto bg-white/10 backdrop-blur-xl rounded-xl shadow-md p-6 relative z-10 border border-white/20 text-white">
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-3xl font-bold text-yellow-300">Dashboard Admin</h1>
      <a href="logout.php" class="text-sm text-red-400 hover:underline">Logout</a>
    </div>

    <div class="flex justify-between items-center mb-4">
      <h2 class="text-xl font-semibold text-yellow-200">Semua Catatan Pengguna</h2>
      <button onclick="cetakPDF()" 
        class="bg-gradient-to-r from-yellow-400 to-yellow-600 text-black px-4 py-2 rounded-full hover:scale-105 hover:brightness-110 transition">
        Cetak PDF
      </button>
    </div>

    <div class="overflow-auto">
      <table id="tabel-catatan" class="w-full text-sm text-left border border-yellow-200 shadow-sm">
        <thead class="bg-yellow-100 text-yellow-700">
          <tr>
            <th class="px-4 py-2 border">Username</th>
            <th class="px-4 py-2 border">Email</th>
            <th class="px-4 py-2 border">Judul</th>
            <th class="px-4 py-2 border">Isi</th>
            <th class="px-4 py-2 border">Tanggal</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $result->fetch_assoc()) : ?>
            <tr class="hover:bg-yellow-50/10 transition">
              <td class="px-4 py-2 border"><?= htmlspecialchars($row['username']); ?></td>
              <td class="px-4 py-2 border"><?= htmlspecialchars($row['email']); ?></td>
              <td class="px-4 py-2 border"><?= htmlspecialchars($row['judul']); ?></td>
              <td class="px-4 py-2 border"><?= nl2br(htmlspecialchars($row['isi'])); ?></td>
              <td class="px-4 py-2 border text-gray-300"><?= $row['tanggal']; ?></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

<script>
function cetakPDF() {
  const { jsPDF } = window.jspdf;
  const doc = new jsPDF();

  doc.setFontSize(16);
  doc.text("History Catatan Pengguna", 14, 15);

  doc.autoTable({
    html: '#tabel-catatan',
    startY: 20,
    styles: { fontSize: 8 },
    headStyles: { fillColor: [255, 215, 0] }
  });

  doc.save("catatan_pengguna.pdf");
}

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
