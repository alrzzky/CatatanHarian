<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Register - Catatan Harian</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    /* Animasi objek jatuh */
    .star, .moon {
      position: absolute;
      top: -40px;
      will-change: transform;
      opacity: 0.9;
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
        transform: translateY(0) translateX(0) rotate(0deg);
        opacity: 0.9;
      }
      100% {
        transform: translateY(110vh) translateX(var(--x-shift)) rotate(360deg);
        opacity: 0.2;
      }
    }
  </style>
</head>
<body class="relative min-h-screen flex items-center justify-center overflow-hidden bg-gradient-to-b from-indigo-900 via-purple-900 to-black">

  <!-- Container bintang & bulan jatuh -->
  <div id="sky"></div>

  <!-- Card register -->
  <div class="relative z-10 w-full max-w-md p-10 rounded-3xl backdrop-blur-xl bg-white/10 shadow-xl border border-white/20">
    <h2 class="text-3xl font-bold text-center text-yellow-300 mb-6">✨ Buat Akun Baru ✨</h2>

    <form action="register.php" method="POST" class="space-y-5">
      <input type="text" name="username" placeholder="Username" required
             class="w-full px-4 py-3 border border-yellow-300 rounded-full bg-white/20 focus:bg-white/30 text-white placeholder-gray-300 focus:outline-none focus:ring-4 focus:ring-yellow-400 transition-all duration-300 shadow-sm hover:shadow-md">

      <input type="email" name="email" placeholder="Email" required
             class="w-full px-4 py-3 border border-yellow-300 rounded-full bg-white/20 focus:bg-white/30 text-white placeholder-gray-300 focus:outline-none focus:ring-4 focus:ring-yellow-400 transition-all duration-300 shadow-sm hover:shadow-md">

      <input type="password" name="password" placeholder="Password" required
             class="w-full px-4 py-3 border border-yellow-300 rounded-full bg-white/20 focus:bg-white/30 text-white placeholder-gray-300 focus:outline-none focus:ring-4 focus:ring-yellow-400 transition-all duration-300 shadow-sm hover:shadow-md">

      <input type="password" name="konfirmasi" placeholder="Konfirmasi Password" required
             class="w-full px-4 py-3 border border-yellow-300 rounded-full bg-white/20 focus:bg-white/30 text-white placeholder-gray-300 focus:outline-none focus:ring-4 focus:ring-yellow-400 transition-all duration-300 shadow-sm hover:shadow-md">

      <button type="submit"
              class="w-full bg-gradient-to-r from-yellow-400 to-yellow-600 text-black py-3 rounded-full font-semibold tracking-wide shadow-md hover:shadow-lg hover:scale-105 hover:brightness-110 transform transition duration-300">
        Daftar ✨
      </button>
    </form>

    <p class="text-sm text-center mt-6 text-gray-300">
      Sudah punya akun?  
      <a href="index.php" class="text-yellow-300 font-semibold hover:underline">Login di sini</a>
    </p>
  </div>

  <script>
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
      star.style.opacity = (Math.random() * 0.5 + 0.5).toFixed(2);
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
      moon.style.opacity = (Math.random() * 0.5 + 0.6).toFixed(2);
      sky.appendChild(moon);
    }
  </script>

</body>
</html>
