<?php

session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

include "../config/koneksi.php";

$data = mysqli_query($conn,"
SELECT
k.id_kembali,
u.nama,
b.nama_barang,
k.tanggal_kembali

FROM pengembalian k

JOIN peminjaman p
ON k.id_pinjam = p.id_pinjam

JOIN user u
ON p.id_user = u.id_user

JOIN barang b
ON p.id_barang = b.id_barang

ORDER BY k.id_kembali DESC
");

?>

<!DOCTYPE html>
<html>
<head>

<title>Data Pengembalian</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<h2>Data Pengembalian Barang</h2>

<a href="index.php" class="btn btn-secondary">
Dashboard
</a>

<hr>

<table class="table table-bordered table-striped">

<tr>
<th>ID</th>
<th>Nama User</th>
<th>Barang</th>
<th>Tanggal Kembali</th>
</tr>

<?php while($row=mysqli_fetch_assoc($data)){ ?>

<tr>

<td><?= $row['id_kembali']; ?></td>

<td><?= $row['nama']; ?></td>

<td><?= $row['nama_barang']; ?></td>

<td><?= $row['tanggal_kembali']; ?></td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>