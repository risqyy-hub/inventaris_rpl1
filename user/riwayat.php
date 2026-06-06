<?php

session_start();

if($_SESSION['role']!="user"){
    header("location:../auth/login.php");
    exit;
}

include "../config/koneksi.php";

$id_user = $_SESSION['id_user'];

if(isset($_GET['kembali'])){

$id_pinjam = $_GET['kembali'];

$cek_request = mysqli_num_rows(

mysqli_query(
$conn,
"SELECT *
FROM pengembalian_request
WHERE id_pinjam='$id_pinjam'
AND status='Menunggu'"
)

);

if($cek_request==0){

mysqli_query(
$conn,
"INSERT INTO pengembalian_request(

id_pinjam,
tanggal_request,
jam_request

)

VALUES(

'$id_pinjam',
CURDATE(),
CURTIME()

)"
);

}

echo "
<script>
alert('Permintaan pengembalian dikirim ke admin');
window.location='riwayat.php';
</script>
";

}

$data = mysqli_query(
$conn,
"SELECT
p.*,
b.nama_barang

FROM peminjaman p

JOIN barang b
ON p.id_barang=b.id_barang

WHERE p.id_user='$id_user'

ORDER BY p.id_pinjam DESC"
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Riwayat Peminjaman</title>

<meta charset="utf-8">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<div class="container mt-4">

<div class="card shadow-lg border-0 rounded-4">

<div class="card-body">

<h2 class="fw-bold text-primary">

📋 Riwayat Peminjaman

</h2>

<a href="index.php"
class="btn btn-secondary mb-3">

← Dashboard

</a>

<div class="table-responsive">

<table class="table table-bordered table-hover">

<thead class="table-primary">

<tr>

<th>ID</th>
<th>Barang</th>
<th>Jumlah</th>
<th>Tanggal Pinjam</th>
<th>Jam Pinjam</th>
<th>Status Barang</th>
<th>Persetujuan Admin</th>
<th>Tanggal Kembali</th>
<th>Jam Kembali</th>
<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($data)){ ?>

<tr>

<td><?= $row['id_pinjam']; ?></td>

<td><?= $row['nama_barang']; ?></td>

<td><?= $row['jumlah_pinjam']; ?></td>

<td>
<?= date('d/m/Y', strtotime($row['tanggal_pinjam'])); ?>
</td>

<td>
<?= $row['jam_pinjam']; ?>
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
<?= $row['tanggal_kembali'] ? date('d/m/Y', strtotime($row['tanggal_kembali'])) : '-'; ?>
</td>

<td>
<?= $row['jam_kembali'] ? $row['jam_kembali'] : '-'; ?>
</td>

<td>

<?php

$request = mysqli_fetch_assoc(

mysqli_query(
$conn,
"SELECT *
FROM pengembalian_request
WHERE id_pinjam=".$row['id_pinjam']."
ORDER BY id_request DESC
LIMIT 1"
)

);

if(
$row['status_pinjam']=="Dipinjam"
&&
$row['status_admin']=="Disetujui"
){

    if(!$request){

?>

<a
href="?kembali=<?= $row['id_pinjam']; ?>"
class="btn btn-warning btn-sm"
onclick="return confirm('Ajukan pengembalian barang ini?')">

Ajukan Pengembalian

</a>

<?php

    }elseif($request['status']=="Menunggu"){

?>

<span class="badge bg-warning text-dark">

Menunggu Konfirmasi

</span>

<?php

    }elseif($request['status']=="Disetujui"){

?>

<span class="badge bg-success">

Sudah Dikembalikan

</span>

<?php

    }elseif($request['status']=="Ditolak"){

?>

<a
href="?kembali=<?= $row['id_pinjam']; ?>"
class="btn btn-danger btn-sm">

Ajukan Ulang

</a>

<?php

    }

}elseif($row['status_admin']=="Menunggu"){

?>

<span class="badge bg-secondary">

Menunggu Persetujuan Pinjam

</span>

<?php

}elseif($row['status_admin']=="Ditolak"){

?>

<span class="badge bg-danger">

Peminjaman Ditolak

</span>

<?php

}else{

?>

<span class="badge bg-success">

Selesai

</span>

<?php

}

?>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</div>

</body>
</html>