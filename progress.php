<?php
// MULAI SESSION
session_start();

// CEK LOGIN USER
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// AMBIL USERNAME
$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="id">
  <head>
    
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>GlowMatch - Skin Analysis & Beauty Companion</title>
    <link rel="stylesheet" href="style.css" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    />
  </head>
   <style>

      /* SECTION PROGRESS TRACKER */
      #progressTracker {
        text-align: center;
        margin: 100px auto;
        max-width: 900px;
        padding: 0 20px;
      }
      /* JUDUL SECTION */
      #progressTracker h2 {
        font-size: 2rem;
        font-weight: 700;
        color: #333;
        margin-bottom: 8px;
      }

      /* DESKRIPSI */
      #progressTracker p {
        color: #666;
        margin-bottom: 40px;
        font-size: 1rem;
      }

      /* KARTU */
      .tracker-card {
        background: #fff;
        border: 2px solid #fde3ec;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.05);
        margin-bottom: 25px;
        text-align: left;
      }

      /* JUDUL KARTU */
      .tracker-card h3 {
        color: #444;
        margin-bottom: 15px;
        font-weight: 600;
      }

      /* FORM TRACKER */
      .tracker-form {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
      }

      /* INPUT FORM */
      .tracker-form input {
        flex: 1;
        min-width: 160px;
        padding: 8px 12px;
        border-radius: 10px;
        border: 1px solid #f8cfe0;
        outline: none;
      }

      /* TOMBOL */
      .btn {
        background-color: #f48fb1;
        color: #fff;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        transition: 0.3s;
        padding: 8px 15px;
      }

      .btn:hover {
        background-color: #e57fa3;
      }

      .btn-small {
        background-color: #f8bcd0;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 5px 8px;
        margin: 0 3px;
        cursor: pointer;
      }

      .btn-delete {
        background-color: #ffb3c6;
      }

      .chart-container {
        width: 100%;
        max-width: 700px;
        margin: 0 auto;
      }

      /* TABEL */
      table {
        width: 100%;
        border-collapse: collapse;
        border-radius: 10px;
        overflow: hidden;
      }

      th,
      td {
        padding: 10px 8px;
        border-bottom: 1px solid #f1f1f1;
        text-align: center;
      }

      th {
        background-color: #fde3ec;
        color: #333;
      }

      tr:hover {
        background-color: #fff0f5;
      }

      /* FOOTER */
      footer {
        text-align: center;
        padding: 1rem;
        background-color: #fff;
        box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.05);
        font-size: 0.9rem;
        color: #777;
      }
    </style>
    
  <body>

    <!-- SIDEBAR -->
    <div id="sidebar" class="sidebar">
      <ul>
        <li><a href="index.php">Beranda</a></li>
        <li><a href="quiz.php">Analisis Kulit</a></li>
        <li><a href="rekomendasi.php">Rekomendasi Produk</a></li>
        <li><a href="jadwal.php">Jadwal Skincare</a></li>
        <li><a href="progress.php" class="active">Progress Tracker</a></li>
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
          <li><a href="index.php" class="active">Beranda</a></li>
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
    <script>

      //=== UPDATE NAVBAR SETELAH LOGIN ===
      document.addEventListener("DOMContentLoaded", () => {
        const nav = document.querySelector("nav ul");
        nav.innerHTML = `
          <li><a href="index.php">Beranda</a></li>
          <li><a href="favorit.php" title="Favorit"><i class="fa-regular fa-heart"></i></a></li>
          <li><span class="hi-user">Hi, <?= $username ?>!</span></li>
          <li>
            <form id="logoutForm" action="logout.php" method="POST" style="display:inline;">
              <button class="logout-icon" style="background:none;border:none;cursor:pointer;font-size:18px;">
                <i class="fa-solid fa-right-from-bracket"></i>
              </button>
            </form>
          </li>
        `;

        //=== MULAI QUIZ DEFAULT ===
        startQuiz("skin"); 
      });
    </script>
  
    <!-- SECTION PROGRESS TRACKER -->
    <section id="progressTracker" class="progress-section">
      <h2>Pantau Perkembangan Kulitmu</h2>
      <p>
        Lihat bagaimana kondisi kulitmu berubah dari waktu ke waktu dan temukan
        rutinitas yang paling cocok
      </p>

      <!-- FORM INPUT -->
      <div class="tracker-card">
        <h3>Tambah Catatan Harian</h3>
        <div class="tracker-form">
          <input type="date" id="dateInput" />
          <input
            type="number"
            id="conditionInput"
            min="0"
            max="10"
            placeholder="Skor kondisi kulit (0–10)"
          />
          <input type="text" id="noteInput" placeholder="Catatan singkat..." />
          <button class="btn" onclick="addProgress()">Simpan</button>
        </div>
      </div>

      <!-- GRAFIK -->
      <div class="tracker-card">
        <h3>Grafik Perkembangan</h3>
        <div class="chart-container">
          <canvas id="progressChart"></canvas>
        </div>
      </div>

      <!-- RIWAYAT -->
      <div class="tracker-card">
        <h3>Riwayat Catatan</h3>
        <table>
          <thead>
            <tr>
              <th>Tanggal</th>
              <th>Skor</th>
              <th>Catatan</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody id="progressTableBody"></tbody>
        </table>
      </div>
    </section>

    <!-- FOOTER -->
    <footer>
      <p>© 2025 GlowMatch. All rights reserved.</p>
    </footer>

    <!-- CHART JS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
      
      //=== VALIDASI LOGOUT ===
      document.addEventListener("DOMContentLoaded", () => {
        const logoutForm = document.getElementById("logoutForm");

        if (logoutForm) {
          logoutForm.addEventListener("submit", function (e) {
            const yakin = confirm("Apakah kamu yakin ingin logout?");
            if (!yakin) e.preventDefault();
          });
        }
      });
      
      //=== DATA PROGRESS ===
      let progressData = [];
      function loadProgress() {
        fetch("get_progress.php")
          .then(res => res.json())
          .then(data => {
            progressData = data;
            renderChart();
            renderTable();
          });
      }

      loadProgress();

      const ctx = document.getElementById("progressChart").getContext("2d");
      let progressChart = null;

      //=== RENDER GRAFIK ===
      function renderChart() {
        const labels = progressData.map((d) => d.progress_date);
        const values = progressData.map((d) => d.skin_condition);
        if (progressChart) progressChart.destroy();
        progressChart = new Chart(ctx, {
          type: "line",
          data: {
            labels,
            datasets: [
              {
                label: "Kondisi Kulit (0–10)",
                data: values,
                borderColor: "#f48fb1",
                backgroundColor: "rgba(244,143,177,0.15)",
                tension: 0.3,
                fill: true,
                pointRadius: 5,
                pointBackgroundColor: "#f06292",
              },
            ],
          },
          options: {
            scales: {
              y: { beginAtZero: true, max: 10 },
            },
            plugins: { legend: { display: false } },
          },
        });
      }

      //=== RENDER TABEL ===
      function renderTable() {
        const table = document.getElementById("progressTableBody");
        table.innerHTML = "";

        progressData.forEach((item) => {
          table.innerHTML += `
            <tr>
              <td>${item.progress_date}</td>
              <td>${item.skin_condition}</td>
              <td>${item.note}</td>
              <td>
                <button class="btn-small btn-delete" onclick="deleteProgress(${item.id})">🗑</button>
              </td>
            </tr>
          `;
        });
      }

      //=== TAMBAH DATA ===
      function addProgress() {
        const date = document.getElementById("dateInput").value;
        const condition = document.getElementById("conditionInput").value;
        const note = document.getElementById("noteInput").value;

        if (!date || condition === "") {
          alert("Isi tanggal dan skor dulu ya");
          return;
        }

        fetch("add_progress.php", {
          method: "POST",
          headers: { "Content-Type": "application/x-www-form-urlencoded" },
          body: `date=${date}&condition=${condition}&note=${encodeURIComponent(note)}`
        })
          .then(res => res.text())
          .then(res => {
            if (res === "success") {
              loadProgress();
              document.getElementById("dateInput").value = "";
              document.getElementById("conditionInput").value = "";
              document.getElementById("noteInput").value = "";
            } else {
              alert("Gagal menyimpan");
            }
          });
      }

      //=== EDIT DATA ===
      function editProgress(index) {
        const item = progressData[index];
        const newCondition = prompt("Masukkan skor baru:", item.condition);
        const newNote = prompt("Ubah catatan:", item.note);
        if (newCondition !== null) {
          progressData[index].condition = newCondition;
          progressData[index].note = newNote;
          localStorage.setItem("progressData", JSON.stringify(progressData));
          renderChart();
          renderTable();
        }
      }

      //=== HAPUS DATA ===
      function deleteProgress(id) {
      if (!confirm("Hapus catatan ini?")) return;

      fetch("delete_progress.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `id=${id}`
      })
        .then(res => res.text())
        .then(res => {
          if (res === "deleted") {
            loadProgress();
          } else {
            alert("Gagal menghapus");
          }
        });
    }

      renderChart();
      renderTable();
    </script>

    <script>
      const sidebar = document.getElementById("sidebar");
      const hamburger = document.getElementById("hamburger");

      //=== TOGGLE SIDEBAR ===
      hamburger.addEventListener("click", () => {
        sidebar.classList.toggle("active");
      });
    </script>
  </body>
</html>
