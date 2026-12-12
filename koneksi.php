<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "sistem_bimbel_uas";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn){
    die("Koneksi gagal: " . mysqli_connect_error());
    }

function query($sql){
    global $conn;
    $result = mysqli_query($conn, $sql);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)){
        $rows[] = $row;
    }
    return $rows;
}
?>