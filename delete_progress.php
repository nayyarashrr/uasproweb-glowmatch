<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['user_id'])) {
    echo "not_logged_in";
    exit;
}

$id = $_POST['id'];

$sql = "DELETE FROM progress WHERE id = '$id'";

if (mysqli_query($conn, $sql)) {
    echo "deleted";
} else {
    echo "error";
}
?>
