<?php
session_start();
$isLogin = isset($_SESSION['username']);
$username = $isLogin ? $_SESSION['username'] : null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GlowMatch - Skin Analysis & Beauty Companion</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div id="sidebar" class="sidebar">
  <ul>
    <li><a href="index.php" class="active">Beranda</a></li>

    <?php if ($isLogin): ?>
      <li><a href="quiz.php">Analisis Kulit</a></li>
      <li><a href="rekomendasi.php">Rekomendasi Produk</a></li>
      <li><a href="jadwal.php">Jadwal Skincare</a></li>
      <li><a href="progress.php">Progress Tracker</a></li>
    <?php else: ?>
      <li><a href="#" class="needLogin">Analisis Kulit</a></li>
      <li><a href="#" class="needLogin">Rekomendasi Produk</a></li>
      <li><a href="#" class="needLogin">Jadwal Skincare</a></li>
      <li><a href="#" class="needLogin">Progress Tracker</a></li>
    <?php endif; ?>

  </ul>
</div>

<header class="navbar">
  <div class="hamburger" id="hamburger">
    <div></div><div></div><div></div>
  </div>

  <div class="logo">Glow<span>Match</span></div>

  <nav>
    <ul>

      <li><a href="index.php" class="active">Beranda</a></li>
      <?php if ($isLogin): ?>
        <li><span class="hi-user">Hi, <?= htmlspecialchars($username) ?>!</span></li>
        <li>
          <form id="logoutForm" action="logout.php" method="POST">
            <button class="logout-icon" style="background:none;border:none;cursor:pointer;">
              <i class="fa-solid fa-right-from-bracket"></i>
            </button>
          </form>
        </li>

      <?php else: ?>
        <li><a href="login.html">Login</a></li>
        <li><a href="register.html">Register</a></li>
      <?php endif; ?>

    </ul>
  </nav>
</header>

<section class="hero">
      <div class="hero-text">
        <h1>Ciptakan Rutinitas Skincare yang Tepat untuk Kulitmu ✨</h1>
        <p>
          GlowMatch membantu kamu menganalisis kondisi kulit, merekomendasikan
          produk, dan melacak progres kecantikanmu semua dalam satu platform.
        </p>
          <?php if ($isLogin): ?>
          <a href="quiz.php" class="btn-primary">Mulai Analisis Kulit</a>
        <?php else: ?>
          <a href="login.html" class="btn-primary">Mulai Sekarang</a>
        <?php endif; ?>
      </div>
      <div class="hero-img">
        <div class="triangle-bg"></div>
        <img
          src="images/homepage1.png" alt="Logo Glowmatch"
          width="1000"
          />
      </div>
    </section>
  </div>

  <section class="about">
      <div class="about-container">
        <div class="about-img">
          <img
            src="images/homepage2.png"
            alt="Tentang GlowMatch"
          />
        </div>
        <div class="about-text">
          <h2>Tentang GlowMatch</h2>
          <p>
            GlowMatch adalah platform kecantikan digital yang dirancang untuk
            membantumu memahami kondisi kulit dan menemukan rutinitas skincare
            yang paling cocok. Melalui analisis cerdas dan rekomendasi yang
            dipersonalisasi, GlowMatch hadir untuk membuat perjalanan perawatan
            kulitmu lebih mudah, terarah, dan menyenangkan.
          </p>
          <p>
            Dengan teknologi analisis kulit, rekomendasi produk, jadwal
            skincare, dan fitur progress tracker, GlowMatch tidak hanya menjadi
            aplikasi, tapi teman yang membantu kamu mengenali kebutuhan kulitmu
            agar tampil sehat, bersinar, dan percaya diri setiap hari.
          </p>
        </div>
      </div>
    </section>
</section>

<footer>
  <p>© 2025 GlowMatch. All rights reserved.</p>
</footer>

<script>
  // sidebar toggle
  document.getElementById("hamburger").addEventListener("click", () => {
    document.getElementById("sidebar").classList.toggle("active");
  });

  // === KONFIRMASI LOGIN
  const needLoginLinks = document.querySelectorAll(".needLogin");

  needLoginLinks.forEach(link => {
    link.addEventListener("click", e => {
      e.preventDefault();
      alert("Silakan login terlebih dahulu.");
      window.location.href = "login.html";
    });
  });

  //=== KONFIRMASI LOGOUT ===
  const logoutForm = document.getElementById("logoutForm");

  if (logoutForm) {
    logoutForm.addEventListener("submit", function (e) {
      const yakin = confirm("Apakah kamu yakin ingin logout?");
      if (!yakin) {
        e.preventDefault(); // batalkan logout
      }
    });
  }
</script>

</body>
</html>