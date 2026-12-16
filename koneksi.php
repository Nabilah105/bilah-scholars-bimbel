<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "sistem_bimbel_uas";
//sebagai syarat untuk masuk ke mysql

$conn = mysqli_connect($host, $user, $pass, $db);
//4 variable diatas untuk koneksi ke database

if (!$conn){
    die("Koneksi gagal: " . mysqli_connect_error());
    }
// buat ngecek koneksi ke database, kalau gagal akan muncul pesan error

function query($sql){ //biar ga nulis berulang-ulang, jadi bikin function aja
    global $conn; //biar bisa akses variable $conn di luar function
    $result = mysqli_query($conn, $sql); //mengantarkan perintah SQL ke database lewat jalur $conn
    $rows = []; //buat nampung data dari database
    while ($row = mysqli_fetch_assoc($result)){
        $rows[] = $row; //masukin data dari database ke array $rows
    }
    return $rows; //balikin data dari database yg udh rapih ke array $rows
}
?>