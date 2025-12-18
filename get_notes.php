<?php
include "koneksi.php";
session_start();

$user_id = $_SESSION['user_id'];

$data = [];
$q = mysqli_query($conn, "SELECT * FROM schedules WHERE user_id='$user_id'");

while ($row = mysqli_fetch_assoc($q)) {
    $data[] = $row;
}

echo json_encode($data);
?>

