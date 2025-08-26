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

// Update profil
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $koneksi->real_escape_string($_POST['username']);

    $profile_image = $user['profile_image']; // default gambar lama
    if (!empty($_FILES['profile_image']['name'])) {
        $targetDir = "uploads/profiles/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $ext = pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION);
        $fileName = "user_" . $user_id . "_" . time() . "." . $ext;
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $targetFile)) {
            $profile_image = $fileName;
        }
    }

    $koneksi->query("UPDATE users SET username='$username', profile_image='$profile_image' WHERE id='$user_id'");
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Profil</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-b from-indigo-900 via-purple-900 to-black p-6">

  <div class="w-full max-w-md bg-white/90 rounded-2xl shadow-xl p-8">
    <h1 class="text-2xl font-bold text-center text-yellow-600 mb-6">⚙️ Edit Profil</h1>

    <form method="POST" enctype="multipart/form-data" class="space-y-4">
      <!-- Foto Profil -->
      <div class="flex flex-col items-center gap-3">
        <img src="uploads/profiles/<?= htmlspecialchars($user['profile_image']) ?>" 
             class="w-24 h-24 rounded-full object-cover border-2 border-yellow-400 shadow">
        <input type="file" name="profile_image" accept="image/*" class="text-sm text-gray-600">
      </div>

      <!-- Username -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
        <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required
          class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-yellow-400 focus:outline-none">
      </div>

      <!-- Tombol -->
      <div class="flex justify-between items-center mt-6">
        <a href="dashboard.php" class="text-sm text-gray-600 hover:underline">⬅️ Kembali</a>
        <button type="submit" 
          class="bg-gradient-to-r from-yellow-400 to-yellow-600 text-black px-5 py-2 rounded-lg font-semibold hover:scale-[1.05] transition">
          💾 Simpan
        </button>
      </div>
    </form>
  </div>

</body>
</html>
