<?php
$host = "localhost";
$user = "sfoxnege_glowmatch";
$pass = "glowmatchsukses";
$db   = "sfoxnege_glowmatch";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
