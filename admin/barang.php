<?php

session_start();

if($_SESSION['role']!="admin"){
    header("location:../auth/login.php");
}

include "../config/koneksi.php";

$cari = $_GET['cari'] ?? '';

$data = mysqli_query(
$conn,
"SELECT *
FROM barang
WHERE nama_barang
LIKE '%$cari%'
ORDER BY id_barang DESC"
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Data Barang</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<h2>Data Barang</h2>

<a href="index.php"
class="btn btn-secondary">
Dashboard
</a>

<a href="tambah_barang.php"
class="btn btn-success">
Tambah Barang
</a>

<hr>

<form method="GET">

<input
type="text"
name="cari"
class="form-control"
placeholder="Cari Barang">

</form>

<br>

<table class="table table-bordered table-striped">

<tr>

<th>ID</th>
<th>Nama Barang</th>
<th>Jumlah</th>
<th>Kondisi</th>
<th>Status</th>
<th>Aksi</th>

</tr>

<?php while($row=mysqli_fetch_array($data)){ ?>

<tr>

<td><?= $row['id_barang']; ?></td>

<td><?= $row['nama_barang']; ?></td>

<td><?= $row['jumlah']; ?></td>

<td><?= $row['kondisi_barang']; ?></td>

<td>

<?php

if($row['jumlah']>0){

echo "<span class='badge bg-success'>
Tersedia
</span>";

}else{

echo "<span class='badge bg-danger'>
Habis
</span>";

}

?>

</td>

<td>

<a
href="edit_barang.php?id=<?= $row['id_barang']; ?>"
class="btn btn-warning btn-sm">

Edit

</a>

<a
href="hapus_barang.php?id=<?= $row['id_barang']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin Hapus?')">

Hapus

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>