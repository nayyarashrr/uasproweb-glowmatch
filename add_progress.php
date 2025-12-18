<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['user_id'])) {
    echo "not_logged_in";
    exit;
}

$user_id = $_SESSION['user_id'];
$date = $_POST['date'];
$condition = $_POST['condition'];
$note = $_POST['note'];

$sql = "INSERT INTO progress (user_id, progress_date, skin_condition, note)
        VALUES ('$user_id', '$date', '$condition', '$note')";

if (mysqli_query($conn, $sql)) {
    echo "success";
} else {
    echo "error";
}
?>
