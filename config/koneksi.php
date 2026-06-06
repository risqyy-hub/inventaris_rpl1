<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "inventaris_rpl1";

$conn = mysqli_connect(
    $host,
    $user,
    $pass,
    $db
);

if(!$conn){
    die("Koneksi Database Gagal");
}

?>