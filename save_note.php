<?php
include "koneksi.php";
session_start();

$user_id = $_SESSION['user_id'];   // dari SESSION login
$routine_time = $_POST['routine_time'];
$note = $_POST['note'];

$cek = mysqli_query($conn, "SELECT * FROM schedules 
WHERE user_id='$user_id' AND routine_time='$routine_time'");

if (mysqli_num_rows($cek) > 0) {
    mysqli_query($conn, "UPDATE schedules 
        SET note='$note' 
        WHERE user_id='$user_id' AND routine_time='$routine_time'");
    echo "updated";
} else {
    mysqli_query($conn, "INSERT INTO schedules (user_id, routine_time, note)
        VALUES ('$user_id', '$routine_time', '$note')");
    echo "saved";
}
?>
