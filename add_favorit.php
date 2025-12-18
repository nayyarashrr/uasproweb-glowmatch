<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['user_id'])) {
  echo "not_login";
  exit;
}

$user_id = $_SESSION['user_id'];
$product_id = $_POST['product_id'];

if (!$product_id) {
  echo "no_id";
  exit;
}

// CEK APAKAH SUDAH ADA DI FAVORIT
$cek = mysqli_query($conn, "SELECT * FROM favorites WHERE user_id='$user_id' AND product_id='$product_id'");
if (mysqli_num_rows($cek) > 0) {
  echo "exists";
  exit;
}

// INSERT FAVORIT
$query = "INSERT INTO favorites (user_id, product_id) VALUES ('$user_id', '$product_id')";
if (!mysqli_query($conn, $query)) {
    echo "Error SQL: " . mysqli_error($conn);
    exit;
}

echo "ok";
?>
