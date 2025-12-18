<?php
include "koneksi.php";

$username = $_GET['username'];

$query = "SELECT * FROM jadwal WHERE username='$username'";
$result = mysqli_query($conn, $query);

$data = [];

while($row = mysqli_fetch_assoc($result)){
    $data[] = $row;
}

echo json_encode($data);
?>
