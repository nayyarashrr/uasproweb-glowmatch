<?php
session_start();
include "koneksi.php";

$fav_id = $_POST['fav_id'];

mysqli_query($conn, "DELETE FROM favorites WHERE id = $fav_id");

header("Location: favorit.php");
exit;
?>
