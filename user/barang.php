<?php

session_start();

if($_SESSION['role']!="user"){
    header("location:../auth/login.php");
}

include "../config/koneksi.php";

$data = mysqli_query(
$conn,
"SELECT *
FROM barang
ORDER BY nama_barang ASC"
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Daftar Barang</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<h2>Daftar Barang</h2>

<a href="index.php"
class="btn btn-secondary">
Dashboard
</a>

<hr>

<table class="table table-bordered">

<tr>

<th>ID</th>
<th>Nama Barang</th>
<th>Jumlah</th>
<th>Kondisi</th>
<th>Status</th>
<th>Aksi</th>

</tr>

<?php while($row=mysqli_fetch_assoc($data)){ ?>

<tr>

<td><?= $row['id_barang']; ?></td>

<td><?= $row['nama_barang']; ?></td>

<td><?= $row['jumlah']; ?></td>

<td><?= $row['kondisi_barang']; ?></td>

<td>

<?php

if($row['jumlah'] > 0){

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

<?php if($row['jumlah'] > 0){ ?>

<a
href="pinjam.php?id=<?= $row['id_barang']; ?>"
class="btn btn-primary btn-sm">

Pinjam

</a>

<?php } ?>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>