<?php

session_start();

if($_SESSION['role']!="user"){
    header("location:../auth/login.php");
}

include "../config/koneksi.php";

$id_barang = $_GET['id'];

$barang = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT *
FROM barang
WHERE id_barang='$id_barang'"
)
);

if(isset($_POST['pinjam'])){

$id_user = $_SESSION['id_user'];

$jumlah = $_POST['jumlah'];

mysqli_query(
$conn,
"CALL pinjam_barang(
$id_user,
$id_barang,
$jumlah
)"
);

echo "
<script>
alert('Barang berhasil dipinjam');
window.location='riwayat.php';
</script>
";

}

?>

<!DOCTYPE html>
<html>
<head>

<title>Pinjam Barang</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<h2>Pinjam Barang</h2>

<form method="POST">

<label>Nama Barang</label>

<input
type="text"
class="form-control"
value="<?= $barang['nama_barang']; ?>"
readonly>

<br>

<label>Jumlah Pinjam</label>

<input
type="number"
name="jumlah"
class="form-control"
min="1"
max="<?= $barang['jumlah']; ?>"
required>

<br>

<button
name="pinjam"
class="btn btn-success">

Pinjam Barang

</button>

</form>

</div>

</body>
</html>