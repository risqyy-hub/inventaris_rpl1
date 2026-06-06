<?php

session_start();

if($_SESSION['role']!="admin"){
    header("location:../auth/login.php");
    exit;
}

include "../config/koneksi.php";

$data = mysqli_query(
$conn,
"SELECT

r.*,
u.nama,
b.nama_barang,
p.jumlah_pinjam

FROM pengembalian_request r

JOIN peminjaman p
ON r.id_pinjam=p.id_pinjam

JOIN user u
ON p.id_user=u.id_user

JOIN barang b
ON p.id_barang=b.id_barang

WHERE r.status='Menunggu'

ORDER BY r.id_request DESC"
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Konfirmasi Pengembalian</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<h2>🔄 Konfirmasi Pengembalian Barang</h2>

<a href="index.php" class="btn btn-secondary">
Dashboard
</a>

<hr>

<table class="table table-bordered table-striped">

<tr>

<th>ID Request</th>
<th>Nama User</th>
<th>Barang</th>
<th>Jumlah</th>
<th>Tanggal Request</th>
<th>Jam Request</th>
<th>Aksi</th>

</tr>

<?php while($row=mysqli_fetch_assoc($data)){ ?>

<tr>

<td><?= $row['id_request']; ?></td>

<td><?= $row['nama']; ?></td>

<td><?= $row['nama_barang']; ?></td>

<td><?= $row['jumlah_pinjam']; ?></td>

<td><?= $row['tanggal_request']; ?></td>

<td><?= $row['jam_request']; ?></td>

<td>

<a
href="setujui_pengembalian.php?id=<?= $row['id_request']; ?>"
class="btn btn-success btn-sm">

Setujui

</a>

<a
href="tolak_pengembalian.php?id=<?= $row['id_request']; ?>"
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