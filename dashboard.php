<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$koneksi = new mysqli("localhost", "root", "", "akun_pengguna");
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

$user_id = $_SESSION['user_id'];

// Ambil data user
$user = $koneksi->query("SELECT username, profile_image FROM users WHERE id='$user_id'")->fetch_assoc();

// Simpan catatan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = $koneksi->real_escape_string($_POST['judul']);
    $isi   = $koneksi->real_escape_string($_POST['isi']);
    $koneksi->query("INSERT INTO catatan (user_id, judul, isi) VALUES ('$user_id', '$judul', '$isi')");
}

$query = $koneksi->query("
    SELECT catatan.*, users.username 
    FROM catatan 
    JOIN users ON catatan.user_id = users.id 
    WHERE user_id = '$user_id'
    ORDER BY tanggal DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Catatan Harian</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/gsap@3/dist/gsap.min.js"></script>
  <style>
    body { overflow: hidden; min-height: 100vh; }
    .star, .moon { position: absolute; top: -40px; color: #FFD700; animation: fall linear infinite; opacity: 0.9; z-index: 0; }
    .star { text-shadow: 0 0 5px #FFD700, 0 0 10px #FFD700; }
    .moon { color: #FFFACD; text-shadow: 0 0 10px #FFFACD, 0 0 20px #FFD700; }
    @keyframes fall { 0% { transform: translateY(0) translateX(0) rotate(0deg); } 100% { transform: translateY(110vh) translateX(30px) rotate(360deg); } }
    .notes-container { max-height: calc(100vh - 340px); overflow-y: auto; padding-right: 8px; }
    .note-card:hover { transform: scale(1.02); transition: transform 0.3s ease; }
  </style>
</head>
<body class="relative flex flex-col items-center justify-start p-6 bg-gradient-to-b from-indigo-900 via-purple-900 to-black">

  <!-- Bintang & Bulan -->
  <div id="sky"></div>

  <!-- Card utama -->
  <div class="relative z-10 w-full max-w-3xl bg-white/80 backdrop-blur-sm shadow-2xl rounded-2xl p-8 flex flex-col h-[90vh]">

    <!-- Header Profil -->
    <div class="flex items-center gap-4 mb-6">
      <img src="uploads/profiles/<?= htmlspecialchars($user['profile_image'] ?? 'default.png') ?>"
           class="w-14 h-14 rounded-full object-cover border-2 border-yellow-400 shadow">
      <div>
        <p class="text-lg font-semibold text-yellow-800"><?= htmlspecialchars($user['username']) ?></p>
        <a href="edit_profile.php" class="text-sm text-blue-600 hover:underline">⚙️ Edit Profil</a>
      </div>
      <a href="logout.php" class="ml-auto text-sm text-red-600 hover:underline">🚪 Logout</a>
    </div>

    <!-- Judul -->
    <h1 class="text-4xl font-bold text-center text-yellow-300 mb-6">📔 Catatan Harian Anda</h1>

    <!-- Form -->
    <form method="POST" class="space-y-4 mb-6 flex-shrink-0">
      <input type="text" name="judul" placeholder="Judul catatan..." required
        class="w-full px-4 py-3 border border-yellow-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-400 bg-white/60 shadow-sm">
      <textarea name="isi" rows="4" placeholder="Tulis isi catatan di sini..." required
        class="w-full px-4 py-3 border border-yellow-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-400 bg-white/60 shadow-sm"></textarea>
      <button type="submit"
        class="w-full bg-gradient-to-r from-yellow-400 to-yellow-600 text-black py-3 rounded-lg hover:scale-[1.02] transition duration-300 font-semibold shadow-md">
        ✍️ Simpan Catatan
      </button>
    </form>

    <hr class="border-yellow-300 mb-4">

    <!-- Catatan -->
    <div class="notes-container space-y-4">
      <?php if ($query && $query->num_rows > 0): ?>
        <?php while ($catatan = $query->fetch_assoc()): ?>
          <div class='note-card bg-white/70 p-5 rounded-xl shadow border border-yellow-200'>
            <h3 class='font-semibold text-yellow-800 text-lg'><?= htmlspecialchars($catatan['judul']) ?></h3>
            <p class='text-gray-700 mt-2 whitespace-pre-line'><?= nl2br(htmlspecialchars($catatan['isi'])) ?></p>
            <small class='text-gray-500 block mt-3'><?= $catatan['tanggal'] ?> | oleh <span class="font-medium"><?= $catatan['username'] ?></span></small>
            <div class="mt-3 flex gap-6 text-sm">
              <a href="edit_catatan.php?id=<?= $catatan['id'] ?>" class="text-blue-600 hover:underline">✏️ Edit</a>
              <a href="hapus_catatan.php?id=<?= $catatan['id'] ?>" class="text-red-500 hover:underline" onclick="return confirm('Yakin ingin menghapus catatan ini?');">🗑️ Hapus</a>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p class='text-gray-600 italic'>Belum ada catatan yang ditulis.</p>
      <?php endif; ?>
    </div>
  </div>

  <script>
    const sky = document.getElementById('sky');
    const starSymbol = "★", moonSymbol = "🌙";
    for (let i = 0; i < 25; i++) {
      let star = document.createElement('div');
      star.classList.add('star'); star.innerText = starSymbol;
      star.style.left = Math.random() * 100 + "vw";
      star.style.fontSize = (Math.random() * 15 + 15) + "px";
      star.style.animationDuration = (Math.random() * 4 + 4) + "s";
      star.style.animationDelay = (Math.random() * 5) + "s";
      sky.appendChild(star);
    }
    for (let i = 0; i < 3; i++) {
      let moon = document.createElement('div');
      moon.classList.add('moon'); moon.innerText = moonSymbol;
      moon.style.left = Math.random() * 100 + "vw";
      moon.style.fontSize = "40px";
      moon.style.animationDuration = (Math.random() * 6 + 5) + "s";
      moon.style.animationDelay = (Math.random() * 5) + "s";
      sky.appendChild(moon);
    }
    gsap.from("h1", { y: -50, opacity: 0, duration: 1, ease: "bounce.out" });
    gsap.from("form", { y: 30, opacity: 0, delay: 0.5, duration: 1 });
    gsap.from(".note-card", { y: 50, opacity: 0, duration: 0.8, stagger: 0.2, ease: "power2.out" });
  </script>

</body>
</html>
