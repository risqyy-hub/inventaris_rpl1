<?php

include "../config/koneksi.php";

$id = $_GET['id'];

mysqli_query(
$conn,
"UPDATE peminjaman
SET status_admin='Ditolak'
WHERE id_pinjam='$id'"
);

header("Location: konfirmasi_pinjam.php");