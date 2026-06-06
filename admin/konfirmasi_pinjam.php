<?php

session_start();

if($_SESSION['role']!="admin"){
    header("location:../auth/login.php");
}

include "../config/koneksi.php";

$data = mysqli_query(
$conn,
"SELECT
p.*,
u.nama,
b.nama_barang

FROM peminjaman p

JOIN user u
ON p.id_user=u.id_user

JOIN barang b
ON p.id_barang=b.id_barang

WHERE p.status_admin='Menunggu'

ORDER BY p.id_pinjam DESC"
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Konfirmasi Peminjaman</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<h2>Konfirmasi Peminjaman</h2>

<a href="index.php" class="btn btn-secondary">
Dashboard
</a>

<hr>

<table class="table table-bordered">

<tr>

<th>ID</th>
<th>Nama User</th>
<th>Nama Barang</th>
<th>Jumlah</th>
<th>Aksi</th>

</tr>

<?php while($row=mysqli_fetch_assoc($data)){ ?>

<tr>

<td><?= $row['id_pinjam']; ?></td>

<td>
<?= $row['nama']; ?>
</td>

<td>
<?= $row['nama_barang']; ?>
</td>

<td>
<?= $row['jumlah_pinjam']; ?>
</td>

<td>

<a
href="setujui_pinjam.php?id=<?= $row['id_pinjam']; ?>"
class="btn btn-success btn-sm">

Setujui

</a>

<a
href="tolak_pinjam.php?id=<?= $row['id_pinjam']; ?>"
class="btn btn-danger btn-sm">

Tolak

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>