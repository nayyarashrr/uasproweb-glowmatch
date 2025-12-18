<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit;
}
$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuis GlowMatch</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="quiz-page">

<!-- SIDEBAR -->
<div id="sidebar" class="sidebar">
    <ul>
        <li><a href="index.php">Beranda</a></li>
        <li><a href="quiz.php" class="active">Analisis Kulit</a></li>
        <li><a href="rekomendasi.php">Rekomendasi Produk</a></li>
        <li><a href="jadwal.php">Jadwal Skincare</a></li>
        <li><a href="progress.php">Progress Tracker</a></li>
    </ul>
</div>

<!-- NAVBAR -->
<header class="navbar">
    <div class="hamburger" id="hamburger">
        <div></div><div></div><div></div>
    </div>

    <div class="logo">Glow<span>Match</span></div>

    <nav>
        <ul>
            <li><a href="index.php">Beranda</a></li>
            <li><a href="favorit.php" title="Favorit"><i class="fa-regular fa-heart"></i></a></li>
            <li><span class="hi-user">Hi, <?= htmlspecialchars($username) ?>!</span></li>
            <li>
                 <form id="logoutForm" action="logout.php" method="POST" style="display:inline;">
                    <button class="logout-icon" style="background:none;border:none;cursor:pointer;">
                        <i class="fa-solid fa-right-from-bracket"></i>
                    </button>
                </form>
            </li>
        </ul>
    </nav>
</header>

<div class="quiz-container">
  <div class="quiz-box">

    <!-- START SCREEN -->
    <div id="start-screen" class="quiz-section">
      <h1 class="title">Pilih Kuis Kamu</h1>
      <p class="subtitle">Temukan rekomendasi skincare dan makeup yang cocok untukmu.</p>
      <div class="btn-group">
        <button id="start-skin" class="btn-primary">Kuis Analisis Kulit</button>
        <button id="start-makeup" class="btn-secondary">Kuis Makeup Match</button>
      </div>
    </div>

    <!-- QUIZ SCREEN -->
    <div id="quiz-screen" class="quiz-section hidden">
      <div class="question-header">
        <p id="progress-text" class="progress-text"></p>
      </div>
      <p id="question-text" class="question-text"></p>
      <div id="options" class="options"></div>
      <div class="btn-group">
        <button id="back-btn" class="btn-secondary">Kembali</button>
        <button id="next-btn" class="btn-primary next" disabled>Selanjutnya</button>
      </div>
    </div>

    <!-- RESULT SCREEN -->
    <div id="result-screen" class="quiz-section hidden">
      <div class="result-box">
        <p id="result-text" class="result-text"></p>
        <button id="restart-btn" class="btn-primary">Ulangi Kuis</button>
        <a href="index.php" class="btn-secondary">Kembali ke Beranda</a>
      </div>
    </div>
  </div>
</div>
<script>
  const sidebar = document.getElementById("sidebar");
  const hamburger = document.getElementById("hamburger");

  hamburger.addEventListener("click", () => {
      sidebar.classList.toggle("active");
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

  //=== INISIALISASI ELEMEN DOM 
  const startScreen = document.getElementById("start-screen");
  const quizScreen = document.getElementById("quiz-screen");
  const resultScreen = document.getElementById("result-screen");
  const startSkinBtn = document.getElementById("start-skin");
  const startMakeupBtn = document.getElementById("start-makeup");
  const nextBtn = document.getElementById("next-btn");
  const restartBtn = document.getElementById("restart-btn");
  const questionText = document.getElementById("question-text");
  const optionsContainer = document.getElementById("options");
  const progressText = document.getElementById("progress-text");
  const resultText = document.getElementById("result-text");

  // === QUIZ QUESTIONS ===
  const skinQuestions = [
    { question: "Bagaimana kondisi kulitmu saat ini?", options: ["Kering", "Berminyak", "Normal", "Sensitif"] },
    { question: "Apakah kulitmu mudah iritasi?", options: ["Ya", "Tidak"] },
    { question: "Apakah kulitmu mudah kusam?", options: ["Ya", "Tidak"] },
    { question: "Seberapa sering kulitmu mengelupas?", options: ["Sering", "Kadang", "Jarang"] },
    { question: "Apakah kulitmu cenderung berjerawat?", options: ["Ya", "Tidak"] },
    { question: "Seberapa sering kulitmu terasa berminyak?", options: ["Sering", "Kadang", "Jarang"] }
  ];

  const makeupQuestions = [
    { question: "Warna foundation favoritmu?", options: ["Cerah","Medium","Gelap","Olive"] },
    { question: "Lebih suka makeup natural atau bold?", options: ["Natural","Bold"] },
    { question: "Jenis lipstik favorit?", options: ["Matte","Glossy","Tint","None"] },
    { question: "Suka eyeshadow warna terang?", options: ["Ya","Tidak"] },
    { question: "Seberapa sering highlighter?", options: ["Sering","Kadang","Jarang"] },
    { question: "Suka makeup tahan lama?", options: ["Ya","Tidak"] }
  ];

  let currentQuiz = [];
  let answers = [];
  let questionIds = [];
  let currentQuizType = "";
  let currentIndex = 0;

  // === START QUIZ ===
  function startQuiz(type) {
      console.log("Mulai quiz:", type);

      fetch("get_questions.php?type=" + type)
          .then(res => res.json())
          .then(data => {
              console.log("Data dari database:", data); // << CEK INI
              if (data.length === 0) {
              alert("Pertanyaan tidak ditemukan di database.");
              return;
              }

              currentQuiz = data;
              answers = [];
              questionIds = data.map(q => q.id);
              currentIndex = 0;

              startScreen.classList.add("hidden");
              quizScreen.classList.remove("hidden");

              showQuestion();
          })
          .catch(err => {
              console.error("ERROR fetch:", err);
          });
  }

  // === QUIZ BUTTON ===
  startSkinBtn.addEventListener("click", () => {
    currentQuizType = "skin";
    startQuiz("skin");
  });

  startMakeupBtn.addEventListener("click", () => {
    currentQuizType = "makeup";
    startQuiz("makeup");
  });


  // === SHOW QUESTIONS ===
  function showQuestion() {
    nextBtn.disabled = true;
    nextBtn.style.opacity = 0.5;

    const currentQ = currentQuiz[currentIndex];
    questionText.textContent = currentQ.question;
    optionsContainer.innerHTML = "";

    currentQ.options.forEach(option => {
      const btn = document.createElement("button");
      btn.textContent = option;
      btn.className = "option-btn";

      btn.onclick = () => {
        answers[currentIndex] = option;
        [...optionsContainer.children].forEach(b => b.classList.remove("selected"));
        btn.classList.add("selected");
        nextBtn.disabled = false;
        nextBtn.style.opacity = 1;
      };

      optionsContainer.appendChild(btn);
    });

    progressText.textContent = `Pertanyaan ${currentIndex + 1} dari ${currentQuiz.length}`;
  }

  document.getElementById("back-btn").onclick = () => {
    if (currentIndex > 0) {
      currentIndex--;
      showQuestion();
    } else {
      quizScreen.classList.add("hidden");
      startScreen.classList.remove("hidden");
    }
  };

  nextBtn.onclick = () => {
    currentIndex++;
    if (currentIndex < currentQuiz.length) showQuestion();
    else showResult();
  };

  restartBtn.onclick = () => {
    resultScreen.classList.add("hidden");
    startScreen.classList.remove("hidden");
  };

  //=== GET SKIN TYPE BASED ON QUIZ ===
  function getSkinType(answers) {
    const kondisi = answers[0];
    const iritasi = answers[1];
    const mengelupas = answers[3];
    const acne = answers[4];
    const oily = answers[5];

    if (iritasi === "Ya" || kondisi === "Sensitif") {
      return "Sensitive Skin";
    }
    if (kondisi === "Kering" || mengelupas === "Sering") {
      return "Dry Skin";
    }
    if (kondisi === "Berminyak" || oily === "Sering" || acne === "Ya") {
      return "Oily Skin";
    }

    return "Normal Skin";
  }

  //=== SKIN AND MAKEUP CATEGORY ===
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


  // === SAVE TO DATABASE ====
  function saveResultToDB(resultText) {
    const quizType = currentQuizType;
    const resultJSON = JSON.stringify(resultText);

    fetch("save_quiz.php", {
        method: "POST",
        credentials: "include",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body:
          "quiz_type=" + encodeURIComponent(quizType) +
          "&answers=" + encodeURIComponent(resultJSON)
    })
    .then(res => res.text())
    .then(res => console.log("Server:", res));
  }

  // === SCORE SKINCARE ===
  function determineSkinType(answers) {
      // Jawaban pertama memberi perkiraan awal
      let base = answers[0].toLowerCase();

      let score = {
          kering: 0,
          berminyak: 0,
          normal: 0,
          sensitif: 0
      };

      // Skor dasar dari jawaban pertama
      if (base.includes("kering")) score.kering += 2;
      if (base.includes("berminyak")) score.berminyak += 2;
      if (base.includes("normal")) score.normal += 2;
      if (base.includes("sensitif")) score.sensitif += 2;

      // Pertanyaan lain memperkuat
      answers.forEach(ans => {
          ans = ans.toLowerCase();

          if (ans.includes("iritasi") || ans.includes("ya")) 
              score.sensitif++;

          if (ans.includes("mengelupas") || ans.includes("sering"))
              score.kering++;

          if (ans.includes("berminyak"))
              score.berminyak++;

          if (ans.includes("jerawat"))
              score.berminyak++; // oily skin lebih rentan
      });

      // Tentukan hasil akhir
      let maxScore = Math.max(
          score.kering, 
          score.berminyak, 
          score.normal, 
          score.sensitif
      );

      if (maxScore === score.kering) return "Kering";
      if (maxScore === score.berminyak) return "Berminyak";
      if (maxScore === score.sensitif) return "Sensitif";
      return "Normal";
  }

  // === SCORE MAKEUP ===
  function determineMakeupStyle(answers) {
      let scoreNatural = 0;
      let scoreBold = 0;

      const style = answers[1];
      const lip = answers[2];
      const eyeshadow = answers[3];
      const highlighter = answers[4];

      if (style === "Natural") scoreNatural += 3;
      if (style === "Bold") scoreBold += 3;

      if (lip === "Matte") scoreBold++;
      if (lip === "Glossy" || lip === "Tint" || lip === "None") scoreNatural++;

      if (eyeshadow === "Ya") scoreBold++;
      if (eyeshadow === "Tidak") scoreNatural++;

      if (highlighter === "Sering") scoreBold++;
      if (highlighter === "Kadang" || highlighter === "Jarang") scoreNatural++;

      // 🔥 FIX di sini
      if (scoreBold > scoreNatural) return "Bold";
      return "Natural";
  }


  // === SHOW RESULT ===
  function showResult() {

      let skinType = "";
      let recommended = [];

      // ==== HASIL QUIZ SKINCARE ====
      if (currentQuizType === "skin") {

          skinType = getSkinType(answers);
          recommended = skinTypeToCategory[skinType];

          saveResultToDB(skinType);

          resultText.innerHTML = `
              <h2>Hasil Kuis</h2>
              <p>Tipe kulit kamu: <b>${skinType}</b></p>

              <a href="rekomendasi.php?skin=${encodeURIComponent(skinType)}" 
                class="btn next">
                Lihat Rekomendasi Produk
              </a>
          `;

          quizScreen.classList.add("hidden");
          resultScreen.classList.remove("hidden");
          return;
      }

      // ==== HASIL QUIZ MAKEUP ====
      if (currentQuizType === "makeup") {

          const makeupStyle = determineMakeupStyle(answers);
          saveResultToDB(makeupStyle);

          resultText.innerHTML = `
              <h2>Hasil Kuis Makeup</h2>
              <p>Gaya makeup kamu: <b>${makeupStyle}</b></p>

              <a href="rekomendasi.php?makeup=${encodeURIComponent(makeupStyle)}" 
                class="btn next">
                Lihat Rekomendasi Produk
              </a>
          `;

          quizScreen.classList.add("hidden");
          resultScreen.classList.remove("hidden");
          return;
      }
  }

</script>
