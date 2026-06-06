<?php

include "../config/koneksi.php";

$id = $_GET['id'];

mysqli_query(
$conn,
"UPDATE pengembalian_request
SET status='Ditolak'
WHERE id_request='$id'"
);

header("Location: konfirmasi_pengembalian.php");
exit;