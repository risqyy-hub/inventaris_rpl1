<?php

include "../config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_fetch_assoc(

mysqli_query(
$conn,
"SELECT *

FROM pengembalian_request r

JOIN peminjaman p
ON r.id_pinjam=p.id_pinjam

WHERE r.id_request='$id'"
)

);

mysqli_query(
$conn,
"UPDATE pengembalian_request
SET status='Disetujui'
WHERE id_request='$id'"
);

mysqli_query(
$conn,
"UPDATE peminjaman
SET
status_pinjam='Dikembalikan',
tanggal_kembali=CURDATE(),
jam_kembali=CURTIME()
WHERE id_pinjam=".$data['id_pinjam']
);

mysqli_query(
$conn,
"UPDATE barang
SET jumlah = jumlah + ".$data['jumlah_pinjam']."
WHERE id_barang=".$data['id_barang']
);

header("Location: konfirmasi_pengembalian.php");
exit;