<?php
include "koneksi.php";
session_start();

$user_id = $_POST['user_id'];
$routine_time = $_POST['routine_time'];

if (!$user_id || !$routine_time) {
  echo "DATA_KOSONG";
  exit;
}

mysqli_query($conn, "DELETE FROM schedules 
WHERE user_id='$user_id' AND routine_time='$routine_time'");

echo "deleted";
?>
