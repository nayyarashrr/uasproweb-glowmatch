<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['user_id'])) {
    die("not_logged_in");
}

// Jika bukan request POST, jangan apa-apa
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit; // diam saja, jangan kasih error!
}


$user_id = $_SESSION['user_id'];
$quiz_type = $_POST['quiz_type'];   // skin / makeup
$answers = $_POST['answers'];       // JSON jawaban
if ($quiz_type === "skin") {
    $_SESSION['skin_type_result'] = $_POST['answers'];
}


// Ambil quiz_type_id
$stmt = $conn->prepare("SELECT id FROM quiz_types WHERE name=?");
$stmt->bind_param("s", $quiz_type);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();

if (!$row) die("quiz_type_not_found");

$quiz_type_id = $row['id'];

// Simpan ke quiz_results
$stmt2 = $conn->prepare("
    INSERT INTO quiz_results (user_id, quiz_type_id, result_text) 
    VALUES (?, ?, ?)
");
$stmt2->bind_param("iis", $user_id, $quiz_type_id, $answers);
$stmt2->execute();

echo "saved";
