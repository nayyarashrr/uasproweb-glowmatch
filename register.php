<?php
header('Content-Type: application/json; charset=utf-8');
include "koneksi.php";

// BACA POST DATA
$username = isset($_POST['username']) ? trim($_POST['username']) : null;
$password = isset($_POST['password']) ? $_POST['password'] : null;

if (!$username || !$password) {
    echo json_encode(['status' => 'NO_POST', 'message' => 'Field kurang lengkap']);
    exit;
}

// VALIDASI SEDERHANA
if (strlen($username) < 3) {
    echo json_encode(['status' => 'INVALID', 'message' => 'Username minimal 3 karakter']);
    exit;
}

if (strlen($password) < 4) {
    echo json_encode(['status' => 'INVALID', 'message' => 'Password minimal 4 karakter']);
    exit;
}

// CEK USERNAME SUDAH ADA
$cek = $conn->prepare("SELECT id FROM users WHERE username = ?");
$cek->bind_param("s", $username);
$cek->execute();
$cek->store_result();

if ($cek->num_rows > 0) {
    echo json_encode(['status' => 'EXISTS', 'message' => 'Username sudah terdaftar']);
    $cek->close();
    exit;
}
$cek->close();

// HASH PASSWORD BIAR AMAN
$hashed = password_hash($password, PASSWORD_DEFAULT);

// INSERT KE USERS
$insert = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
$insert->bind_param("ss", $username, $hashed);

if ($insert->execute()) {

    // --- SIMPAN LOG REGISTER ---
    $user_id = $insert->insert_id;

    $log = $conn->prepare("INSERT INTO register_logs (user_id) VALUES (?)");
    $log->bind_param("i", $user_id);
    $log->execute();
    $log->close();

    echo json_encode(['status' => 'OK', 'message' => 'Registrasi berhasil']);

} else {
    echo json_encode([
        'status' => 'ERROR',
        'message' => 'Gagal menyimpan data: ' . $conn->error
    ]);
}

$insert->close();
?>
