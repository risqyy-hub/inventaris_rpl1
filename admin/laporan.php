<?php

session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

include "../config/koneksi.php";

$data = mysqli_query($conn,"
SELECT
p.id_pinjam,
u.nama,
b.nama_barang,
p.jumlah_pinjam,
p.tanggal_pinjam

FROM peminjaman p

JOIN user u
ON p.id_user=u.id_user

JOIN barang b
ON p.id_barang=b.id_barang

ORDER BY p.id_pinjam DESC
");

?>

<!DOCTYPE html>
<html>
<head>

<title>Laporan Peminjaman</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

@media print{

button,
a{
display:none;
}

}

</style>

</head>

<body>

<div class="container mt-4">

<h2 class="text-center">
LAPORAN PEMINJAMAN BARANG
</h2>

<hr>

<button
onclick="window.print()"
class="btn btn-primary">

Cetak Laporan

</button>

<a
href="index.php"
class="btn btn-secondary">

Kembali

</a>

<br><br>

<table class="table table-bordered">

<tr>

<th>No</th>
<th>Nama User</th>
<th>Nama Barang</th>
<th>Jumlah</th>
<th>Tanggal Pinjam</th>

</tr>

<?php
$no=1;
while($row=mysqli_fetch_assoc($data)){
?>

<tr>

<td><?= $no++; ?></td>

<td><?= $row['nama']; ?></td>

<td><?= $row['nama_barang']; ?></td>

<td><?= $row['jumlah_pinjam']; ?></td>

<td><?= $row['tanggal_pinjam']; ?></td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>