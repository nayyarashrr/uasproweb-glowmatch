<?php
session_start();
$isLogin = isset($_SESSION['username']);
$username = $isLogin ? $_SESSION['username'] : null;

// MENGAMBIL HASIL QUIZ
$skinType = isset($_SESSION['skin_type_result']) ? $_SESSION['skin_type_result'] : null;
$makeupStyle = isset($_GET['makeup']) ? $_GET['makeup'] : null;

// LOGIKA FILTER PRODUK
// --- PRIORITAS 1: Makeup dari quiz
if ($makeupStyle) {
    // Cocokkan ke kategori produk
    $sql = "SELECT * FROM products 
            WHERE kategori LIKE '%$makeupStyle%' 
               OR skin_type = 'semua'";
}
// --- PRIORITAS 2: Skin dari quiz
else if ($skinType) {
    $sql = "SELECT * FROM products 
            WHERE skin_type = '$skinType'
               OR skin_type = 'semua'";
}
// --- PRIORITAS 3: Default (user belum quiz)
else {
    $sql = "SELECT * FROM products";
}
?>

<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Rekomendasi Produk | GlowMatch</title>
    <link rel="stylesheet" href="style.css" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    />
    <style>
      body {
        background-color: #fff;
        font-family: "Poppins", sans-serif;
        margin: 0;
      }

      /* NAVBAR */
      .navbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background-color: #fff;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        padding: 1rem 2rem;
        position: fixed;
        top: 0;
        z-index: 300;
        width: 100%;
      }
      .logo {
        font-size: 1.5rem;
        font-weight: 600;
        color: #222;
        flex-shrink: 0;
      }
      .logo span {
        color: #e17aa5;
      }
      .hamburger {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        width: 30px;
        height: 20px;
        cursor: pointer;
      }
      .hamburger div {
        width: 100%;
        height: 3px;
        background-color: #e17aa5;
        border-radius: 2px;
      }
      nav ul {
        list-style: none;
        display: flex;
        gap: 25px;
        margin: 0;
        padding: 0;
      }
      nav ul li a {
        text-decoration: none;
        color: #444;
        font-weight: 500;
        transition: color 0.3s ease;
      }
      nav ul li a:hover,
      nav ul li a.active {
        color: #f48fb1;
      }

      /* KONTEN */
      .content {
        margin-top: 60px;
        padding: 60px 60px;
      }

      .intro {
        text-align: center;
        margin-bottom: 50px;
      }

      .intro h2 {
        color: #333;
        font-size: 1.8rem;
        margin-bottom: 10px;
      }

      .intro p {
        color: #666;
      }

      /* GRID */
      .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 30px;
        align-items: stretch;
      }

      .product-card {
        background: rgba(255, 255, 255, 0.7); /* semi-transparent biar nyatu */
        border: 1px solid rgba(255, 192, 203, 0.3); /* border SUPER lembut */
        border-radius: 25px; /* bikin lebih soft */
        padding: 20px;
        text-align: center;
        transition: all 0.3s ease;
        backdrop-filter: blur(8px); /* efek glass */
        box-shadow: 0 8px 25px rgba(244, 143, 177, 0.15); /* soft pink shadow */
        display: flex;
        flex-direction: column;
        height: 100%;
      }

      .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 20px rgba(244, 143, 177, 0.2);
      }

      .product-card img {
        width: 100%;
        height: 200px;
        object-fit: contain;
        background: #fff; 
        border-radius: 15px;
        margin-bottom: 10px;
        background: transparent;
        box-shadow: none; 
        display: block;
      }

      .product-card h3 {
        color: #333;
        font-size: 1.1rem;
        margin-bottom: 5px;
        min-height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
      }

      .product-card p b {
        color: #444;
      }

      .product-card p {
        color: #666;
        font-size: 0.9rem;
        margin-bottom: 8px;
        min-height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
      }

      .product-card p:nth-of-type(2) {
        min-height: 60px;
        display: -webkit-box;
        -webkit-box-orient: vertical;
        overflow: hidden;
      }

      .product-card.price {
        font-size: 1rem;
        font-weight: bold;
        color: #f48fb1;
        margin-top: auto;
      }

      /* TOMBOL */
      .btn {
        background-color: #f48fb1;
        color: #fff;
        border: none;
        padding: 8px 15px;
        border-radius: 10px;
        cursor: pointer;
        transition: background 0.3s;
      }
      .btn:hover {
        background-color: #e57fa3;
      }

      .btn-back-sub {
        background-color: #fde3ec;
        color: #333;
        border: none;
        padding: 8px 15px;
        border-radius: 10px;
        cursor: pointer;
        transition: 0.3s;
        margin: 25px auto;
        display: block;
      }
      .btn-back-sub:hover {
        background-color: #f8cfe0;
      }

      .btn-fav {
        margin-top: 10px;
        padding: 8px 15px;
        border-radius: 8px;
        border: none;
        background: #ff83b0;
        color: white;
        cursor: pointer;
        width: 100%;
        transition: 0.3s;
      }
      .btn-fav:hover {
        background: #e56a99;
      }

      /* DETAIL PRODUK */
      .product-detail {
        display: none;
        text-align: center;
        animation: fadeIn 0.4s ease;
      }

      .product-detail img {
        width: 100%;
        height: auto;
        object-fit: cover;
        border-radius: 15px;
        margin-bottom: 15px;
      }

      .product-detail h2 {
        color: #333;
        margin-bottom: 10px;
      }

      .product-detail p {
        color: #666;
        margin-bottom: 5px;
      }

      .product-detail .price {
        font-size: 1.1rem;
        font-weight: 600;
        color: #f48fb1;
        margin-bottom: 15px;
      }

      .product-detail .btn-back {
        background-color: #fde3ec;
        color: #333;
        border: none;
        padding: 8px 15px;
        border-radius: 10px;
        cursor: pointer;
        transition: 0.3s;
        margin-right: 10px;
      }
      .product-detail .btn-back:hover {
        background-color: #f8cfe0;
      }

      @keyframes fadeIn {
        from {
          opacity: 0;
          transform: translateY(20px);
        }
        to {
          opacity: 1;
          transform: translateY(0);
        }
      }

      footer {
        text-align: center;
        padding: 1rem;
        background-color: #fff;
        font-size: 0.9rem;
        color: #777;
        margin-top: 60px;
      }
    </style>
  </head>

  <body>
    <!-- SIDEBAR -->
    <div id="sidebar" class="sidebar">
      <ul>
        <li><a href="index.php">Beranda</a></li>
        <li><a href="quiz.php">Analisis Kulit</a></li>
        <li>
          <a href="rekomendasi.php" class="active">Rekomendasi Produk</a>
        </li>
        <li><a href="jadwal.php">Jadwal Skincare</a></li>
        <li><a href="progress.php">Progress Tracker</a></li>
      </ul>
    </div>

    <!-- NAVBAR -->
    <header class="navbar">
      <div class="hamburger" id="hamburger">
        <div></div>
        <div></div>
        <div></div>
      </div>
      <div class="logo">Glow<span>Match</span></div>
      <nav>
        <ul>
          <li><a href="index.php">Beranda</a></li>
          <li>
            <form id="logoutForm" action="logout.php" method="POST" style="display:inline;">
            <button class="logout-icon" style="background:none;border:none;cursor:pointer;font-size:18px;">
              <i class="fa-solid fa-right-from-bracket"></i>
            </button>
            </form>
          </li>
        </ul>
      </nav>
    </header>

    <!-- KONTEN -->
    <main class="content">
      <section class="intro" id="intro">
        <h2>Pilih Kategori Skincare Kamu</h2>
        <p>
          Mulai dari cleansing hingga sunscreen. GlowMatch bantu kamu temukan
          skincare yang cocok
        </p>
      </section>

      <section id="category-container" class="category-container"></section>
      <section id="productGrid" class="product-grid"></section>
      <section id="productDetail" class="product-detail"></section>
    </main>

    <footer>© 2025 GlowMatch. All rights reserved.</footer>

    <div
      id="toast"
      style="
        visibility: hidden;
        min-width: 250px;
        background-color: #f48fb1;
        color: #fff;
        text-align: center;
        border-radius: 10px;
        padding: 16px;
        position: fixed;
        z-index: 1000;
        right: 30px;
        top: 30px;
        font-size: 15px;
        opacity: 0;
        transition: opacity 0.5s, top 0.5s;">
      "
    >
      Ditambahkan ke Favorit!
    </div>

    <script>
      document.addEventListener("DOMContentLoaded", () => {
          const isLogin = <?= $isLogin ? 'true' : 'false' ?>;
          const username = "<?= $username ?>";

          if (!isLogin) {
            window.location.href = "login.php"; // PAKAI LOGIN PHP
            return;
          }

          const nav = document.querySelector("nav ul");
          nav.innerHTML = `
            <li><a href="index.php">Beranda</a></li>
            <li><a href="favorit.php"><i class="fa-regular fa-heart"></i></a></li>
            <li><span>Hi, ${username}!</span></li>
            <li>
              <form id="logoutForm" action="logout.php" method="POST" style="display:inline;">
                <button class="logout-icon" style="background:none;border:none;cursor:pointer;font-size:18px;">
                  <i class="fa-solid fa-right-from-bracket"></i>
                </button>
              </form>
            </li>
          `;
      });

        // === VALIDASI LOGOUT ===
        document.addEventListener("DOMContentLoaded", () => {
          const logoutForm = document.getElementById("logoutForm");

          if (logoutForm) {
            logoutForm.addEventListener("submit", function (e) {
              const yakin = confirm("Apakah kamu yakin ingin logout?");
              if (!yakin) e.preventDefault();
            });
          }
        });
      
      // === SIDEBAR ===
      const sidebar = document.getElementById("sidebar");
      const hamburger = document.getElementById("hamburger");
      hamburger.addEventListener("click", () => {
        sidebar.classList.toggle("active");
      });

      <?php
      // Jika user datang langsung dari quiz
      if (isset($_GET['auto']) && $_GET['auto'] == 1) {

          // Langsung ambil produk sesuai skin type
          $skinType = $_SESSION['skin_type_result'] ?? null;

          $sql = "SELECT * FROM products 
                  WHERE skin_type = '$skinType'
                    OR skin_type = 'semua'";

          $result = $conn->query($sql);

          // LALU langsung tampilkan produk (PAKAI layout kamu) :
          include "template_rekomendasi_produk.php";
          exit;
      }
      ?>

      // === MAIN CATEGORY ====
      const mainCategory = [
        { name: "Skincare", img: "https://i.pinimg.com/1200x/79/59/50/79595054918d3681c7e5b1751594586a.jpg" },
        { name: "Makeup", img: "https://i.pinimg.com/736x/f8/ff/68/f8ff689d26ea61a9d92e5221dda60728.jpg" }
      ];

      // === DATA CATEGORY ===
      // SKINCARE
      const kategoriList = [
        "Micellar Water / Cleansing Balm",
        "Face Wash / Gentle Cleanser",
        "Hydrating Toner",
        "Soothing Toner",
        "Exfoliating Toner",
        "Hydrating Serum / Essence",
        "Brightening Serum",
        "Soothing / Acne Serum",
        "Hydrating Moisturizer",
        "Face Oil",
        "Sunscreen",
        "Sheet Mask / Masker Wajah",
        "Exfoliating Mask",
        "Eye Cream",
        "Spot Treatment / Acne Care",
      ];

      // MAKEUP 
      const makeupList = [
        "Foundation - Cool",
        "Foundation - Medium",
        "Foundation - Warm",
        "Foundation - Olive",
        "Concealer",
        "Powder",
        "Blush",
        "Highlighter - Strong",
        "Highlighter - Soft",
        "Lipstick Matte",
        "Lip Gloss",
        "Lip Tint",
        "Lip Balm",
        "Eyeshadow - Cool",
        "Eyeshadow - Natural",
        "Mascara",
        "Eyeliner",
        "Setting Spray - Long Lasting"
      ];

      // === KATEGORI BERDASARKAN TIPE ===
      const skinTypeToCategory = {
        "Dry Skin": [
          "Micellar Water / Cleansing Balm",
          "Face Wash / Gentle Cleanser",
          "Hydrating Toner",
          "Hydrating Serum / Essence",
          "Hydrating Moisturizer",
          "Face Oil",
          "Sheet Mask / Masker Wajah",
          "Eye Cream",
          "Sunscreen"
        ],

        "Oily Skin": [
          "Micellar Water / Cleansing Balm",
          "Face Wash / Gentle Cleanser",
          "Exfoliating Toner",
          "Soothing / Acne Serum",
          "Hydrating Moisturizer",
          "Spot Treatment / Acne Care",
          "Exfoliating Mask",
          "Sunscreen"
        ],

        "Sensitive Skin": [
          "Micellar Water / Cleansing Balm",
          "Face Wash / Gentle Cleanser",
          "Soothing Toner",
          "Hydrating Serum / Essence",
          "Hydrating Moisturizer",
          "Soothing / Acne Serum",
          "Sheet Mask / Masker Wajah",
          "Sunscreen"
        ],

        "Normal Skin": [
         "Micellar Water / Cleansing Balm",
          "Face Wash / Gentle Cleanser",
          "Hydrating Toner",
          "Brightening Serum",
          "Hydrating Moisturizer",
          "Sheet Mask / Masker Wajah",
          "Eye Cream",
          "Sunscreen"
        ]
      };

      const makeupTypeToCategory = {
         "Natural": [
           "Foundation - Cool",
           "Foundation - Medium",
           "Blush",
           "Powder",
           "Eyeshadow - Natural",
           "Lipstick Matte",
           "Lip Gloss",
           "Lip Tint",
           "Mascara",
           "Eyeliner"
          ],

         "Bold": [
           "Foundation - Warm",
           "Foundation - Olive",
           "Highlighter - Strong",
           "Eyeshadow - Cool",
           "Lipstick Matte",
           "Lip Gloss",
           "Mascara",
           "Eyeliner",
           "Setting Spray - Long Lasting"
          ]
      };

      const productGrid = document.getElementById("productGrid");
      const productDetail = document.getElementById("productDetail");
      const intro = document.getElementById("intro");

      // === CATEGORY IMAGES ====
      const kategoriImages = {
        // SKINCARE
        "Micellar Water / Cleansing Balm":"images/cleansing.jpg",
        "Face Wash / Gentle Cleanser":"images/face wash.jpg",
        "Hydrating Toner": "images/hydrating toner.jpg",
        "Soothing Toner":"images/soothing toner.jpg",
        "Exfoliating Toner": "images/exfo toner.jpg",
        "Hydrating Serum / Essence":"images/hydrating essence.jpg",
        "Brightening Serum":"images/brightening serum.jpg",
        "Soothing / Acne Serum": "images/soothing serum.jpg",
        "Hydrating Moisturizer":"images/hydrating moisturizer.jpg",
        "Face Oil": "images/face oil.jpg",
        "Sunscreen":"images/sunscreen.jpg",
        "Sheet Mask / Masker Wajah":"images/sheet mask.jpg",
        "Exfoliating Mask": "images/exfo mask.jpg",
        "Eye Cream":"images/eye cream.jpg",
        "Spot Treatment / Acne Care":"images/acne care.jpg",
        
        // MAKEUP
        "Foundation - Cool": "https://i.pinimg.com/736x/69/80/86/69808675aa3cc406e0a449466c94e7ed.jpg",
        "Foundation - Medium": "https://i.pinimg.com/736x/69/80/86/69808675aa3cc406e0a449466c94e7ed.jpg",
        "Foundation - Warm": "https://i.pinimg.com/736x/69/80/86/69808675aa3cc406e0a449466c94e7ed.jpg",
        "Foundation - Olive": "https://i.pinimg.com/736x/69/80/86/69808675aa3cc406e0a449466c94e7ed.jpg",
        "Concealer": "https://i.pinimg.com/736x/ec/31/57/ec31577162dab4b41408bce3f2374b0d.jpg",
        "Powder": "https://i.pinimg.com/736x/b9/c8/2d/b9c82d56bb2117d37a599db54787dd47.jpg",
        "Blush": "https://i.pinimg.com/736x/dd/47/bb/dd47bbfc89b325897fae498c8cd40619.jpg",
        "Highlighter - Strong": "https://i.pinimg.com/1200x/41/e1/36/41e13650eaa4f3690a4c351e0f1a215c.jpg",
        "Highlighter - Soft": "https://i.pinimg.com/1200x/41/e1/36/41e13650eaa4f3690a4c351e0f1a215c.jpg",
        "Lipstick Matte":"https://i.pinimg.com/1200x/77/b8/17/77b817abd96598157275604b74156c9c.jpg",
        "Lip Gloss":"https://i.pinimg.com/736x/41/05/a1/4105a1e73f9c3c0413958681510e92e8.jpg",
        "Lip Tint":"https://i.pinimg.com/736x/36/be/5d/36be5da216c239f42bc3412165d5d067.jpg",
        "Lip Balm":"https://i.pinimg.com/736x/af/5e/3a/af5e3a8d08e0084b0a821aa73fd9562f.jpg",
        "Eyeshadow - Cool":"https://thebeautylookbook.com/wp-content/uploads/2017/04/Viseart-PetitePro-Eyeshadow-Palette-Review-1440x960.jpg",
        "Eyeshadow - Natural":"https://thebeautylookbook.com/wp-content/uploads/2017/04/Viseart-PetitePro-Eyeshadow-Palette-Review-1440x960.jpg",
        "Mascara":"https://i.pinimg.com/1200x/7c/14/2f/7c142f86781af3bb64722187fa510a39.jpg",
        "Eyeliner":"https://www.herstylecode.com/wp-content/uploads/2016/07/best-Liquid-Eyeliners.jpg",
        "Setting Spray - Long Lasting":"https://i.pinimg.com/1200x/52/2a/8c/522a8c66cf83b0d4846ae5a5e39b6a54.jpg"
      };

      let kategoriSekarang = null;  
      let modeSekarang = null;      


      // === SHOW MAIN CATEGORY ===
        function showMainCategory() {
          productGrid.innerHTML = "";
          productDetail.style.display = "none";
          intro.style.display = "block";

          intro.innerHTML = "<h2>Pilih Kategori</h2><p>Skincare atau Makeup?</p>";

          mainCategory.forEach(mc => {
            const card = document.createElement("div");
            card.className = "product-card";
            card.innerHTML = `
              <img src="${mc.img}">
              <h3>${mc.name}</h3>
              <button class="btn" onclick="openSubCategory('${mc.name}')">Lihat</button>
            `;
            productGrid.appendChild(card);
          });

          productGrid.style.display = "grid";
       }

        showMainCategory();


      // === OPEN SUBCATEGORY === 
        function openSubCategory(type) {
          modeSekarang = type;  // <---- simpan level utama

          productDetail.style.display = "none";
          intro.style.display = "block";
          productGrid.style.display = "grid";
          productGrid.innerHTML = "";

          // === SKINCARE ===
          if (type === "Skincare") {
            intro.innerHTML = `
              <h2>Pilih Kategori Skincare</h2>
            `;

            kategoriList.forEach(kat => {
              const card = document.createElement("div");
              card.className = "product-card";
              card.innerHTML = `
                <img src="${kategoriImages[kat]}">
                <h3>${kat}</h3>
                <button class="btn" onclick="showProduk('${kat}')">Lihat</button>
              `;

              productGrid.appendChild(card);
            });

            // === BACK BUTTON TO MAIN ===
            const backBtn = document.createElement("button");
            backBtn.className = "btn-back-sub";
            backBtn.textContent = "← Kembali";
            backBtn.onclick = goBackToMain;
            intro.appendChild(backBtn);

            productGrid.insertAdjacentElement("afterend", backBtn);
            
            return;
          }

          // === MAKEUP ===
          if (type === "Makeup") {
            showMakeupCategory();
            return;
          }
        }

        //=== SHOW MAKEUP CATEGORY ===
        function showMakeupCategory() {
          intro.style.display = "block";
          intro.innerHTML = `
            <h2>Pilih Kategori Makeup</h2>
          `;

          productGrid.style.display = "grid";
          productGrid.innerHTML = "";

          makeupList.forEach(kat => {
            const card = document.createElement("div");
            card.className = "product-card";
            card.innerHTML = `
              <img src="${kategoriImages[kat]}" alt="${kat}">
              <h3>${kat}</h3>
              <button class="btn" onclick="showProduk('${kat}')">Lihat</button>
            `;

            productGrid.appendChild(card);
            
        });


        // REMOVE DOUBLE BACK BUTTON
          const cleanBack = document.querySelector(".btn-back-sub");
          if (cleanBack) cleanBack.remove();


        // ===== TOMBOL KEMBALI DI BAWAH GRID =====
          const backBtn = document.createElement("button");
          backBtn.className = "btn-back-sub";   // gunakan CSS pink
          backBtn.textContent = "← Kembali";
          backBtn.onclick = goBackToMain;

        // tombol ditempatkan setelah grid
        productGrid.after(backBtn);
    }
      

      // === Data produk  ===
        const produkList = [
        // SKINCARE
        // === 1. Micellar Water / Cleansing Balm ===
        {
          id: "1",
          kategori: "Micellar Water / Cleansing Balm",
          nama: "Garnier Micellar Cleansing Water Pink",
          merk: "Garnier",
          img: "https://i5.walmartimages.com/asr/6209d9c9-e349-4bac-9e8f-430a1ba088b3.084e42c589aa26226a704586f41c85d0.png",
          deskripsi:
            "Membersihkan makeup & kotoran tanpa dibilas, lembut untuk kulit sensitif.",
          harga: "Rp 50.000",
          jenisKulit: "Semua jenis kulit, terutama sensitif",
        },
        {
          id:"2",
          kategori: "Micellar Water / Cleansing Balm",
          nama: "Bioderma Sensibio H2O",
          merk: "Bioderma",
          img: "https://tse4.mm.bing.net/th/id/OIP.pwFjSqbF97zs7lQ4LFSH3AHaHa?cb=12&rs=1&pid=ImgDetMain&o=7&rm=3",
          deskripsi:
            "Micellar water legendaris yang menenangkan kulit sensitif.",
          harga: "Rp 160.000",
          jenisKulit: "Kering & Sensitif",
        },
        {
          id:"3",
          kategori: "Micellar Water / Cleansing Balm",
          nama: "L’Oréal Revitalift Crystal Micellar Water",
          merk: "L’Oréal Paris",
          img: "https://tse3.mm.bing.net/th/id/OIP.kICec1YsHkr7tYhhHk7QKgHaHa?cb=12&w=1000&h=1000&rs=1&pid=ImgDetMain&o=7&rm=3",
          deskripsi:
            "Membersihkan mendalam dengan efek mencerahkan tanpa rasa kering.",
          harga: "Rp 115.000",
          jenisKulit: "Normal & Kusam",
        },
        {
          id:"4",
          kategori: "Micellar Water / Cleansing Balm",
          nama: "Banila Co Clean It Zero Original",
          merk: "Banila Co",
          img: "https://tse2.mm.bing.net/th/id/OIP.VGUoEhfOor_RJpw47htr_AHaHa?cb=12&w=1346&h=1346&rs=1&pid=ImgDetMain&o=7&rm=3",
          deskripsi:
            "Cleansing balm yang melebur di kulit dan membersihkan makeup berat.",
          harga: "Rp 220.000",
          jenisKulit: "Normal & Kering",
        },
        {
          id:"5",
          kategori: "Micellar Water / Cleansing Balm",
          nama: "N'Pure Cica Cleansing Balm",
          merk: "N'Pure",
          img: "https://down-id.img.susercontent.com/file/id-11134207-7r98s-lry5ke6zr2ppee",
          deskripsi:
            "Mengandung Cica untuk menenangkan kulit saat membersihkan makeup.",
          harga: "Rp 145.000",
          jenisKulit: "Sensitif & Berjerawat",
        },

        // === 2. Face Wash / Gentle Cleanser ===
        {
          id:"6",
          kategori: "Face Wash / Gentle Cleanser",
          nama: "Cetaphil Gentle Skin Cleanser",
          merk: "Cetaphil",
          img: "https://tse2.mm.bing.net/th/id/OIP.X9e1NZd3odv3ARNISIxl6QHaHa?cb=12&rs=1&pid=ImgDetMain&o=7&rm=3",
          deskripsi:
            "Pembersih lembut tanpa busa yang tidak mengiritasi kulit.",
          harga: "Rp 120.000",
          jenisKulit: "Kering & Sensitif",
        },
        {
          id:"7",
          kategori: "Face Wash / Gentle Cleanser",
          nama: "CeraVe Hydrating Facial Cleanser",
          merk: "CeraVe",
          img: "https://i5.walmartimages.com/asr/c65b3996-4b1d-4b7b-aeb8-14d6691c4a41.484e97e2d294f451610c34a2bc7a7f16.jpeg",
          deskripsi:
            "Dengan ceramide dan HA, membersihkan tanpa merusak skin barrier.",
          harga: "Rp 150.000",
          jenisKulit: "Kering & Normal",
        },
        {
          id:"8",
          kategori: "Face Wash / Gentle Cleanser",
          nama: "Hada Labo Gokujyun Face Wash",
          merk: "Hada Labo",
          img: "https://cdn1.productnation.co/stg/sites/5/62f4922f74f90.jpg",
          deskripsi:
            "Mengandung Hyaluronic Acid untuk melembapkan kulit setelah mencuci muka.",
          harga: "Rp 55.000",
          jenisKulit: "Normal & Kering",
        },
        {
          id:"9",
          kategori: "Face Wash / Gentle Cleanser",
          nama: "COSRX Low pH Good Morning Gel Cleanser",
          merk: "COSRX",
          img: "https://static.insales-cdn.com/images/products/1/5586/502511058/FoSABBzSGnP9AwRt2KvCvQ.jpg",
          deskripsi:
            "Gel cleanser pH rendah dengan Tea Tree Oil, lembut dan segar.",
          harga: "Rp 140.000",
          jenisKulit: "Berminyak & Berjerawat",
        },
        {
          id:"10",
          kategori: "Face Wash / Gentle Cleanser",
          nama: "Senka Perfect Whip Facial Foam",
          merk: "Senka",
          img: "https://www.tofusecret.com/wp-content/uploads/2019/06/SENKA-Perfect-Whip_2.png",
          deskripsi:
            "Pembersih busa halus dari Jepang, memberikan efek lembut dan bersih.",
          harga: "Rp 75.000",
          jenisKulit: "Normal & Kombinasi",
        },

        // === 3. Hydrating Toner ===
        {
          id:"11",
          kategori: "Hydrating Toner",
          nama: "Hada Labo Gokujyun Lotion",
          merk: "Hada Labo",
          img: "https://ingredio.id/wp-content/uploads/2022/04/Hada-Labo-Gokujyun-Ultimate-Moisturizing-Light-Lotion.png",
          deskripsi:
            "Mengandung 3 jenis Hyaluronic Acid untuk melembapkan kulit secara intensif.",
          harga: "Rp 75.000",
          jenisKulit: "Kering dan sensitif",
        },
        {
          id:"12",
          kategori: "Hydrating Toner",
          nama: "Klairs Supple Preparation Unscented Toner",
          merk: "Klairs",
          img: "https://kbeautycafe.com.ph/wp-content/uploads/2019/03/Klairs-Supple-Preparation-Unscented-Toner.jpg",
          deskripsi:
            "Toner bebas alkohol dan parfum, cocok untuk kulit sensitif.",
          harga: "Rp 250.000",
          jenisKulit: "Sensitif dan kering",
        },
        {
          id:"13",
          kategori: "Hydrating Toner",
          nama: "Pyunkang Yul Essence Toner",
          merk: "Pyunkang Yul",
          img: "https://tse4.mm.bing.net/th/id/OIP.ATrfcnfW8E--IEiyewdjpwHaHa?cb=12&rs=1&pid=ImgDetMain&o=7&rm=3",
          deskripsi:
            "Essence toner dengan 91% Milk Vetch Root Extract yang menenangkan kulit.",
          harga: "Rp 180.000",
          jenisKulit: "Kering dan kombinasi",
        },
        {
          id:"14",
          kategori: "Hydrating Toner",
          nama: "Somethinc HYALuronic9+ Advanced B5 Toner",
          merk: "Somethinc",
          img: "https://d2qjkwm11akmwu.cloudfront.net/products/289015_28-5-2021_16-59-55-1665837460.webp",
          deskripsi:
            "Toner dengan 9 jenis Hyaluronic Acid & Vitamin B5 untuk hidrasi optimal.",
          harga: "Rp 110.000",
          jenisKulit: "Semua jenis kulit",
        },
        {
          id:"15",
          kategori: "Hydrating Toner",
          nama: "Laneige Cream Skin Refiner",
          merk: "Laneige",
          img: "https://assets.myntassets.com/h_200,w_200,c_fill,g_auto/h_1440,q_100,w_1080/v1/assets/images/14846906/2023/2/27/b76829c1-4787-454c-abb0-0a5940c161b21677485487392-LANEIGE-Cream-Skin-Toner--Moisturiser-50-ml-6441677485487115-1.jpg",
          deskripsi:
            "Gabungan toner dan moisturizer yang melembapkan seperti krim.",
          harga: "Rp 450.000",
          jenisKulit: "Kering dan dehidrasi",
        },

        // === 4. Soothing Toner ===
        {
          id:"16",
          kategori: "Soothing Toner",
          nama: "N’Pure Cica Series Toner",
          merk: "N’Pure",
          img: "https://www.beautyhaul.com/assets/uploads/products/thumbs/800x800/WEBSITE-SLIDE_1.-_(43)_.png",
          deskripsi:
            "Mengandung Centella Asiatica & Green Tea untuk menenangkan kulit berjerawat.",
          harga: "Rp 90.000",
          jenisKulit: "Berjerawat dan sensitif",
        },
        {
          id:"17",
          kategori: "Soothing Toner",
          nama: "Some By Mi AHA BHA PHA Miracle Toner",
          merk: "Some By Mi",
          img: "https://tse1.mm.bing.net/th/id/OIP.tz6SdqyCD9z_S6VmxBHPQwHaHa?w=199&h=199&c=7&r=0&o=7&cb=12&dpr=1.5&pid=1.7&rm=3",
          deskripsi: "Toner eksfoliasi ringan dengan efek menenangkan jerawat.",
          harga: "Rp 150.000",
          jenisKulit: "Berminyak dan berjerawat",
        },
        {
          id:"18",
          kategori: "Soothing Toner",
          nama: "Emina Skin Buddy Soothing Toner",
          merk: "Emina",
          img: "https://tse4.mm.bing.net/th/id/OIP.I-KA3cU9Fk6dJgkBsNlPBQHaHa?w=181&h=182&c=7&r=0&o=7&cb=12&dpr=1.5&pid=1.7&rm=3",
          deskripsi:
            "Formulasi lembut dengan ekstrak Aloe Vera untuk menenangkan kulit.",
          harga: "Rp 40.000",
          jenisKulit: "Semua jenis kulit, terutama sensitif",
        },
        {
          id:"19",
          kategori: "Soothing Toner",
          nama: "The Originote Cica & Ceramide Toner",
          merk: "The Originote",
          img: "https://tse2.mm.bing.net/th/id/OIP.g3QMuHd1uI9FYatRrRw68gHaHa?o=7&cb=12rm=3&rs=1&pid=ImgDetMain&o=7&rm=3",
          deskripsi:
            "Menjaga kelembapan sekaligus menenangkan iritasi kulit ringan.",
          harga: "Rp 75.000",
          jenisKulit: "Kombinasi dan sensitif",
        },
        {
          id:"20",
          kategori: "Soothing Toner",
          nama: "Benton Aloe BHA Skin Toner",
          merk: "Benton",
          img: "https://i0.wp.com/seouloftokyo.co.za/wp-content/uploads/2019/10/Benton-Aloe-BHA-Skin-Toner-1.jpg?fit=1500,1500&ssl=1",
          deskripsi:
            "Mengandung Aloe Vera dan BHA alami untuk menenangkan sekaligus membersihkan pori.",
          harga: "Rp 180.000",
          jenisKulit: "Berminyak dan berjerawat",
        },

        // === 5. Brightening Serum ===
        {
          id:"21",
          kategori: "Brightening Serum",
          nama: "The Ordinary Niacinamide 10% + Zinc 1%",
          merk: "The Ordinary",
          img: "https://cdn.shopify.com/s/files/1/2626/0488/products/Untitled-2.jpg?v=1568866367",
          deskripsi:
            "Serum untuk mengontrol minyak berlebih dan mengurangi jerawat ringan.",
          harga: "Rp 160.000",
          jenisKulit: "Berminyak dan berjerawat",
        },
        {
          id:"22",
          kategori: "Brightening Serum",
          nama: "Somethinc Niacinamide + Moisture Beet Serum",
          merk: "Somethinc",
          img: "https://image.femaledaily.com/dyn/640/images/prod-pics/product_1611116071_PackShot_N_800x800.jpg",
          deskripsi:
            "Menjaga kelembapan sekaligus bantu mencerahkan kulit kusam.",
          harga: "Rp 115.000",
          jenisKulit: "Kombinasi dan kusam",
        },
        {
          id:"23",
          kategori: "Brightening Serum",
          nama: "Skintific 10% Niacinamide Brightening Serum",
          merk: "Skintific",
          img: "https://cdn.shopify.com/s/files/1/0647/7244/0300/products/51P-v-kSeYL._SL1500_5000x.jpg?v=1666076025",
          deskripsi:
            "Mencerahkan kulit dan mengurangi noda hitam dengan tekstur ringan.",
          harga: "Rp 120.000",
          jenisKulit: "Semua jenis kulit",
        },
        {
          id:"24",
          kategori: "Brightening Serum",
          nama: "Avoskin Your Skin Bae Retinol 0.5%",
          merk: "Avoskin",
          img: "https://www.beautyhaul.com/assets/uploads/products/thumbs/400x400/Flatlay-Beauty-Haul_Retinol-Ampoule_2.jpg",
          deskripsi:
            "Membantu regenerasi kulit dan mengurangi tanda penuaan dini.",
          harga: "Rp 135.000",
          jenisKulit: "Kering dan matang",
        },
        {
          id:"25",
          kategori: "Brightening Serum",
          nama: "Wardah Renew You Anti Aging Intensive Serum",
          merk: "Wardah",
          img: "https://www.wardahbrunei.com/wp-content/uploads/2023/04/e9ad1d37-5131-4e0d-bd25-cd565e0d94e0-.png",
          deskripsi:
            "Serum dengan ekstrak Peptide untuk menjaga elastisitas kulit.",
          harga: "Rp 130.000",
          jenisKulit: "Matang dan kering",
        },

        // === 6. Exfoliating Toner  ===
        {
          id:"26",
          kategori: "Exfoliating Toner",
          nama: "Avoskin Miraculous Refining Toner",
          merk: "Avoskin",
          img: "https://www.beautyhaul.com/assets/uploads/products/thumbs/400x400/Flatlay-Beauty-Haul_Refining-Toner_2.jpg",
          deskripsi:
            "Toner eksfoliasi dengan AHA BHA dan Niacinamide untuk memperbaiki tekstur kulit.",
          harga: "Rp 135.000",
          jenisKulit: "Kombinasi dan kusam",
        },
        {
          id:"27",
          kategori: "Exfoliating Toner",
          nama: "The Ordinary Glycolic Acid 7% Toning Solution",
          merk: "The Ordinary",
          img: "https://tse2.mm.bing.net/th/id/OIP.Nsx4ikLE6tHoXv5xKGKSPwHaHa?cb=12&w=1200&h=1200&rs=1&pid=ImgDetMain&o=7&rm=3",
          deskripsi:
            "Membantu mengangkat sel kulit mati dan membuat kulit tampak cerah.",
          harga: "Rp 160.000",
          jenisKulit: "Normal dan kusam",
        },
        {
          id:"28",
          kategori: "Exfoliating Toner",
          nama: "COSRX AHA/BHA Clarifying Treatment Toner",
          merk: "COSRX",
          img: "https://m.media-amazon.com/images/I/618OlEn9xML.SL1500.jpg",
          deskripsi: "Membantu eksfoliasi lembut tanpa membuat kulit iritasi.",
          harga: "Rp 175.000",
          jenisKulit: "Berminyak dan berjerawat",
        },
        {
          id:"29",
          kategori: "Exfoliating Toner",
          nama: "Somethinc Glow Maker AHA BHA PHA Toner",
          merk: "Somethinc",
          img: "https://tse1.mm.bing.net/th/id/OIP.cT1qbd6AUbWTBzVT64MDdQHaHa?cb=12&rs=1&pid=ImgDetMain&o=7&rm=3",
          deskripsi: "Toner eksfoliasi lokal dengan hasil halus & glowing.",
          harga: "Rp 120.000",
          JenisKulit: "Kombinasi dan kusam",
        },
        {
          id:"30",
          kategori: "Exfoliating Toner",
          nama: "Paula’s Choice Skin Perfecting 2% BHA Liquid",
          merk: "Paula’s Choice",
          img: "https://www.spacenk.com/on/demandware.static/-/Sites-spacenkmastercatalog/default/dw79f1addc/products/PAULAS/UK200026809_PAULAS.jpg",
          deskripsi:
            "Eksfoliator kultus dengan salicylic acid untuk membersihkan pori.",
          harga: "Rp 480.000",
          jenisKulit: "Berminyak dan berjerawat",
        },

        // === 7. Hydrating Moisturizer ===
        {
          id:"31",
          kategori: "Hydrating Moisturizer",
          nama: "CeraVe Moisturizing Cream",
          merk: "CeraVe",
          img: "https://tse2.mm.bing.net/th/id/OIP.e9AGYJMN8CjBeeGovHzgfAHaHa?cb=12&w=800&h=800&rs=1&pid=ImgDetMain&o=7&rm=3",
          deskripsi:
            "Pelembap dengan Ceramide dan Hyaluronic Acid menjaga skin barrier.",
          harga: "Rp 160.000",
          jenisKulit: "Kering dan sensitif",
        },
        {
          id:"32",
          kategori: "Hydrating Moisturizer",
          nama: "Skintific 5X Ceramide Barrier Moisturizer Gel",
          merk: "Skintific",
          img: "https://th.bing.com/th/id/R.384921a3f3f7c1fc50b0b709160a1c87?rik=vN1uP7QYvMh54g&riu=http%3a%2f%2fskintific.com%2fcdn%2fshop%2ffiles%2fs-05_226cc4d0-2a88-423f-aaa9-2106da190332.jpg%3fv%3d1713502577%26width%3d2048&ehk=4Q7GnWGdERR%2fDdckCJJgqTB86gKnWw4MLFdXpPfg6cA%3d&risl=&pid=ImgRaw&r=0",
          deskripsi: "Membantu memperbaiki skin barrier dan menghidrasi kulit.",
          harga: "Rp 130.000",
          jenisKulit: "Kombinasi dan sensitif",
        },
        {
          id:"33",
          kategori: "Hydrating Moisturizer",
          nama: "Neutrogena Hydro Boost Water Gel",
          merk: "Neutrogena",
          img: "https://m.media-amazon.com/images/I/71ICfUvvEyL.SL1500.jpg",
          deskripsi:
            "Gel pelembap ringan dengan Hyaluronic Acid untuk hidrasi sepanjang hari.",
          harga: "Rp 155.000",
          jenisKulit: "Berminyak dan kombinasi",
        },
        {
          id:"34",
          kategori: "Hydrating Moisturizer",
          nama: "The Originote Hyalucera Moisturizer",
          merk: "The Originote",
          img: "https://down-id.img.susercontent.com/file/id-11134207-7qul2-lhgc765s5q1q70",
          deskripsi:
            "Pelembap lokal dengan Hyaluronic Acid dan Ceramide untuk kulit lembap sehat.",
          harga: "Rp 90.000",
          jenisKulit: "Kering dan kombinasi",
        },
        {
          id:"35",
          kategori: "Hydrating Moisturizer",
          nama: "Laneige Water Bank Blue Hyaluronic Cream",
          merk: "Laneige",
          img: "https://th.bing.com/th/id/R.e41d257d89b519d63f88239661348abf?rik=POYbo2tOtQkTlA&riu=http%3a%2f%2fwww.kbeautymakeup.com%2fcdn%2fshop%2fproducts%2fproduct_images_1705493358.s2743136-main-zoom1709605942.png%3fv%3d1710202382&ehk=wBh2rOeymWLOtll75gjOZ73xjEIy2Cn69PBuXT3HPu0%3d&risl=&pid=ImgRaw&r=0",
          deskripsi:
            "Memberikan hidrasi intens dengan tekstur creamy yang cepat menyerap.",
          harga: "Rp 480.000",
          jenisKulit: "Kering dan dehidrasi",
        },

        // === 8. Sunscreen ===
        {
          id:"36",
          kategori: "Sunscreen",
          nama: "Biore UV Aqua Rich Watery Essence SPF 50+ PA++++",
          merk: "Biore",
          img: "https://tse1.mm.bing.net/th/id/OIP.1Y42PwDQqNlhAmw5h_5kmQHaHa?cb=12&w=500&h=500&rs=1&pid=ImgDetMain&o=7&rm=3",
          deskripsi:
            "Sunscreen ringan berbasis air yang cepat menyerap tanpa whitecast.",
          harga: "Rp 130.000",
          jenisKulit: "Berminyak dan kombinasi",
        },
        {
          id:"37",
          kategori: "Sunscreen",
          nama: "Emina Sun Protection SPF 30 PA+++",
          merk: "Emina",
          img: "https://res-2.cloudinary.com/dk0z4ums3/image/upload/c_scale,h_500,w_500/v1/production/pharmacy/products/1605599573_3000269_1",
          deskripsi: "Sunscreen ringan yang cocok untuk penggunaan harian.",
          harga: "Rp 40.000",
          jenisKulit: "Semua jenis kulit",
        },
        {
          id:"38",
          kategori: "Sunscreen",
          nama: "Wardah UV Shield SPF 50 Aqua Fresh Essence",
          merk: "Wardah",
          img: "https://tse2.mm.bing.net/th/id/OIP.hTNACJtmrzWMwZuFwFSV3gHaHa?cb=12&rs=1&pid=ImgDetMain&o=7&rm=3",
          deskripsi: "Perlindungan tinggi dengan sensasi segar dan lembap.",
          harga: "Rp 60.000",
          jenisKulit: "Kering dan kombinasi",
        },
        {
          id:"39",
          kategori: "Sunscreen",
          nama: "Skin Aqua UV Moisture Milk SPF 50 PA+++",
          merk: "Skin Aqua",
          img: "https://diary.marshabeauty.com/media/article_images/3104/Skin_Aqua_UV_Moisture_Milk_SPF_50_PA_.jpg",
          deskripsi:
            "Melembapkan dan melindungi kulit dari sinar UV dengan tekstur ringan.",
          harga: "Rp 65.000",
          jenisKulit: "Kombinasi dan sensitif",
        },
        {
          id:"40",
          kategori: "Sunscreen",
          nama: "Azarine Hydrasoothe Sunscreen Gel SPF45++",
          merk: "Azarine",
          img: "https://down-id.img.susercontent.com/file/5233fe13c9a18e4875f8d67d751bf1f2",
          deskripsi: "Sunscreen gel lokal tanpa whitecast dan tidak lengket.",
          harga: "Rp 65.000",
          jenisKulit: "Berminyak dan sensitif",
        },

        // === 9. Sheet Mask / Masker Wajah ===
        {
          id:"41",
          kategori: "Sheet Mask / Masker Wajah",
          nama: "Mediheal N.M.F Aquaring Ampoule Mask",
          merk: "Mediheal",
          img: "https://tse3.mm.bing.net/th/id/OIP.vD-dTBG3womSPy9JFkELfAHaHa?o=7&cb=12rm=3&rs=1&pid=ImgDetMain&o=7&rm=3",
          deskripsi:
            "Sheet mask dengan Hyaluronic Acid untuk melembapkan intensif.",
          harga: "Rp 25.000",
          jenisKulit: "Kering dan dehidrasi",
        },
        {
          id:"42",
          kategori: "Sheet Mask / Masker Wajah",
          nama: "Garnier Serum Mask Sakura White",
          merk: "Garnier",
          img: "https://dhz27qxctdo0r.cloudfront.net/images/scale/4x/b5b02148699196ab37e82993daeda06e.webp",
          deskripsi: "Memberikan efek cerah alami dan kulit tampak segar.",
          harga: "Rp 20.000",
          jenisKulit: "Normal dan kusam",
        },
        {
          id:"43",
          kategori: "Sheet Mask / Masker Wajah",
          nama: "Some By Mi Real Cica Mask",
          merk: "Some By Mi",
          img: "https://www.masksheets.com/cdn/shop/files/sbm_real_cica_mask_1024x1024.png?v=1734038969",
          deskripsi:
            "Menenangkan kulit iritasi dan membantu memperbaiki tekstur.",
          harga: "Rp 30.000",
          jenisKulit: "Sensitif dan berjerawat",
        },
        {
          id:"44",
          kategori: "Sheet Mask / Masker Wajah",
          nama: "Emina Bright Stuff Essence Sheet Mask",
          merk: "Emina",
          img: "https://down-id.img.susercontent.com/file/9897059eafe98084eb3e716b6f10249a",
          deskripsi: "Mencerahkan kulit wajah kusam dengan Niacinamide.",
          harga: "Rp 18.000",
          jenisKulit: "Semua jenis kulit",
        },
        {
          id:"45",
          kategori: "Sheet Mask / Masker Wajah",
          nama: "Innisfree My Real Squeeze Mask – Green Tea",
          merk: "Innisfree",
          img: "https://koreanmartbd.com/wp-content/uploads/2022/09/21-Innisfree-My-real-squeeze-mask-Green-Tea-20ml.jpg",
          deskripsi: "Memberikan hidrasi alami dan menenangkan kulit.",
          harga: "Rp 28.000",
          jenisKulit: "Kombinasi dan sensitif",
        },

        // === 10. Face Oil ===
        {
          id:"46",
          kategori: "Face Oil",
          nama: "The Ordinary 100% Organic Rosehip Seed Oil",
          merk: "The Ordinary",
          img: "https://cdn.shopify.com/s/files/1/2626/0488/products/the_ordinary_100_organic_cold-pressed_rosehip_seed_oil_2.jpg?v=1576486656",
          deskripsi: "Minyak alami kaya vitamin A & C untuk regenerasi kulit.",
          harga: "Rp 190.000",
          jenisKulit: "Kering dan kusam",
        },
        {
          id:"47",
          kategori: "Face Oil",
          nama: "Sensatia Botanicals Neroli Blossom Facial Oil",
          merk: "Sensatia Botanicals",
          img: "https://tse2.mm.bing.net/th/id/OIP.Mz8V_nE7CoffaGFW_DzvTwHaHa?cb=12&rs=1&pid=ImgDetMain&o=7&rm=3",
          deskripsi: "Melembapkan tanpa menyumbat pori dengan aroma alami.",
          harga: "Rp 180.000",
          jenisKulit: "Normal dan kering",
        },
        {
          id:"48",
          kategori: "Face Oil",
          nama: "Bio-Oil Skincare Oil",
          merk: "Bio-Oil",
          img: "https://tse2.mm.bing.net/th/id/OIP.qp2MtTkDHj3Tco6qPPx9BAHaHa?cb=12&rs=1&pid=ImgDetMain&o=7&rm=3",
          deskripsi:
            "Membantu menyamarkan bekas luka dan warna kulit tidak merata.",
          harga: "Rp 90.000",
          jenisKulit: "Kering dan kombinasi",
        },
        {
          id:"49",
          kategori: "Face Oil",
          nama: "Wardah Pure Olive Oil",
          merk: "Wardah",
          img: "https://down-id.img.susercontent.com/file/9aa69a60bbb199946de8784b41484bd5",
          deskripsi:
            "Minyak alami multifungsi untuk melembapkan kulit dan rambut.",
          harga: "Rp 45.000",
          jenisKulit: "Kering dan sensitif",
        },
        {
          id:"50",
          kategori: "Face Oil",
          nama: "Sunday Riley Luna Sleeping Night Oil",
          merk: "Sunday Riley",
          img: "https://tse4.mm.bing.net/th/id/OIP.Phdp3r1QVVO40ZFtEX61zgHaHa?cb=12&rs=1&pid=ImgDetMain&o=7&rm=3",
          deskripsi:
            "Mengandung retinol dan blue tansy untuk peremajaan kulit malam hari.",
          harga: "Rp 1.200.000",
          jenisKulit: "Matang dan kering",
        },

        // === 11. Eye Cream ===
        {
          id:"51",
          kategori: "Eye Cream",
          nama: "The Inkey List Caffeine Eye Cream",
          merk: "The Inkey List",
          img: "https://th.bing.com/th/id/R.45c0d8f916f7f67f39a9d0039f6a6920?rik=czD5Q0Yt3BfpoQ&riu=http%3a%2f%2ffantasticlook.al%2fcdn%2fshop%2ffiles%2fCaffeineEyeCream1.png%3fv%3d1683040635&ehk=P2u1PG9DfvAd3foIeLOfdtNgGZVw4nAfW8PpGYO1AYk%3d&risl=&pid=ImgRaw&r=0",
          deskripsi:
            "Membantu mengurangi bengkak dan lingkar hitam di bawah mata.",
          harga: "Rp 180.000",
          jenisKulit: "Semua jenis kulit",
        },
        {
          id:"52",
          kategori: "Eye Cream",
          nama: "Avoskin Intensive Nourishing Eye Cream",
          merk: "Avoskin",
          img: "https://diary.marshabeauty.com/media/review_images/Avoskin_Intensive_Nourishing_Eye_Cream.jpg",
          deskripsi: "Kaya antioksidan untuk melembapkan area bawah mata.",
          harga: "Rp 130.000",
          jenisKulit: "Kering dan matang",
        },
        {
          id:"53",
          kategori: "Eye Cream",
          nama: "L’Oreal Paris Revitalift Eye Cream",
          merk: "L’Oreal",
          img: "https://m.media-amazon.com/images/I/71IGq4v0yHL.jpg",
          deskripsi:
            "Mengencangkan kulit area mata dan mengurangi kerutan halus.",
          harga: "Rp 250.000",
          jenisKulit: "Matang dan kering",
        },
        {
          id:"54",
          kategori: "Eye Cream",
          nama: "Skintific Eye Cream with Peptide",
          merk: "Skintific",
          img: "https://tse1.mm.bing.net/th/id/OIP.BhMcUBDfNp1QLQspIUFv6QHaHa?cb=12&rs=1&pid=ImgDetMain&o=7&rm=3",
          deskripsi:
            "Mengurangi tampilan mata lelah dan meningkatkan elastisitas kulit.",
          harga: "Rp 145.000",
          jenisKulit: "Kombinasi dan matang",
        },
        {
          id:"55",
          kategori: "Eye Cream",
          nama: "Wardah Renew You Eye Cream",
          merk: "Wardah",
          img: "https://image.femaledaily.com/dyn/640/images/prod-pics/product_1679476055_PDP_TEMPLA_800x800.jpg",
          deskripsi: "Menutrisi kulit halus di sekitar mata agar tampak segar.",
          harga: "Rp 95.000",
          jenisKulit: "Normal dan kering",
        },

        // === 12. Hydrating Serum / Essence ===
        {
          id:"56",
          kategori: "Hydrating Serum / Essence",
          nama: "The Ordinary Hyaluronic Acid 2% + B5",
          merk: "The Ordinary",
          img: "https://tse4.mm.bing.net/th/id/OIP.2uoRniy368F3IBQSIAY15QAAAA?cb=12&rs=1&pid=ImgDetMain&o=7&rm=3",
          deskripsi:
            "Serum ringan dengan hyaluronic acid untuk melembapkan kulit hingga ke lapisan dalam.",
          harga: "Rp 180.000",
          jenisKulit: "Semua Jenis Kulit",
        },
        {
          id:"57",
          kategori: "Hydrating Serum / Essence",
          nama: "Somethinc Hyaluronic B5 Serum",
          merk: "Somethinc",
          img: "https://tse3.mm.bing.net/th/id/OIP.IHGQZVmURlbZxv8aZ19-HwHaHa?cb=12&rs=1&pid=ImgDetMain&o=7&rm=3",
          deskripsi:
            "Serum lokal dengan 3 tipe hyaluronic acid yang melembapkan tanpa rasa lengket.",
          harga: "Rp 115.000",
          jenisKulit: "Kering, Sensitif, Normal",
        },
        {
          id:"58",
          kategori: "Hydrating Serum / Essence",
          nama: "Hada Labo Gokujyun Premium Lotion",
          merk: "Hada Labo",
          img: "https://cdn.shopify.com/s/files/1/0071/4653/7026/products/buy-rohto-hada-labo-gokujyun-premium-hyaluronic-acid-lotion-170ml-renew-2020-edition-at-lila-beauty-korean-and-japanese-beauty-skin-care-596973.jpg?v=1636559007",
          deskripsi:
            "Essence super lembap dengan 7 jenis hyaluronic acid untuk menjaga elastisitas kulit.",
          harga: "Rp 140.000",
          jenisKulit: "Kering & Sensitif",
        },
        {
          id:"59",
          kategori: "Hydrating Serum / Essence",
          nama: "Laneige Water Bank Blue Hyaluronic Serum",
          merk: "Laneige",
          img: "https://tse3.mm.bing.net/th/id/OIP.CJRueNmAQxrND69aMAUh2AHaHa?cb=12&w=800&h=800&rs=1&pid=ImgDetMain&o=7&rm=3",
          deskripsi:
            "Serum bertekstur ringan yang memberi hidrasi intens dan memperkuat skin barrier.",
          harga: "Rp 550.000",
          jenisKulit: "Normal, Kering, Kombinasi",
        },
        {
          id:"60",
          kategori: "Hydrating Serum / Essence",
          nama: "Avoskin Your Skin Bae Hyacross + Green Tea",
          merk: "Avoskin",
          img: "https://lzd-img-global.slatic.net/g/p/16cab0c895aacc617eb38840fc91f410.png_720x720q80.png",
          deskripsi:
            "Kombinasi hyaluronic acid dan green tea untuk hidrasi optimal sekaligus menenangkan kulit.",
          harga: "Rp 149.000",
          jenisKulit: "Kering, Sensitif, Kombinasi",
        },

        // === 13. Exfoliating Mask ===
        {
          id:"81",
          kategori: "Exfoliating Mask",
          nama: "The Ordinary AHA 30% + BHA 2% Peeling Solution",
          merk: "The Ordinary",
          img: "https://wardobie.com/wp-content/uploads/2024/09/The-ordinary-peeling-solution-1.png",
          deskripsi:
            "Masker eksfoliasi intensif untuk memperbaiki tekstur dan mencerahkan kulit.",
          harga: "Rp 170.000",
          jenisKulit: "Kombinasi dan kusam",
        },
        {
          id:"82",
          kategori: "Exfoliating Mask",
          nama: "Skintific Mugwort Anti Pores Clay Mask",
          merk: "Skintific",
          img: "https://th.bing.com/th/id/R.276248a236cfb5387cbd1c283a564909?rik=%2fAuSSqjfhIkwLw&riu=http%3a%2f%2fbinibeauty.com%2fcdn%2fshop%2ffiles%2fskintific-mugwort-acne-claymask-55g-binibeauty-1.jpg%3fv%3d1737693507&ehk=ZjpM80X6oi2rxwBW4OHVj1Pfh5IxLjlqnWIPbrNXt%2bk%3d&risl=&pid=ImgRaw&r=0",
          deskripsi:
            "Membersihkan pori dan mengontrol minyak tanpa membuat kulit kering.",
          harga: "Rp 120.000",
          jenisKulit: "Berminyak dan berjerawat",
        },
        {
          id:"83",
          kategori: "Exfoliating Mask",
          nama: "Freeman Charcoal & Black Sugar Mask",
          merk: "Freeman",
          img: "https://tse1.mm.bing.net/th/id/OIP.rnUqMjoTzCP5sVd8wlxpwAHaHa?cb=12&w=1500&h=1500&rs=1&pid=ImgDetMain&o=7&rm=3",
          deskripsi: "Eksfoliasi lembut dengan efek detoks untuk kulit kusam.",
          harga: "Rp 90.000",
          jenisKulit: "Normal dan kusam",
        },
        {
          id:"84",
          kategori: "Exfoliating Mask",
          nama: "Azarine C White Clay Mask",
          merk: "Azarine",
          img: "https://lzd-img-global.slatic.net/g/p/2324dab38b802a7a50f058eb62655f5c.jpg_720x720q80.jpg",
          deskripsi: "Membersihkan wajah dan mencerahkan kulit kusam.",
          harga: "Rp 60.000",
          jenisKulit: "Kombinasi dan kusam",
        },
        {
          id:"85",
          kategori: "Exfoliating Mask",
          nama: "Innisfree Super Volcanic Pore Clay Mask",
          merk: "Innisfree",
          img: "https://skinsort.com/rails/active_storage/representations/proxy/eyJfcmFpbHMiOnsibWVzc2FnZSI6IkJBaHBBNGdsRFE9PSIsImV4cCI6bnVsbCwicHVyIjoiYmxvYl9pZCJ9fQ==--19eb5a9aa44f2d4dbc3d77bb6984413fca86e24e/eyJfcmFpbHMiOnsibWVzc2FnZSI6IkJBaDdDRG9MWm05eWJXRjBPZ2wzWldKd09oUnlaWE5wZW1WZmRHOWZiR2x0YVhSYkIya0M2QU5wQXVnRE9ncHpZWFpsY25zR09neHhkV0ZzYVhSNWFVcz0iLCJleHAiOm51bGwsInB1ciI6InZhcmlhdGlvbiJ9fQ==--de5ec8f4d87208741dc6d32ada91b5aaba79d3a6/IF_V-CM_PDP_01_Packshot_2024_1080x1080_cbbd6762-1ece-4aaa-a06b-0fb4290b37c8_1080x.jpg",
          deskripsi: "Menyerap minyak berlebih dan menghaluskan kulit wajah.",
          harga: "Rp 180.000",
          jenisKulit: "Berminyak dan kombinasi",
        },

        // === 14. Spot Treatment ===
        {
          id:"126",
          kategori: "Spot Treatment / Acne Care",
          nama: "Mario Badescu Drying Lotion",
          merk: "Mario Badescu",
          img: "https://i5.walmartimages.com/seo/Mario-Badescu-Skin-Care-Acne-Treatment-Drying-Lotion-3-oz_a9949d7d-5cb6-48d3-8c5b-9b5e3676d1c5.ce48a7c0d670af9165fa90f8c453ed91.jpeg",
          deskripsi:
            "Mengeringkan jerawat dengan cepat menggunakan sulfur dan calamine.",
          harga: "Rp 240.000",
          jenisKulit: "Berjerawat dan berminyak",
        },
        {
          id:"127",
          kategori: "Spot Treatment / Acne Care",
          nama: "Avoskin Your Skin Bae Salicylic Acid 2%",
          merk: "Avoskin",
          img: "https://diary.marshabeauty.com/media/review_images/Avoskin-Your-Skin-Bae-Salicylic-Acid-2--Zinc-Serum_p31yLPg.jpg",
          deskripsi: "Meredakan jerawat dan mencegah peradangan baru.",
          harga: "Rp 120.000",
          jenisKulit: "Berminyak dan berjerawat",
        },
        {
          id:"128",
          kategori: "Spot Treatment / Acne Care",
          nama: "Some By Mi Bye Bye Blemish Spot Cream",
          merk: "Some By Mi",
          img: "https://skincarebd.com/wp-content/uploads/2020/09/some-by-mi-bye-bye-blemish-vita-tox-brightening-bubble-cleanser.jpg",
          deskripsi:
            "Mengandung Centella dan Tea Tree untuk meredakan jerawat aktif.",
          harga: "Rp 140.000",
          jenisKulit: "Berjerawat",
        },
        {
          id:"129",
          kategori: "Spot Treatment / Acne Care",
          nama: "La Roche-Posay Effaclar Duo+",
          merk: "La Roche-Posay",
          img: "https://tse1.mm.bing.net/th/id/OIP.Ty2r_Iof3PUMCMvq46sphAHaHa?cb=12&rs=1&pid=ImgDetMain&o=7&rm=3",
          deskripsi: "Mengurangi noda dan mempercepat pemulihan kulit.",
          harga: "Rp 350.000",
          jenisKulit: "Berminyak dan sensitif",
        },
        {
          id:"130",
          kategori: "Spot Treatment / Acne Care",
          nama: "Whitelab Acne Spot Treatment Gel",
          merk: "Whitelab",
          img: "https://images.soco.id/ce6e49b2-f838-483a-8c0c-2863f109c105-.jpg",
          deskripsi:
            "Gel ringan untuk menenangkan jerawat dan mengurangi kemerahan.",
          harga: "Rp 80.000",
          jenisKulit: "Berjerawat dan kombinasi",
        },

        // === 15. Soothing/ Acne Serum ===
        {
          id:"131",
          kategori: "Soothing / Acne Serum",
          nama: "N'Pure Cica Acne Serum",
          merk: "N'Pure",
          img: "https://images.soco.id/063ffce4-0bad-4471-b8cc-1ff36bd5fe74-.jpg",
          deskripsi:
            "Serum dengan Centella Asiatica dan Zinc untuk menenangkan kulit berjerawat.",
          harga: "Rp 95.000",
          jenisKulit: "Berjerawat dan sensitif",
        },
        {
          id:"132",
          kategori: "Soothing / Acne Serum",
          nama: "Somethinc Calm Down! Pore Clarifying Serum",
          merk: "Somethinc",
          img: "https://tse4.mm.bing.net/th/id/OIP.pcf1cD_HIB2goXaVkzFqiwHaHb?w=201&h=202&c=7&r=0&o=7&cb=ucfimg2&dpr=1.5&pid=1.7&rm=3&ucfimg=1",
          deskripsi:
            "Mengandung Niacinamide & Tea Tree untuk meredakan jerawat tanpa membuat kering.",
          harga: "Rp 115.000",
          jenisKulit: "Berminyak dan berjerawat",
        },
        {
          id:"133",
          kategori: "Soothing / Acne Serum",
          nama: "Skintific 2% Salicylic Acid Anti Acne Serum",
          merk: "Skintific",
          img: "https://www.konvy.com/static/team/2024/0412/17128916103976_600x600.jpg",
          deskripsi:
            "Menekan peradangan jerawat dan membersihkan pori tersumbat.",
          harga: "Rp 130.000",
          jenisKulit: "Berminyak dan berjerawat",
        },
        {
          id:"134",
          kategori: "Soothing / Acne Serum",
          nama: "Avoskin Your Skin Bae Salicylic Acid 2% + Zinc",
          merk: "Avoskin",
          img: "https://diary.marshabeauty.com/media/review_images/Avoskin-Your-Skin-Bae-Salicylic-Acid-2--Zinc-Serum_p31yLPg.jpg",
          deskripsi: "Membantu mengontrol sebum dan mengurangi jerawat aktif.",
          harga: "Rp 135.000",
          jenisKulit: "Berminyak dan kombinasi",
        },
        {
          id:"135",
          kategori: "Soothing / Acne Serum",
          nama: "The Originote Acne Care Serum",
          merk: "The Originote",
          img: "https://down-my.img.susercontent.com/file/id-11134207-7r98z-ll6239lkufiq16",
          deskripsi:
            "Serum lokal dengan Tea Tree dan Zinc untuk kulit berjerawat.",
          harga: "Rp 80.000",
          jenisKulit: "Berjerawat dan sensitif",
        },

        // MAKEUP
        // === 1. Foundation ===
        {
          id:"136",
          kategori: "Foundation - Cool",
          nama: "Maybelline Fit Me Matte + Poreless 110",
          merk: "Maybelline",
          img: "https://image.hsv-tech.io/0x1900/bbx/maybelline_fit_me_matte_poreless_110_6c23dda74fa04e59946f54cea1b2ff37.png",
          deskripsi: "Foundation dengan tone cool, hasil matte natural.",
          harga: "Rp 110.000",
          jenisKulit: "Normal, Berminyak"
        },
        {
          id:"137",
          kategori: "Foundation - Cool",
          nama: "Revlon ColorStay 150 Buff",
          merk: "Revlon",
          img: "https://head2toes.ae/wp-content/uploads/2021/09/Untitled-1-18-5.jpg",
          deskripsi: "Foundation long-wear untuk kulit kombinasi/berminyak.",
          harga: "Rp 165.000",
          jenisKulit: "Kombinasi, Berminyak"
        },
        {
          id:"138",
          kategori: "Foundation - Cool",
          nama: "L'Oréal Infallible 102",
          merk: "L'Oréal",
          img: "https://tse1.mm.bing.net/th/id/OIP.5uda03wo6y5q8VDTp3P5fQAAAA?cb=ucfimg2&ucfimg=1&rs=1&pid=ImgDetMain&o=7&rm=3",
          deskripsi: "Full coverage dengan hasil matte tahan lama.",
          harga: "Rp 145.000",
          jenisKulit: "Normal–Berminyak"
        },
        {
          id:"139",
          kategori: "Foundation - Cool",
          nama: "Wardah Colorfit Matte 11 Cool",
          merk: "Wardah",
          img: "https://www.cekhalal.id/wp-content/uploads/2025/03/CEK-HALAL-Wardah-Colorfit-Matte-Foundation-11C-Pink-Fair-BPOM.jpg",
          deskripsi: "Foundation matte ringan untuk sehari-hari.",
          harga: "Rp 72.000",
          jenisKulit: "Normal, Berminyak"
        },
        {
          id:"140",
          kategori: "Foundation - Cool",
          nama: "Make Over Powerstay Liquid 20 Cool",
          merk: "Make Over",
          img: "https://www.wardahbrunei.com/wp-content/uploads/2023/03/6caf4115051dc1995ee6beaea2e6de8615fa0c8b-1000x1000.jpg",
          deskripsi: "Foundation tahan 12 jam dengan coverage sedang.",
          harga: "Rp 175.000",
          jenisKulit: "Semua"
        },
        {
          id:"141",
          kategori: "Foundation - Medium",
          nama: "Maybelline Fit Me 220 Natural Beige",
          merk: "Maybelline",
          img: "https://www.kroger.com/product/images/large/front/0004155443347",
          deskripsi: "Foundation matte untuk kulit medium tone.",
          harga: "Rp 110.000",
          jenisKulit: "Normal, Berminyak"
        },
        {
          id:"142",
          kategori: "Foundation - Medium",
          nama: "Revlon ColorStay 310 Warm Golden",
          merk: "Revlon",
          img: "https://m.media-amazon.com/images/I/51y0no9dUVL._SL1280_.jpg",
          deskripsi: "Foundation longlasting dengan oil-control.",
          harga: "Rp 165.000",
          jenisKulit: "Kombinasi"
        },
        {
          id:"143",
          kategori: "Foundation - Medium",
          nama: "L'Oréal Infallible 140",
          merk: "L'Oréal",
          img: "https://th.bing.com/th/id/R.21703aaaaa3b8cadca7d133b84a79095?rik=wAZW0tAI0CxHWQ&riu=http%3a%2f%2fkuludonline.com%2fcdn%2fshop%2ffiles%2f61793.jpg%3fv%3d1703198447&ehk=DNxBj%2fwYPb4WpcVwBjDfUCw0LHsyqYWSSAUoN4RDCqY%3d&risl=&pid=ImgRaw&r=0",
          deskripsi: "Cocok untuk kulit medium dengan warm-neutral.",
          harga: "Rp 145.000",
          jenisKulit: "Normal–Kombinasi"
        },
        {
          id:"144",
          kategori: "Foundation - Medium",
          nama: "Make Over Powerstay 30 Medium",
          merk: "Make Over",
          img: "https://www.hbhoz.id/produk/make_over/144363_make_over_powerstay_weightless_liquid_foundation_n30_natural_beige_33ml.jpg",
          deskripsi: "Foundation tahan lama untuk kulit medium.",
          harga: "Rp 175.000",
          jenisKulit: "Normal, Berminyak"
        },
        {
          id:"145",
          kategori: "Foundation - Medium",
          nama: "Wardah Colorfit Matte 32 Medium",
          merk: "Wardah",
          img: "https://incidecoder-content.storage.googleapis.com/6a5a1bce-d8f0-480b-818f-c63ddf961e23/products/wardah-colorfit-matte-foundation/wardah-colorfit-matte-foundation_front_photo_original.jpeg",
          deskripsi: "Coverage ringan–sedang dengan hasil matte lembut.",
          harga: "Rp 72.000",
          jenisKulit: "Semua"
        },
        {
          id:"146",
          kategori: "Foundation - Warm",
          nama: "Maybelline Fit Me 228 Soft Tan",
          merk: "Maybelline",
          img: "https://rukminim2.flixcart.com/image/416/416/xif0q/foundation/x/q/x/30-fit-me-matte-poreless-liquid-foundation-spf-22-228-soft-tan-original-imagwfzyfex6ghbz.jpeg?q=70&crop=false",
          deskripsi: "Shade warm dengan hasil matte natural.",
          harga: "Rp 110.000",
          jenisKulit: "Normal–Berminyak"
        },
        {
          id:"147",
          kategori: "Foundation - Warm",
          nama: "Revlon ColorStay 330 Natural Tan",
          merk: "Revlon",
          img: "https://i5.walmartimages.com/seo/Revlon-Liquid-Foundation-ColorStay-Face-Makeup-Normal-Dry-Skin-SPF-20-Longwear-Medium-Full-Coverage-Natural-Finish-330-Natural-Tan-1-Fl-Oz_d6f1262c-1bb7-40bb-be64-5137d8a94aa4.91bde69871c996ed64712ca159e6280f.jpeg",
          deskripsi: "Long-wear foundation untuk warm tone.",
          harga: "Rp 165.000",
          jenisKulit: "Kombinasi"
        },
        {
          id:"148",
          kategori: "Foundation - Warm",
          nama: "L'Oréal Infallible 150 Radiant Beige",
          merk: "L'Oréal",
          img: "https://tse3.mm.bing.net/th/id/OIP.GswIwWyAF36ja0VdeI84AAHaHa?cb=ucfimg2&ucfimg=1&rs=1&pid=ImgDetMain&o=7&rm=3",
          deskripsi: "Finish matte-luminous dengan coverage medium.",
          harga: "Rp 145.000",
          jenisKulit: "Normal"
        },
        {
          id:"149",
          kategori: "Foundation - Warm",
          nama: "Make Over Powerstay 40 Warm",
          merk: "Make Over",
          img: "https://medias.watsons.co.id/publishing/WTCID-31316-side-zoom.jpg?version=1728577822",
          deskripsi: "Hasil tahan lama untuk kulit warm undertone.",
          harga: "Rp 175.000",
          jenisKulit: "Normal–Kombinasi"
        },
        {
          id:"150",
          kategori: "Foundation - Warm",
          nama: "Wardah Colorfit Matte 43 Warm",
          merk: "Wardah",
          img: "https://tse1.mm.bing.net/th/id/OIP.1-_KQl1V3P6kadkmj-pwXQHaHa?w=199&h=199&c=7&r=0&o=7&cb=ucfimg2&dpr=1.5&pid=1.7&rm=3&ucfimg=1",
          deskripsi: "Foundation ringan dengan warm undertone.",
          harga: "Rp 72.000",
          jenisKulit: "Semua"
        },
        {
          id:"151",
          kategori: "Foundation - Olive",
          nama: "Maybelline Fit Me 228 Olive Beige",
          merk: "Maybelline",
          img: "https://tse3.mm.bing.net/th/id/OIP.Tn6TmxGzHW4u_dL6bkVyRgHaHa?cb=ucfimg2&ucfimg=1&rs=1&pid=ImgDetMain&o=7&rm=3",
          deskripsi: "Foundation untuk olive undertone dengan hasil matte.",
          harga: "Rp 110.000",
          jenisKulit: "Normal–Berminyak"
        },
        {
          id:"152",
          kategori: "Foundation - Olive",
          nama: "Revlon ColorStay 340 Early Tan",
          merk: "Revlon",
          img: "https://tse1.mm.bing.net/th/id/OIP.H0PSNvMHRq658TwqhicE2gHaHa?cb=ucfimg2&ucfimg=1&rs=1&pid=ImgDetMain&o=7&rm=3",
          deskripsi: "Cocok untuk olive warm tone, tahan 12 jam.",
          harga: "Rp 165.000",
          jenisKulit: "Kombinasi"
        },
        {
          id:"153",
          kategori: "Foundation - Olive",
          nama: "L'Oréal Infallible 505 Perfect Honey",
          merk: "L'Oréal",
          img: "https://de2kqc9pq55cj.cloudfront.net/_img_productos/base-loreal-infallible-24h-fresh-wear-foto-honey-bisque1-1658847942.jpg",
          deskripsi: "Foundation breathable dengan undertone olive.",
          harga: "Rp 145.000",
          jenisKulit: "Normal"
        },
        {
          id:"154",
          kategori: "Foundation - Olive",
          nama: "Make Over Powerstay 45 Olive",
          merk: "Make Over",
          img: "https://i.pinimg.com/736x/69/80/86/69808675aa3cc406e0a449466c94e7ed.jpg",
          deskripsi: "Tahan lama dengan hasil full coverage.",
          harga: "Rp 175.000",
          jenisKulit: "Normal–Berminyak"
        },
        {
          id:"155",
          kategori: "Foundation - Olive",
          nama: "Wardah Colorfit Matte 14 Olive",
          merk: "Wardah",
          img: "https://medias.watsons.co.id/publishing/WTCID-19564-front-zoom.jpg?version=1734724186",
          deskripsi: "Ringan dan natural, cocok untuk olive skin.",
          harga: "Rp 72.000",
          jenisKulit: "Semua"
        },

        // === 2. Concealer ===
        {
          id:"156",
          kategori: "Concealer",
          nama: "Maybelline Instant Age Rewind Eraser Dark Circles",
          merk: "Maybelline",
          img: "https://media.allure.com/photos/57718cbea87d31b25a7e1102/master/pass/beauty-products-readers-choice-2016-Maybelline-New-York-Instant-Age-Rewind-Eraser-Dark-Circles-Treatment-Concealer.jpg?mbid=social_retweet",
          deskripsi: "Concealer & brightener dalam satu produk — cocok untuk under-eye.",
          harga: "Rp 120.000",
          jenisKulit: "Semua jenis kulit"
        },
        {
          id:"157",
          kategori: "Concealer",
          nama: "LA Girl Pro Conceal HD High-Definition Concealer",
          merk: "LA Girl",
          img: "https://www.arfaana.com/wp-content/uploads/2021/07/la-girl-pro-concealer-creamy-beige-gc973.jpg",
          deskripsi: "Concealer full-coverage dengan banyak pilihan shade.",
          harga: "Rp 110.000",
          jenisKulit: "Semua jenis kulit"
        },
        {
          id:"158",
          kategori: "Concealer",
          nama: "L.A. Colors Pro Conceal & Correct Palette",
          merk: "L.A. Colors",
          img: "https://www.lacolors.com/cdn/shop/products/CBCP280_prod_img_1024x1024.jpg?v=1632936541",
          deskripsi: "Palet concealer — bisa untuk menutupi noda, mata panda & warna kulit tidak merata.",
          harga: "Rp 90.000",
          jenisKulit: "Semua jenis kulit"
        },
        {
          id:"159",
          kategori: "Concealer",
          nama: "Wardah Lightening Liquid Concealer",
          merk: "Wardah",
          img: "https://wardah-mainsite.s3-ap-southeast-1.amazonaws.com/medias/products/thumbnail-1648652733.png",
          deskripsi: "Concealer ringan & natural, cocok untuk look natural sehari-hari.",
          harga: "Rp 85.000",
          jenisKulit: "Normal, Kombinasi"
        },
        {
          id:"160",
          kategori: "Concealer",
          nama: "Catrice Liquid Camouflage High Coverage Concealer",
          merk: "Catrice",
          img: "https://static.beautytocare.com/media/catalog/product/cache/global/image/650x650/85e4522595efc69f496374d01ef2bf13/c/a/catrice-liquid-camouflage-high-coverage-concealer-020-light-beige-5ml.jpg",
          deskripsi: "Concealer full coverage & matte finish, tahan lama.",
          harga: "Rp 100.000",
          jenisKulit: "Semua jenis kulit"
        },

        //==== 3. Powder ===
        {
          id:"161",
          kategori: "Powder",
          nama: "Maybelline Fit Me Loose Finishing Powder",
          merk: "Maybelline",
          img: "https://th.bing.com/th/id/R.168c07787657e0aecb139911415eda0b?rik=mBt3g83m2Gh4QQ&riu=http%3a%2f%2fwww.shopaholic.com.pk%2fcdn%2fshop%2fproducts%2fmaybelline-fit-me-loose-finishing-powder-fair.jpg%3fv%3d1638272901&ehk=TRBc9z5s3QPeoAg0gFM4eO%2bqYOS75re2qwXcmae4vJM%3d&risl=&pid=ImgRaw&r=0",
          deskripsi: "Bedak tabur ringan, bantu set foundation agar tahan lebih lama.",
          harga: "Rp 110.000",
          jenisKulit: "Normal, Kombinasi, Berminyak"
        },
        {
          id:"162",
          kategori: "Powder",
          nama: "Wardah Everyday Luminous Face Powder",
          merk: "Wardah",
          img: "https://cdn11.bigcommerce.com/s-5wf0xbtgyb/products/5059/images/14399/Natural4__45490.1696581478.386.513.jpg?c=2",
          deskripsi: "Bedak padat ringan cocok untuk touch-up siang hari.",
          harga: "Rp 60.000",
          jenisKulit: "Semua jenis kulit"
        },
        {
          id:"163",
          kategori: "Powder",
          nama: "NYX Professional Makeup Stay Matte But Not Flat Powder Foundation",
          merk: "NYX",
          img: "https://www.totallyveganbuzz.com/wp-content/uploads/2019/05/5-487x500-1.jpg",
          deskripsi: "Bedak padat dengan hasil matte natural dan coverage medium.",
          harga: "Rp 180.000",
          jenisKulit: "Normal, Kombinasi, Berminyak"
        },
        {
          id:"164",
          kategori: "Powder",
          nama: "Revlon PhotoReady Pressed Powder",
          merk: "Revlon",
          img: "https://tse2.mm.bing.net/th/id/OIP.B42hcNIHzDnoWdXb8iDQpAHaHa?rs=1&pid=ImgDetMain&o=7&rm=3",
          deskripsi: "Bedak padat oil-control dengan hasil natural finish.",
          harga: "Rp 195.000",
          jenisKulit: "Normal, Berminyak"
        },
        {
          id:"165",
          kategori: "Powder",
          nama: "Catrice All Matt Plus Silky Finish Powder",
          merk: "Catrice",
          img: "https://tse4.mm.bing.net/th/id/OIP.jvzmLReWg_iFHAKULjnY8QAAAA?rs=1&pid=ImgDetMain&o=7&rm=3",
          deskripsi: "Bedak padat ringan dan cocok untuk kulit berminyak.",
          harga: "Rp 95.000",
          jenisKulit: "Berminyak, Kombinasi"
        },

        // === 4. Blush ===
        {
          id:"166",
          kategori: "Blush",
          nama: "Rose All Day",
          merk: "Rose All Day Cheeky Flush Liquid Blush",
          img: "https://www.beautyhaul.com/assets/uploads/products/thumbs/400x400/BEAUTYBLENDER_Signature_Blend_-_2025-01-30T103345.442_.png",
          deskripsi: "Liquid blush dengan hasil natural dan segar.",
          harga: "Rp 75.000",
          jenisKulit: "Semua jenis kulit"
        },
        {
          id:"167",
          kategori: "Blush",
          nama: "Maybelline Cheeky Glow Blush",
          merk: "Maybelline",
          img: "https://media6.ppl-media.com/tr:h-750,w-750,c-at_max,dpr-2/static/img/product/81225/maybelline-cheeky-glow-blush-fresh-coral_5_display_1456470963_b67cf14d.jpg",
          deskripsi: "Blush powder dengan hasil halus dan warna lembut.",
          harga: "Rp 115.000",
          jenisKulit: "Semua jenis kulit"
        },
        {
          id:"168",
          kategori: "Blush",
          nama: "Wardah Colorfit Cream Blush",
          merk: "Wardah",
          img: "https://beautyinsider.my/wp-content/uploads/2023/07/Untitled-design-11-1.png",
          deskripsi: "Blush on dengan hasil matte dan tahan lama.",
          harga: "Rp 50.000",
          jenisKulit: "Semua jenis kulit"
        },
        {
          id:"169",
          kategori: "Blush",
          nama: "NYX Professional Makeup Sweet Cheeks Blush Palette",
          merk: "NYX",
          img: "https://images-na.ssl-images-amazon.com/images/I/61tdA%2BgMW1L._SL1000_.jpg",
          deskripsi: "Palet blush dengan beberapa warna — cocok untuk berbagai look.",
          harga: "Rp 250.000",
          jenisKulit: "Semua jenis kulit"
        },
        {
          id:"170",
          kategori: "Blush",
          nama: "L.A. Girl Soft Matte Blush",
          merk: "L.A. Girl",
          img: "https://cdn.shopify.com/s/files/1/0664/1962/2112/products/3_a292129b-06bd-4d54-824d-f3757eafd7f8.jpg?v=1671419382&width=1080",
          deskripsi: "Blush powder lembut dengan pigmen warna pigmented.",
          harga: "Rp 90.000",
          jenisKulit: "Semua jenis kulit"
        },

        // === 5. Highlighter ===
        {
          id:"171",
          kategori: "Highlighter - Strong",
          nama: "Maybelline Master Chrome Metallic Highlighter",
          merk: "Maybelline",
          img: "https://m.media-amazon.com/images/I/61vBHXzf2GL.jpg",
          deskripsi: "Highlighter super metallic dengan kilau intens untuk tampilan glam.",
          harga: "Rp 140.000",
        },
        {
          id:"172",
          kategori: "Highlighter - Strong",
          nama: "Wet n Wild MegaGlo Highlighting Powder",
          merk: "Wet n Wild",
          img: "https://licilasicdn.s3.amazonaws.com/public/product_images/26862/gallery/original/616493507.jpg",
          deskripsi: "Formula buttery dengan hasil glow yang menyala tanpa patchy.",
          harga: "Rp 95.000",
        },
        {
          id:"173",
          kategori: "Highlighter - Strong",
          nama: "OFRA Highlighter – Rodeo Drive",
          merk: "OFRA",
          img: "https://neuebeauteco.com/wp-content/uploads/2020/03/glow-goals-crumble-feature-EAN-693102350021_2.png",
          deskripsi: "Glow super terang dengan pigmen lembut berkilau emas.",
          harga: "Rp 370.000",
        },
        {
          id:"174",
          kategori: "Highlighter - Strong",
          nama: "Focallure Beam Highlighter",
          merk: "Focallure",
          img: "https://www.focallurearabia.com/cdn/shop/products/2-3c1f971d-7808-4959-8ed3-2613ee64d708.png?v=1621378420",
          deskripsi: "Tekstur creamy–powder yang memberikan efek beam maksimal.",
          harga: "Rp 45.000",
        },
        {
          id:"175",
          kategori: "Highlighter - Strong",
          nama: "BLP Face Glow – Champagne",
          merk: "BLP Beauty",
          img: "https://www.beautyhaul.com/assets/uploads/products/thumbs/800x800/BLP_BEAUTY_Face_Glow_Sunnies1.png",
          deskripsi: "Glow intens dengan tone champagne yang cocok untuk semua kulit.",
          harga: "Rp 159.000",
        },
        {
          id:"176",
          kategori: "Highlighter - Soft",
          nama: "Sephora Collection Golden Hour Highlighter",
          merk: "Sephora Collection",
          img: "https://cdn1.skinsafeproducts.com/photo/08C41D15F53B06/large_1695398349.jpeg?1695398349",
          deskripsi: "Highlighter lembut dengan glow natural seperti cahaya sunset.",
          harga: "Rp 210.000",
        },
        {
          id:"177",
          kategori: "Highlighter - Soft",
          nama: "E.L.F. Baked Highlighter",
          merk: "E.L.F.",
          img: "https://images.gopuff.com/blob/gopuffcatalogstorageprod/catalog-images-container/resize/cf/version=1_0,format=auto,fit=scale-down,width=800,height=800/1e903800-31a2-43ba-9bc0-2ea380c49e24.png",
          deskripsi: "Glow natural yang halus dan cocok untuk no-makeup makeup.",
          harga: "Rp 120.000",
        },
        {
          id:"178",
          kategori: "Highlighter - Soft",
          nama: "PINKFLASH Lumi Glow Highlighter",
          merk: "Pinkflash",
          img: "https://classydrugs.com/storage/uploads/all/U4rnobEdRal9VRTMYUytPTKVuxfD7boVXddc6mMT.jpg",
          deskripsi: "Hasil glow tipis namun tetap memberikan efek brightening.",
          harga: "Rp 29.000",
        },
        {
          id:"179",
          kategori: "Highlighter - Soft",
          nama: "Wardah Instaperfect Spotlight Chromatic Highlighter",
          merk: "Wardah",
          img: "https://down-sg.img.susercontent.com/file/442e15ded07bd46e09c614e3a655629b",
          deskripsi: "Cahaya lembut yang menyatu dengan kulit tanpa tekstur.",
          harga: "Rp 115.000",
        },
        {
          id:"180",
          kategori: "Highlighter - Soft",
          nama: "ESQA Illuminator Glow",
          merk: "ESQA",
          img: "https://s3-ap-southeast-1.amazonaws.com/img-sociolla/img/p/2/5/5/4/9/25549-large_default.jpg",
          deskripsi: "Highlighter sheer yang memberikan soft glow elegan.",
          harga: "Rp 130.000",
        },

        // === 6. Lipstick Matte ===
        {
          id:"181",
          kategori: "Lipstick Matte",
          nama: "Maybelline SuperStay Matte Ink",
          merk: "Maybelline",
          img: "https://i.pinimg.com/1200x/7f/6e/69/7f6e69b337c0eb8ac1ea68ade852d291.jpg",
          deskripsi: "Lip matte tahan lama hingga 16 jam tanpa crack.",
          harga: "Rp 120.000",
        },
        {
          id:"182",
          kategori: "Lipstick Matte",
          nama: "Wardah Colorfit Ultralight Matte Lipstick",
          merk: "Wardah",
          img: "https://i.pinimg.com/1200x/3b/32/b1/3b32b19d73e0d3ee8bc5362ffc96f3e7.jpg",
          deskripsi: "Formula ringan yang nyaman dengan hasil matte halus.",
          harga: "Rp 55.000",
        },
        {
          id:"183",
          kategori: "Lipstick Matte",
          nama: "Rare Beauty Lip Soufflé Matte Cream",
          merk: "Rare Beauty",
          img: "https://i.pinimg.com/1200x/38/78/38/3878388791b9f79dbb238a361a255be2.jpg",
          deskripsi: "Tekstur airy matte yang lembut dan tidak bikin bibir kering.",
          harga: "Rp 430.000",
        },
        {
          id:"184",
          kategori: "Lipstick Matte",
          nama: "Make Over Cliqueful Lipstick",
          merk: "Make Over",
          img: "https://images.tokopedia.net/img/cache/700/VqbcmM/2022/12/26/acf2ff40-bab2-4dda-99ab-aab2e8b2171e.jpg",
          deskripsi: "Matte lembut dengan warna intens dan tahan lama.",
          harga: "Rp 112.000",
        },
        {
          id:"185",
          kategori: "Lipstick Matte",
          nama: "BLP Beauty Bullet Lipstick",
          merk: "BLP Beauty",
          img: "https://down-id.img.susercontent.com/file/2d93388f59fef5267acb55d5518a9df0",
          deskripsi: "Hasil matte natural yang ringan dan mudah dibaur.",
          harga: "Rp 139.000",
        },

        // === 7. Lip Gloss ===
        {
          id:"186",
          kategori: "Lip Gloss",
          nama: "Fenty Beauty Gloss Bomb Universal Lip Luminizer",
          merk: "Fenty Beauty",
          img: "https://media.gopicky.com/products/images/FentyBeauty-GlossBombUniversalLipLuminizerFentyGlow.png",
          deskripsi: "Lip gloss berkilau universal yang cocok untuk semua warna kulit.",
          harga: "Rp 310.000",
          jenisKulit: "Semua jenis kulit"
        },
        {
          id:"187",
          kategori: "Lip Gloss",
          nama: "NYX Professional Makeup Butter Gloss",
          merk: "NYX",
          img: "https://www.byrdie.com/thmb/l-bjnbohSEIYfzA4h5VcFfkAH3k=/450x0/filters:no_upscale():max_bytes(150000):strip_icc()/cdn.cliqueinc.com__cache__posts__260093__long-lasting-lip-gloss-260093-1528476744942-main.700x0c-9e244807dda24f54afd6fa8dd7b0b7b6.jpg",
          deskripsi: "Lip gloss creamy dengan hasil natural glossy.",
          harga: "Rp 110.000",
          jenisKulit: "Semua jenis kulit"
        },
        {
          id:"188",
          kategori: "Lip Gloss",
          nama: "Maybelline Lifter Gloss",
          merk: "Maybelline",
          img: "https://static.beautytocare.com/media/catalog/product/cache/global/image/1300x1300/85e4522595efc69f496374d01ef2bf13/m/a/maybelline-lifter-gloss-hyaluronic-acid-lip-gloss-006-reef-5-4ml.jpg",
          deskripsi: "Lip gloss lembut dengan efek basah & ringan di bibir.",
          harga: "Rp 135.000",
          jenisKulit: "Semua jenis kulit"
        },
        {
          id:"189",
          kategori: "Lip Gloss",
          nama: "Revlon Super Lustrous Glass Shine Lip Gloss",
          merk: "Revlon",
          img: "https://i.pinimg.com/736x/07/c0/5e/07c05ecfeb0d711b226d918087a52dea.jpg",
          deskripsi: "Lip gloss hasil mengkilap & cocok untuk daily look.",
          harga: "Rp 150.000",
          jenisKulit: "Semua jenis kulit"
        },
        {
          id:"190",
          kategori: "Lip Gloss",
          nama: "Wardah Lip Gloss",
          merk: "Wardah",
          img: "https://th.bing.com/th/id/R.79be37d92177a1e8835b6b3cef59a1f3?rik=MdTVftWLP1MDcg&riu=http%3a%2f%2fimgcdn.femaledaily.com%2f2017%2f01%2fwardah-wondershine.jpg&ehk=6sTq%2fMI2iF%2ffOhHPdKVA6Fs7bb7MbNLlni2xRLX7UNw%3d&risl=&pid=ImgRaw&r=0",
          deskripsi: "Lip gloss ringan dan nyaman untuk bibir kering.",
          harga: "Rp 65.000",
          jenisKulit: "Semua jenis kulit"
        },

        // === 8. Liptint ===
        {
          id:"191",
          kategori: "Lip Tint",
          nama: "Etude Fixing Tint",
          merk: "Etude",
          img: "https://tse2.mm.bing.net/th/id/OIP.nt9_Ud1toSDO3EUFPNOnowHaHa?cb=ucfimg2&ucfimg=1&rs=1&pid=ImgDetMain&o=7&rm=3",
          deskripsi: "Liptint transferproof dengan warna natural dan tahan lama.",
          harga: "Rp 95.000",
        },
        {
          id:"192",
          kategori: "Lip Tint",
          nama: "Peripera Ink Velvet",
          merk: "Peripera",
          img: "https://static.wixstatic.com/media/253426_9735f48ae3b34173b7e1b2f7687f34e0~mv2.jpeg/v1/fit/w_500,h_500,q_90/file.jpg",
          deskripsi: "Tekstur velvet ringan dengan hasil blur yang smooth.",
          harga: "Rp 75.000",
        },
        {
          id:"193",
          kategori: "Lip Tint",
          nama: "Romand Juicy Lasting Tint",
          merk: "Romand",
          img: "https://romandvietnam.com/wp-content/uploads/2024/07/419303987_286992467716785_5908436361456651952_n.jpg",
          deskripsi: "Tint glossy juicy dengan warna yang fresh dan tahan lama.",
          harga: "Rp 105.000",
        },
        {
          id:"194",
          kategori: "Lip Tint",
          nama: "Emina Magic Potion Lip Tint",
          merk: "Emina",
          img: "https://down-id.img.susercontent.com/file/9504c15f2bb80a21da8bc240edf01ee1",
          deskripsi: "Liptint ringan dengan warna fresh dan mudah dibaur.",
          harga: "Rp 35.000",
        },
        {
          id:"195",
          kategori: "Lip Tint",
          nama: "Hanasui Tintdorable Lip Stain",
          merk: "Hanasui",
          img: "https://down-id.img.susercontent.com/file/sg-11134201-23010-u2sfufzthwlvb5",
          deskripsi: "Tint affordable dengan stain kuat dan finish natural.",
          harga: "Rp 19.000",
        },

        // === 9. Lip Balm ===
       {
          id:"196",
          kategori: "Lip Balm",
          nama: "Vaseline Lip Therapy Rosy Lips",
          merk: "Vaseline",
          img: "https://www.medoget.com/cdn/shop/files/Vaseline_Lip_Therapy_Rosy_Lips.png?v=1737541569&width=1030",
          deskripsi: "Lip balm melembapkan dengan hint warna natural dan aroma lembut.",
          harga: "Rp 28.000",
        },
        {
          id:"197",
          kategori: "Lip Balm",
          nama: "Nivea Original Care Lip Balm",
          merk: "Nivea",
          img: "https://tse3.mm.bing.net/th/id/OIP.FId5mIP0KX3LmQBQtHMngwHaHa?cb=ucfimg2&ucfimg=1&rs=1&pid=ImgDetMain&o=7&rm=3",
          deskripsi: "Perawatan bibir intens yang menjaga kelembapan hingga 12 jam.",
          harga: "Rp 25.000",
        },
        {
          id:"198",
          kategori: "Lip Balm",
          nama: "Maybelline Baby Lips",
          merk: "Maybelline",
          img: "https://i.pinimg.com/736x/b7/c5/6c/b7c56ce54f7790618c5e838328a5d035.jpg",
          deskripsi: "Lip balm ringan dengan hasil lembut dan sedikit tint.",
          harga: "Rp 35.000",
        },
        {
          id:"199",
          kategori: "Lip Balm",
          nama: "Laneige Lip Glowy Balm",
          merk: "Laneige",
          img: "https://i.pinimg.com/736x/96/d3/72/96d3722a7b337c56fd597e581431b4cf.jpg",
          deskripsi: "Balm glossy yang melembapkan dan memberi tampilan juicy.",
          harga: "Rp 165.000",
        },
        {
          id:"200",
          kategori: "Lip Balm",
          nama: "Hanasui Tint Balm",
          merk: "Hanasui",
          img: "https://tse2.mm.bing.net/th/id/OIP.ou83GA8bJHoYb1A32mJmzwHaHa?cb=ucfimg2&ucfimg=1&rs=1&pid=ImgDetMain&o=7&rm=3",
          deskripsi: "Lip balm dengan warna ringan dan kandungan pelembap tinggi.",
          harga: "Rp 15.000",
        },

        // 10. Eyeshadow ===  
        {
          id:"201",
          kategori: "Eyeshadow - Cool",
          nama: "Viseart Petite Pro 2 Palette",
          merk: "Viseart",
          img: "https://www.chicprofile.com/wp-content/uploads/2018/02/Viseart-Petite-PRO-Palette-2-2018-768x720.jpg",
          deskripsi: "Palet eyeshadow dengan tone cool yang pigmented dan profesional.",
          harga: "Rp 650.000",
        },
        {
          id:"202",
          kategori: "Eyeshadow - Cool",
          nama: "NYX Ultimate Cool Neutrals Palette",
          merk: "NYX",
          img: "https://tse1.mm.bing.net/th/id/OIP.IaxvvsMsiaY1LnO6gc93yQHaHa?cb=ucfimg2&ucfimg=1&w=500&h=500&rs=1&pid=ImgDetMain&o=7&rm=3",
          deskripsi: "Pilihan warna cool lengkap untuk makeup sehari-hari dan glam.",
          harga: "Rp 330.000",
        },
        {
          id:"203",
          kategori: "Eyeshadow - Cool",
          nama: "ESQA Goddess Eyeshadow Palette",
          merk: "ESQA",
          img: "https://tse1.mm.bing.net/th/id/OIP.cNDjzAT712O1y0O91PlqTAHaHa?w=202&h=202&c=7&r=0&o=7&cb=ucfimg2&dpr=1.5&pid=1.7&rm=3&ucfimg=1",
          deskripsi: "Warna soft cool yang mudah dibaur dan halus di kelopak mata.",
          harga: "Rp 185.000",
        },
        {
          id:"204",
          kategori: "Eyeshadow - Cool",
          nama: "Luxcrime Eyeshadow Quad – Velvet Edition",
          merk: "Luxcrime",
          img: "https://tse3.mm.bing.net/th/id/OIP.gBJqHpz9MGcmWxwH2HnHTgHaIt?cb=ucfimg2&ucfimg=1&rs=1&pid=ImgDetMain&o=7&rm=3",
          deskripsi: "Quad dengan kombinasi shimmer dan matte cool tone.",
          harga: "Rp 129.000",
        },
        {
          id:"205",
          kategori: "Eyeshadow - Cool",
          nama: "SOMETHINC The Marionette Eyeshadow Palette",
          merk: "Somethinc",
          img: "https://medias.watsons.co.id/publishing/WTCID-38086-front-thumbnail.jpg?version=1737160940",
          deskripsi: "Tone dingin yang wearable dan mudah dibaur.",
          harga: "Rp 149.000",
        },
        {
          id:"206",
          kategori: "Eyeshadow - Natural",
          nama: "Viseart Petite Pro 1 Palette",
          merk: "Viseart",
          img: "https://tse4.mm.bing.net/th/id/OIP.DD7gEs_dN0IFIkTf-bbBWQHaHa?w=169&h=180&c=7&r=0&o=7&cb=ucfimg2&dpr=1.5&pid=1.7&rm=3&ucfimg=1",
          deskripsi: "Palet natural dengan kombinasi matte dan shimmer yang halus dan pigmented.",
          harga: "Rp 650.000",
        },
        {
          id:"207",
          kategori: "Eyeshadow - Natural",
          nama: "Huda Beauty Nude Light Palette",
          merk: "Huda Beauty",
          img: "https://tse3.mm.bing.net/th/id/OIP.BuRjG-280mXPiM6Jqax2HgHaIa?cb=ucfimg2&ucfimg=1&rs=1&pid=ImgDetMain&o=7&rm=3",
          deskripsi: "Tone natural lembut dengan shimmer cantik untuk daily & glam.",
          harga: "Rp 620.000",
        },
        {
          id:"208",
          kategori: "Eyeshadow - Natural",
          nama: "Make Over Power Stay Eye Palette Hall Of Stars",
          merk: "Make Over",
          img: "https://medias.watsons.co.id/publishing/WTCID-36026-back-zoom.jpg?version=1728583065",
          deskripsi: "Warna nude natural yang mudah dipakai untuk tampilan soft glam.",
          harga: "Rp 179.000",
        },
        {
          id:"209",
          kategori: "Eyeshadow - Natural",
          nama: "Implora Urban Eyeshadow Palette",
          merk: "Implora",
          img: "https://down-id.img.susercontent.com/file/sg-11134201-7reqp-m8lrnl7x6m8l3a",
          deskripsi: "Pilihan warna natural terjangkau dengan pigmentasi bagus.",
          harga: "Rp 35.000",
        },
        {
          id:"210",
          kategori: "Eyeshadow - Natural",
          nama: "Somethinc The Nobles Pro Pocket Eyeshadow Pallette",
          merk: "Somethinc",
          img: "https://www.beautyhaul.com/assets/uploads/products/thumbs/800x800/Makeup_The_Nobles_Pro_Pocket_Eyeshadow_Pallette_Vol_I.jpg",
          deskripsi: "Warna-warna natural yang cocok untuk semua skintone.",
          harga: "Rp 149.000",
        },

        // ===12. Mascara ===
        {
          id:"211",
          kategori: "Mascara",
          nama: "Maybelline Lash Sensational",
          merk: "Maybelline",
          img: "https://i.pinimg.com/originals/0a/c2/45/0ac245a722134d95e6bedef3c9854a40.jpg",
          deskripsi: "Mascara memberi efek bulu mata bervolume & lentik sepanjang hari.",
          harga: "Rp 95.000",
          jenisKulit: "Semua jenis kulit"
        },
        {
          id:"212",
          kategori: "Mascara",
          nama: "L'Oréal Paris Voluminous Lash Paradise Mascara",
          merk: "L'Oréal",
          img: "https://tse4.mm.bing.net/th/id/OIP.Xlcrs_ar_KG9cr6dVZHAlAHaHa?rs=1&pid=ImgDetMain&o=7&rm=3",
          deskripsi: "Mascara volume-lash dan hasil dramatis tanpa clumps.",
          harga: "Rp 220.000",
          jenisKulit: "Semua jenis kulit"
        },
        {
          id:"213",
          kategori: "Mascara",
          nama: "Benefit Cosmetics They're Real! Mascara",
          merk: "Benefit Cosmetics",
          img: "https://n.nordstrommedia.com/id/sr3/7c4e6c12-f44e-4dec-8458-1e99febf836a.jpeg?crop=pad&pad_color=FFF&format=jpeg&w=780&h=1196",
          deskripsi: "Mascara premium untuk efek bulu mata panjang & tebal.",
          harga: "Rp 420.000",
          jenisKulit: "Semua jenis kulit"
        },
        {
          id:"214",
          kategori: "Mascara",
          nama: "Maybelline Hypercurl Volume Express Mascara",
          merk: "Maybelline",
          img: "https://thebeautube.com/wp-content/uploads/2020/01/afdaf.jpg",
          deskripsi: "Mascara dengan efek lentik & volume, cocok sehari-hari.",
          harga: "Rp 110.000",
          jenisKulit: "Semua jenis kulit"
        },
        {
          id:"215",
          kategori: "Mascara",
          nama: "NYX Professional Makeup Worth The Lashes Mascara",
          merk: "NYX",
          img: "https://cdn.deloox.com/cdn/product/1239550/395845_500.jpg",
          deskripsi: "Mascara ringan dengan hasil bulu mata lentik alami.",
          harga: "Rp 160.000",
          jenisKulit: "Semua jenis kulit"
        },

        // === 13. Eyeliner ===
        {
          id:"216",
          kategori: "Eyeliner",
          nama: "Maybelline HyperEasy Brush Tip Liner",
          merk: "Maybelline",
          img: "https://i.pinimg.com/736x/44/73/2f/44732f099ad754b27a051e2be713753b.jpg",
          deskripsi: "Eyeliner tipe brush, mudah digunakan pemula & hasil presisi.",
          harga: "Rp 95.000",
          jenisKulit: "Semua jenis kulit"
        },
        {
          id:"217",
          kategori: "Eyeliner",
          nama: "Wardah EyeXpert Optimum Hi-Black Liner",
          merk: "Wardah",
          img: "https://www.florentbeauty.com/wp-content/uploads/2018/09/Untitled-design-31.jpg",
          deskripsi: "Eyeliner hitam pekat, tahan lama dan cocok untuk daily look.",
          harga: "Rp 70.000",
          jenisKulit: "Semua jenis kulit"
        },
        {
          id:"218",
          kategori: "Eyeliner",
          nama: "NYX Professional Makeup Epic Ink Liner",
          merk: "NYX",
          img: "https://media.littlewoods.com/i/littlewoods/MLJ99_SQ1_0000000004_BLACK_SLf?$pdp_300x400_x2$&fmt=jpg",
          deskripsi: "Liquid eyeliner dengan hasil intens dan tahan lama.",
          harga: "Rp 160.000",
          jenisKulit: "Semua jenis kulit"
        },
        {
          id:"219",
          kategori: "Eyeliner",
          nama: "Judydoll Ultra Fine Liquid Eyeliner",
          merk: "Judydoll",
          img: "https://www.beautyhaul.com/assets/uploads/products/thumbs/800x800/JDD-ELN-00004_(1).jpg",
          deskripsi: "Eyeliner Korea, hasil lembut & cocok untuk look natural.",
          harga: "Rp 95.000",
          jenisKulit: "Semua jenis kulit"
        },
        {
          id:"220",
          kategori: "Eyeliner",
          nama: "Catrice Liquid Liner Ultra Slim",
          merk: "Catrice",
          img: "https://image-api.kremmania.hu/images/products/Om/wk/catrice-liquid-liner-waterproofs",
          deskripsi: "Eyeliner pen tip tipis, cocok untuk wing tip kecil dan halus.",
          harga: "Rp 90.000",
          jenisKulit: "Semua jenis kulit"
        },

        // === 13. Setting Spray ===
        {
          id:"221",
          kategori: "Setting Spray - Long Lasting",
          nama: "Urban Decay All Nighter Setting Spray",
          merk: "Urban Decay",
          img: "https://tse2.mm.bing.net/th/id/OIP.5X9PrgALec5WpbzZSaoQhwHaHa?cb=ucfimg2&ucfimg=1&rs=1&pid=ImgDetMain&o=7&rm=3",
          deskripsi: "Setting spray legendaris yang membuat makeup tahan hingga 16 jam.",
          harga: "Rp 620.000",
        },
        {
          id:"222",
          kategori: "Setting Spray - Long Lasting",
          nama: "NYX Matte Finish Setting Spray",
          merk: "NYX",
          img: "",
          img: "https://licilasicdn.s3.amazonaws.com/public/product_images/22340/gallery/original/696225680.jpg",
          deskripsi: "Memberikan hasil matte dan menjaga makeup tetap on sepanjang hari.",
          harga: "Rp 190.000",
        },
        {
          id:"223",
          kategori: "Setting Spray - Long Lasting",
          nama: "Maybelline Fit Me Matte + Poreless Setting Spray",
          merk: "Maybelline",
          img: "https://api.watsons.com.my/medias/prdthumb-side-53965.jpg?context=bWFzdGVyfHd0Y215L2ltYWdlc3wxMzI4MDU0fGltYWdlL2pwZWd8YURKaEwyZ3lOUzh4TVRBMk5ESXdORGt4T0RneE5DOVhWRU5OV1MwMU16azJOUzF6YVdSbExtcHdad3xkM2I5ZjMyODY5MjYyN2RlZGQ4YjMwYTY0ZTQ3NjFmNGY1YmNmYzA1YTBmMjMxMmNkODY2ODQ0MjIxZDJjMDU1",
          deskripsi: "Membantu makeup tetap tahan lama sambil mengontrol minyak.",
          harga: "Rp 145.000",
        },
        {
          id:"224",
          kategori: "Setting Spray - Long Lasting",
          nama: "Luxcrime Stay Last Setting Spray",
          merk: "Luxcrime",
          img: "https://s3-ap-southeast-1.amazonaws.com/img-sociolla/img/p/3/2/9/4/4/32944-large_default.jpg",
          deskripsi: "Lebih tahan lama dengan efek menyegarkan dan ringan.",
          harga: "Rp 99.000",
        },
        {
          id:"225",
          kategori: "Setting Spray - Long Lasting",
          nama: "Somethinc Breathable Setting Spray",
          merk: "Somethinc",
          img: "https://d1t5vruya68pwb.cloudfront.net/uploads/products/thumbs/800x800/0AFF235D-983C-4592-A8BF-3A92DE040421.png",
          deskripsi: "Mengunci makeup hingga 12 jam dengan rasa ringan di kulit.",
          harga: "Rp 115.000",
        }
      ];

      // === Tampilkan produk per kategori ===
      function showProduk(kategori) {
        kategoriSekarang = kategori;

        // Hapus tombol kembali lama jika masih tersisa
        const oldBack = document.querySelector(".btn-back-sub");
        if (oldBack) oldBack.remove();

        const oldBack2 = document.querySelector(".btn-back");
        if (oldBack2) oldBack2.remove();


        intro.style.display = "none";
        productGrid.style.display = "none";
        productDetail.style.display = "block";

        const list = produkList.filter(p => p.kategori === kategori);

        productDetail.innerHTML = `
          <h2>${kategori}</h2>

          <div class="product-grid">
            ${
              list.length > 0
                ? list.map(p => `
                    <div class="product-card">
                      <img src="${p.img}">
                      <h3>${p.nama}</h3>
                      <p><b>${p.merk}</b></p>
                      <p>${p.deskripsi}</p>
                      <p class="price">${p.harga}</p>
                      <button class="btn-fav" data-id="${p.id}">
                        <i class="fa-solid fa-heart"></i> Tambahkan ke Favorit
                      </button>
                    </div>
                  `).join("")
                : "<p>Produk belum tersedia 💕</p>"
            }
          </div>
          <button onclick="goBackToSub()" class="btn-back">← Kembali</button>
        `;
      }

      // === Kembali ke kategori utama ===
      function goBackToSub() {
        productDetail.style.display = "none";
        intro.style.display = "block";
        productGrid.style.display = "grid";

        if (modeSekarang === "Skincare") {
          openSubCategory("Skincare");
        } else {
          openSubCategory("Makeup");
        }
      }

      function goBackToMain() {
        productDetail.style.display = "none";
        intro.style.display = "block";
        productGrid.style.display = "grid";

        intro.innerHTML = "<h2>Pilih Kategori</h2>";
        showMainCategory();

        // === HAPUS TOMBOL BALIK KALAU ADA ===
        const oldBack = document.querySelector(".btn-back-sub");
        if (oldBack) oldBack.remove();
      }

      // === Fungsi untuk munculin notifikasi ===
      function showToast() {
        const toast = document.getElementById("toast");
        toast.style.visibility = "visible";
        toast.style.opacity = "1";
        toast.style.top = "50px";
        setTimeout(() => {
          toast.style.opacity = "0";
          toast.style.top = "30px";
          toast.style.visibility = "hidden";
        }, 2500); // hilang setelah 2.5 detik
      }

      // === Tambahkan ke Favorit + Toast ===
      document.addEventListener("click", function (e) {
        const btn = e.target.closest(".btn-fav");
        if (btn) {
          const product_id = btn.dataset.id;

          console.log("ID PRODUK:", product_id); // debug

          fetch("add_favorit.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: `product_id=${product_id}`
          })
            .then(res => res.text())
            .then(res => {
              if (res === "ok") {
                alert("Berhasil ditambahkan ke Favorit!");
              } else if (res === "exists") {
                alert("Produk sudah ada di Favorit!");
              } else {
                alert("Gagal menambahkan produk.");
              }
            });
        }
     });

      document.addEventListener("DOMContentLoaded", function () {
        const params = new URLSearchParams(window.location.search);
        const skin = params.get("skin");
        const makeup = params.get("makeup");
        const auto = params.get("auto");

      // === SKINCARE ===
      if (skin) {
          const recommended = skinTypeToCategory[skin] || [];

          intro.style.display = "block";
          productDetail.style.display = "none";
          productGrid.style.display = "grid";
          productGrid.innerHTML = "";

          intro.innerHTML = `
              <h2>Kategori Skincare untuk ${skin}</h2>
              <p>Rekomendasi berdasarkan hasil analisis kulitmu.</p>
          `;

          recommended.forEach(cat => {
              const card = document.createElement("div");
              card.className = "product-card";
              card.innerHTML = `
                  <img src="${kategoriImages[cat]}">
                  <h3>${cat}</h3>
                  <button class="btn" onclick="showProduk('${cat}')">Lihat</button>
              `;
              productGrid.appendChild(card);
          });

          // AUTO buka produk pertama
          if (auto === "1" && recommended.length > 0) {
              showProduk(recommended[0]);
          }

          return; // hentikan, jangan lanjut ke makeup
      }

      // === MAKEUP ===
      if (makeup) {
          const recommendedMakeup = makeupTypeToCategory[makeup] || [];

          intro.style.display = "block";
          productDetail.style.display = "none";
          productGrid.style.display = "grid";
          productGrid.innerHTML = "";

          intro.innerHTML = `
              <h2>Kategori Makeup untuk ${makeup}</h2>
              <p>Rekomendasi berdasarkan hasil Kuis Makeup Match-mu.</p>
          `;

          recommendedMakeup.forEach(cat => {
              if (!kategoriImages[cat]) return;

              const card = document.createElement("div");
              card.className = "product-card";
              card.innerHTML = `
                  <img src="${kategoriImages[cat]}">
                  <h3>${cat}</h3>
                  <button class="btn" onclick="showProduk('${cat}')">Lihat</button>
              `;
              productGrid.appendChild(card);
          });

          return;
      }
   });

    </script>
  </body>
</html>
