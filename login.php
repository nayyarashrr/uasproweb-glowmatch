<?php
session_start();
include "koneksi.php";
header('Content-Type: application/json; charset=utf-8');

// Pastikan semua input ada
$username = isset($_POST['username']) ? trim($_POST['username']) : null;
$password = isset($_POST['password']) ? $_POST['password'] : null;

if (!$username || !$password) {
    echo json_encode(["status" => "NO_POST", "message" => "Field tidak lengkap"]);
    exit;
}

// CARI USER
$sql = "SELECT id, username, password FROM users WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {

    // Cek password hash
    if (password_verify($password, $row['password'])) {

        // SIMPAN SESI
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['username'] = $row['username'];

        // SIMPAN LOG LOGIN (ke tabel login_logs)
        $log = $conn->prepare("INSERT INTO login_logs (user_id) VALUES (?)");
        $log->bind_param("i", $row['id']);
        $log->execute();
        $log->close();

        echo json_encode(["status" => "OK", "message" => "Login berhasil"]);
    } else {
        echo json_encode(["status" => "FAILED", "message" => "Password salah"]);
    }

    } else {
        echo json_encode(["status" => "FAILED", "message" => "Username tidak ditemukan"]);
    }

$stmt->close();
?>