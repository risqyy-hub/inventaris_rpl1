<?php

session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

include "../config/koneksi.php";

$$data = mysqli_query($conn,"
SELECT
p.id_pinjam,
u.nama,
b.nama_barang,
p.jumlah_pinjam,
p.tanggal_pinjam,
p.jam_pinjam,
p.status_admin,
p.status_pinjam

FROM peminjaman p

JOIN user u
ON p.id_user = u.id_user

JOIN barang b
ON p.id_barang = b.id_barang

ORDER BY p.id_pinjam DESC
");

?>

<!DOCTYPE html>
<html>
<head>

<title>Data Peminjaman</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<h2>Data Peminjaman Barang</h2>

<a href="index.php" class="btn btn-secondary">
Dashboard
</a>

<a href="laporan.php" class="btn btn-success">
Laporan
</a>

<hr>

<table class="table table-bordered table-striped">

<tr>
<th>ID</th>
<th>Nama Peminjam</th>
<th>Barang</th>
<th>Jumlah</th>
<th>Tanggal Pinjam</th>
<th>Jam Pinjam</th>
<th>Status Admin</th>
<th>Status Barang</th>
</tr>

<?php while($row=mysqli_fetch_assoc($data)){ ?>

<tr>

<td><?= $row['id_pinjam']; ?></td>

<td><?= $row['nama']; ?></td>

<td><?= $row['nama_barang']; ?></td>

<td><?= $row['jumlah_pinjam']; ?></td>

<td><?= date('d/m/Y', strtotime($row['tanggal_pinjam'])); ?></td>

<td><?= $row['jam_pinjam']; ?></td>

<td>

<?php
if($row['status_admin']=="Menunggu"){
?>
<span class="badge bg-warning text-dark">
Menunggu
</span>
<?php
}elseif($row['status_admin']=="Disetujui"){
?>
<span class="badge bg-success">
Disetujui
</span>
<?php
}else{
?>
<span class="badge bg-danger">
Ditolak
</span>
<?php } ?>

</td>

<td>

<?php
if($row['status_pinjam']=="Dipinjam"){
?>
<span class="badge bg-primary">
Dipinjam
</span>
<?php
}else{
?>
<span class="badge bg-success">
Dikembalikan
</span>
<?php } ?>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>