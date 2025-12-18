<?php
session_start();
$isLogin = isset($_SESSION['username']);
$username = $isLogin ? $_SESSION['username'] : null;
?>

<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Jadwal Skincare | GlowMatch</title>
    <link rel="stylesheet" href="style.css" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    />
    <style>
      /* =================== RESET & FONT =================== */
      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: "Poppins", sans-serif;
      }
      body {
        background-color: #fafafa;
        color: #333;
        min-height: 100vh;
        padding-top: 80px; /* tinggi navbar */
        overflow-x: hidden;
      }
      .page-wrapper {
        min-height: calc(100vh - 80px); /* dikurangi tinggi navbar */
        display: flex;
        flex-direction: column;
        align-items: center;
      }

      /* =================== NAVBAR =================== */
      .navbar {
        position: fixed;
        top: 0;
        width: 100%;
        background: #fff;
        padding: 1rem 2rem;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        display: flex;
        justify-content: space-between;
        align-items: center;
        z-index: 300;
        gap: 1rem;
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
      nav {
        margin-left: auto;
      }

      nav ul {
        display: flex;
        list-style: none;
        gap: 1.5rem;
        margin: 0;
        padding: 0;
      }

      nav a {
        text-decoration: none;
        color: #4a3c40;
        font-weight: 500;
        transition: 0.3s;
      }

      nav a:hover,
      nav a.active {
        color: #e17aa5;
      }

      /* HAMBURGER UNTUK MOBILE */
      .hamburger {
        width: 30px;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        height: 20px;
      }

      .hamburger div {
        height: 3px;
        background-color: #e17aa5;
        border-radius: 2px;
      }

      /* =================== KALENDER =================== */
     .calendar-container {
        max-width: 600px;
        width: 100%;
        margin-top: 2rem;
        margin-bottom: 2rem;
       
        padding: 1rem;
        background-color: #fff;
        border-radius: 15px;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        text-align: center;
      
        flex-grow: 0; 
        flex-shrink: 0;
        align-self: unset;
      }
      .calendar-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
      }
      .calendar-header h2 {
        color: #e17aa5;
        font-size: 1.2rem;
      }
      .calendar-header button {
        background-color: #e17aa5;
        color: #fff;
        border: none;
        padding: 0.5rem 0.6rem;
        border-radius: 8px;
        cursor: pointer;
        transition: 0.3s;
      }
      .calendar-header button:hover {
        background-color: #cf6894;
      }
      .calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 10px;
      }
      .day {
        background-color: #fdf5f8;
        border-radius: 10px;
        padding: 0.6rem;
        min-height: 80px;
        cursor: pointer;
        transition: 0.3s;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
      }
      .day:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
        background-color: #ffe3ef;
      }
      .day-note {
        font-size: 0.85rem;
        color: #555;
        margin-top: 5px;
        word-wrap: break-word;
      }

      /* =================== POP-UP NOTE =================== */
      .note-box {
        display: none;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background-color: #fff;
        padding: 2rem;
        border-radius: 20px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
        z-index: 400;
        width: 90%;
        max-width: 400px;
      }
      .note-box.active {
        display: block;
      }
      .note-box h3 {
        color: #e17aa5;
        margin-bottom: 1rem;
      }
      .note-box textarea {
        width: 100%;
        height: 120px;
        padding: 10px;
        border-radius: 10px;
        border: 1px solid #ddd;
        resize: none;
        outline: none;
      }
      .note-box button {
        margin-top: 12px;
        padding: 10px 18px;
        border: none;
        border-radius: 10px;
        background-color: #e17aa5;
        color: #fff;
        cursor: pointer;
        transition: 0.3s;
      }
      .note-box button:hover {
        background-color: #cf6894;
      }

      /* =================== NOTIFIKASI =================== */
      .notif {
        position: fixed;
        bottom: 20px;
        right: 20px;
        background-color: #e17aa5;
        color: #fff;
        padding: 12px 20px;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.3s ease;
        z-index: 200;
      }
      .notif.show {
        opacity: 1;
        pointer-events: auto;
      }

      /* =================== FOOTER =================== */
      footer {
        text-align: center;
        padding: 1rem;
        background-color: #fff;
        box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.05);
        font-size: 0.9rem;
        color: #777;
        margin-top: auto;
      }

      /* RESPONSIVE */
      @media (max-width: 768px) {
        nav ul {
          display: none;
        }
        .hamburger {
          display: flex;
        }
      }
    </style>
  </head>
  <body>

    <div class="page-wrapper"> 

    <!-- SIDEBAR -->
    <div id="sidebar" class="sidebar">
      <ul>
        <li><a href="index.php">Beranda</a></li>
        <li><a href="quiz.php">Analisis Kulit</a></li>
        <li><a href="rekomendasi.php">Rekomendasi Produk</a></li>
        <li><a href="jadwal.php" class="active">Jadwal Skincare</a></li>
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
        </ul>
      </nav>
    </header>
    <script>

      // ============== CEK LOGIN & UPDATE NAVBAR ================= //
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
      
    </script>

    <!-- CALENDAR SECTION -->
    <section class="calendar-container">
      <div class="calendar-header">
        <button id="prevMonth">←</button>
        <h2 id="monthYear"></h2>
        <button id="nextMonth">→</button>
      </div>
      <div class="calendar-grid" id="calendarGrid"></div>
    </section>

    <!-- POP-UP NOTE -->
    <div class="note-box" id="noteBox">
      <h3 id="noteDateTitle"></h3>
      <textarea
        id="noteInput"
        placeholder="Tulis catatan skincare..."
      ></textarea>
      <button id="saveNote">Simpan</button>
      <button id="deleteNote" style="background:#999;margin-left:10px;">Hapus</button>
    </div>

    <!-- NOTIFIKASI -->
    <div id="notif" class="notif"></div>
    </div>

    <!-- FOOTER -->
    <footer>
      <p>© 2025 GlowMatch. All rights reserved.</p>
    </footer>

    <!-- JS -->
    <script>
      const sidebar = document.getElementById("sidebar");
      const hamburger = document.getElementById("hamburger");

      hamburger.addEventListener("click", () => {
        sidebar.classList.toggle("active");
      });

      // ================ VALIDASI LOGOUT ================== //
      document.addEventListener("DOMContentLoaded", () => {
        const logoutForm = document.getElementById("logoutForm");

        if (logoutForm) {
          logoutForm.addEventListener("submit", function (e) {
            const yakin = confirm("Apakah kamu yakin ingin logout?");
            if (!yakin) e.preventDefault();
          });
        }
      });

      // =================== CALENDAR JS ================ //
      const calendarGrid = document.getElementById("calendarGrid");
      const monthYear = document.getElementById("monthYear");
      const prevMonth = document.getElementById("prevMonth");
      const nextMonth = document.getElementById("nextMonth");
      const noteBox = document.getElementById("noteBox");
      const noteInput = document.getElementById("noteInput");
      const noteDateTitle = document.getElementById("noteDateTitle");
      const saveNote = document.getElementById("saveNote");
      const deleteNote = document.getElementById("deleteNote");
      let selectedKey = "";
      const notif = document.getElementById("notif");

      let currentDate = new Date();
      const user_id = <?= $_SESSION['user_id'] ?>;
      let notes = {};

      function loadNotes() {
        fetch("get_notes.php")
          .then(res => res.json())
          .then(data => {
            notes = {};
            data.forEach(item => {
              notes[item.routine_time] = item.note; 
            });
            renderCalendar();
          });
      }

      function showNotif(message) {
        notif.textContent = message;
        notif.classList.add("show");
        setTimeout(() => notif.classList.remove("show"), 4000);
      }
      function renderCalendar() {
        const year = currentDate.getFullYear();
        const month = currentDate.getMonth();
        const firstDay = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        const monthNames = [
          "Januari",
          "Februari",
          "Maret",
          "April",
          "Mei",
          "Juni",
          "Juli",
          "Agustus",
          "September",
          "Oktober",
          "November",
          "Desember",
        ];
        
        monthYear.textContent = `${monthNames[month]} ${year}`;
        calendarGrid.innerHTML = "";

        for (let i = 0; i < firstDay; i++) {
          const empty = document.createElement("div");
          calendarGrid.appendChild(empty);
        }

        for (let day = 1; day <= daysInMonth; day++) {
          const cell = document.createElement("div");
          cell.classList.add("day");
          cell.textContent = day;

          const m = String(month + 1).padStart(2, "0");
          const d = String(day).padStart(2, "0");
          const key = `${year}-${m}-${d}`;

          if (notes[key]) {
            const note = document.createElement("div");
            note.classList.add("day-note");
            note.textContent = notes[key];
            cell.appendChild(note);
          }

          cell.addEventListener("click", () => openNoteBox(key, day));
          calendarGrid.appendChild(cell);
        }
      }

      function openNoteBox(key, day) {
        selectedKey = key;
        noteBox.classList.add("active");
        noteDateTitle.textContent = `Catatan: ${day} ${monthYear.textContent}`;
        noteInput.value = notes[key] || "";
      }
      saveNote.onclick = () => {
      const note = noteInput.value.trim();

        if (note === "") {
          alert("Catatan tidak boleh kosong!");
          return;
        }
        if (!selectedKey) {
          alert("Klik tanggal dulu!");
          return;
        }
        fetch("save_note.php", {
          method: "POST",
          headers: {
            "Content-Type": "application/x-www-form-urlencoded"
          },
          body: `routine_time=${selectedKey}&note=${encodeURIComponent(note)}`
        })
        .then(res => res.text())
        .then(res => {
          showNotif("Catatan berhasil disimpan!");
          noteBox.classList.remove("active");
          loadNotes();
        });
      };
      
      deleteNote.onclick = () => {
        if (!selectedKey) {
          alert("Pilih tanggal dulu!");
          return;
        }

        if (!confirm("Yakin mau hapus catatan ini?")) return;

        fetch("delete_note.php", {
          method: "POST",
          headers: {
            "Content-Type": "application/x-www-form-urlencoded"
          },
          body: `user_id=${user_id}&routine_time=${selectedKey}`
        })
        .then(res => res.text())
        .then(res => {
          if (res === "deleted") {
            showNotif("Catatan berhasil dihapus!");
            noteBox.classList.remove("active");
            loadNotes();
          }
        });
      };
  
      prevMonth.addEventListener("click", () => {
        currentDate.setMonth(currentDate.getMonth() - 1);
        renderCalendar();
      });

      nextMonth.addEventListener("click", () => {
        currentDate.setMonth(currentDate.getMonth() + 1);
        renderCalendar();
      });

      window.addEventListener("click", (e) => {
        if (e.target === noteBox) noteBox.classList.remove("active");
      });

      function checkTodayNote() {
        const today = new Date();

        const y = today.getFullYear();
        const m = String(today.getMonth() + 1).padStart(2, "0");
        const d = String(today.getDate()).padStart(2, "0");

        const key = `${y}-${m}-${d}`; 
        if (notes[key]) {
          showNotif(`Saatnya memakai: ${notes[key]}`);
        }
      }

      loadNotes();
      setTimeout(checkTodayNote, 1000);

    </script>
  </body>
</html>