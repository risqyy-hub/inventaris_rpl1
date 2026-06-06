<?php

session_start();

include "../config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_fetch_array(
mysqli_query(
$conn,
"SELECT *
FROM barang
WHERE id_barang='$id'"
)
);

if(isset($_POST['update'])){

mysqli_query(
$conn,
"UPDATE barang
SET

nama_barang='$_POST[nama_barang]',
jumlah='$_POST[jumlah]',
kondisi_barang='$_POST[kondisi_barang]'

WHERE id_barang='$id'"
);

header("Location: barang.php");

}

?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Barang</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<h2>Edit Barang</h2>

<form method="POST">

<label>Nama Barang</label>

<input
type="text"
name="nama_barang"
class="form-control"
value="<?= $data['nama_barang']; ?>">

<br>

<label>Jumlah</label>

<input
type="number"
name="jumlah"
class="form-control"
value="<?= $data['jumlah']; ?>">

<br>

<label>Kondisi</label>

<select
name="kondisi_barang"
class="form-control">

<option
value="baik"
<?= ($data['kondisi_barang']=="baik")?"selected":"";?>>

Baik

</option>

<option
value="rusak"
<?= ($data['kondisi_barang']=="rusak")?"selected":"";?>>

Rusak

</option>

</select>

<br>

<button
name="update"
class="btn btn-primary">

Update

</button>

</form>

</div>

</body>
</html>