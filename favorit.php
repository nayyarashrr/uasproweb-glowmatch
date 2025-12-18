<?php
session_start();
include "koneksi.php";

// CEK LOGIN
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}

// MODIFIKASI: Menggunakan prepared statement untuk keamanan 
$isLogin = true;
$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// AMBIL DATA FAVORIT
$query = "
SELECT favorites.id AS fav_id, products.*
FROM favorites
JOIN products ON favorites.product_id = products.id
WHERE favorites.user_id = ?
ORDER BY favorites.created_at DESC
";

// PERSIAPAN STATEMENT
$stmt = mysqli_prepare($conn, $query);

// BINDING PARAMETER (s = string, i = integer, d = double, b = blob)
mysqli_stmt_bind_param($stmt, "i", $user_id);

// EKSEKUSI STATEMENT
mysqli_stmt_execute($stmt);

// AMBIL HASIL
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Favorit - GlowMatch</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
        background-color: #fff7fb;
        font-family: "Poppins", sans-serif;
        margin: 0;
        }

        /* KONTEN */
        .content {
            margin-top: 90px;
            padding: 60px 60px;
        }

        .intro {
            text-align: center;
            margin-bottom: 40px;
        }

        .intro h2 {
            color: #333;
            font-size: 1.8rem;
            margin-bottom: 10px;
        }

        .intro p {
            color: #666;
        }

        /* GRID CARD */
        .favorites-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            align-items: stretch;
            max-width: 1100px;
            width: 100%;
            margin: 0 auto;
        }

        .product-card {
            background: rgba(255, 255, 255, 0.7);
            border: 1px solid rgba(255, 192, 203, 0.3);
            border-radius: 25px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
            backdrop-filter: blur(8px);
            box-shadow: 0 8px 25px rgba(244, 143, 177, 0.15);
            display: flex;
            flex-direction: column; /* Mengatur arah vertikal */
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
            background: transparent;
            border-radius: 15px;
            margin-bottom: 12px;
            display: block;
        }

        /* TEKS */
        .product-card h3 {
            color: #333;
            font-size: 1.1rem;
            margin-bottom: 6px;
            min-height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .product-card p {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 8px;
        }

        .product-card p b {
            color: #444;
        }

        .card-footer { 
            margin-top: auto; 
            padding-top: 10px; 
        }

        .product-card .price {
            font-size: 1rem;
            font-weight: 600;
            color: #f48fb1;
            margin: 10px 0 5px 0; 
        }

        .product-card .skin-type {
            color: #555;
            margin-bottom: 15px; 
        }

        /* TOMBOL */
        .btn-hapus {
            padding: 8px 15px;
            border-radius: 10px;
            border: none;
            background: #f48fb1;
            color: white;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-hapus:hover {
            background: #e57fa3;
        }

        /* EMPTY STATE */
        .empty {
            grid-column: 1 / -1;
            text-align: center;
            color: #888;
            font-size: 1.1rem;
        }
    </style>
</head>

<body>
<div id="sidebar" class="sidebar">
    <ul>
        <li><a href="index.php">Beranda</a></li>
        <li><a href="quiz.php">Analisis Kulit</a></li>
        <li><a href="rekomendasi.php">Rekomendasi Produk</a></li>
        <li><a href="jadwal.php">Jadwal Skincare</a></li>
        <li><a href="progress.php">Progress Tracker</a></li>
    </ul>
</div>

<header class="navbar">
    <div class="hamburger" id="hamburger">
        <div></div>
        <div></div>
        <div></div>
    </div>

    <div class="logo">Glow<span>Match</span></div>

    <nav>
        <ul id="navMenu">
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

<section class="content">
    <div class="intro">
        <h2>Produk Favorit Kamu</h2>
        <p>Koleksi produk pilihanmu</p>
    </div>

    <div class="favorites-container">
        <?php if (mysqli_num_rows($result) == 0): ?>

            <p class="empty">Belum ada produk favorit 💔</p>

        <?php else: ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <div class="product-card">
                    <img src="<?= htmlspecialchars($row['image_url']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">

                    <h3><?= htmlspecialchars($row['name']) ?></h3>
                    <p><b><?= htmlspecialchars($row['brand']) ?></b></p>
                    <p><?= htmlspecialchars($row['description']) ?></p>
                    
                    <div class="card-footer">
                        <p class="price"><?= htmlspecialchars($row['price']) ?></p>
                        <p class="skin-type"><?= htmlspecialchars($row['skin_type']) ?></p>

                        <form action="delete_favorit.php" method="POST">
                            <input type="hidden" name="fav_id" value="<?= htmlspecialchars($row['fav_id']) ?>">
                            <button class="btn-hapus">Hapus dari Favorit</button>
                        </form>
                    </div>
                    </div>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>
</section>

<footer>
    <p>© 2025 GlowMatch. All rights reserved.</p>
</footer>

<script>
    document.addEventListener("DOMContentLoaded", () => {

        // ====== NAVBAR LOGIN USER ======
        const username = "<?= addslashes($username) ?>";
        const nav = document.getElementById("navMenu");

        if (nav) {
            nav.innerHTML = `
                <li><a href="index.php">Beranda</a></li>
                <li><a href="favorit.php" title="Favorit">
                    <i class="fa-solid fa-heart" style="color:#ff6fa8;"></i>
                </a></li>
                <li><span class="hi-user">Hi, ${username}!</span></li>
                <li>
                    <form id="logoutForm" action="logout.php" method="POST" style="display:inline;">
                        <button class="logout-icon" style="background:none;border:none;cursor:pointer;font-size:18px;">
                            <i class="fa-solid fa-right-from-bracket"></i>
                        </button>
                    </form>
                </li>
            `;
        }

        // ====== HAMBURGER MENU ======
        const hamburger = document.getElementById("hamburger");
        const sidebar = document.getElementById("sidebar");

        if (hamburger && sidebar) {
            hamburger.addEventListener("click", () => {
                sidebar.classList.toggle("active");
            });
        }

        // ====== VALIDASI LOGOUT ======
        const logoutForm = document.getElementById("logoutForm");
        // Karena JS di atas membuat ulang form, pastikan kita mengambil elemen yang baru dibuat
        // Kita cek apakah ada form yang dibuat oleh JS
        document.addEventListener('submit', function(e) {
            if (e.target && e.target.id === 'logoutForm') {
                if (!confirm("Apakah kamu yakin ingin logout?")) {
                    e.preventDefault();
                }
            }
        });

        // ====== VALIDASI HAPUS FAVORIT ======
        document.querySelectorAll("form[action='delete_favorit.php']").forEach(form => {
            form.addEventListener("submit", function(e) {
                const confirmDelete = confirm("Yakin ingin menghapus produk ini dari favorit?");
                if (!confirmDelete) {
                    e.preventDefault();
                }
            });
        });
    });

</script>
</body>
</html>