<?php

include "../config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT *
FROM peminjaman
WHERE id_pinjam='$id'"
)
);

mysqli_query(
$conn,
"UPDATE peminjaman
SET status_admin='Disetujui'
WHERE id_pinjam='$id'"
);

mysqli_query(
$conn,
"UPDATE barang
SET jumlah = jumlah - ".$data['jumlah_pinjam']."
WHERE id_barang=".$data['id_barang']
);

header("Location: konfirmasi_pinjam.php");