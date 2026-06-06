<?php

session_start();

include "../config/koneksi.php";

if(isset($_POST['simpan'])){

    $nama_file = $_FILES['foto']['name'];
    $tmp_file  = $_FILES['foto']['tmp_name'];

    move_uploaded_file(
        $tmp_file,
        "../uploads/".$nama_file
    );

    mysqli_query(
    $conn,
    "INSERT INTO barang(
        nama_barang,
        jumlah,
        kondisi_barang,
        foto
    )

    VALUES(
        '$_POST[nama_barang]',
        '$_POST[jumlah]',
        '$_POST[kondisi_barang]',
        '$nama_file'
    )"
    );

    header("Location: barang.php");

}

?>
<!DOCTYPE html>
<html>
<head>

<title>Tambah Barang</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<h2>Tambah Barang</h2>

<form method="POST" enctype="multipart/form-data">

<label>Nama Barang</label>
<input type="text" name="nama_barang" class="form-control">

<br>

<label>Jumlah</label>
<input type="number" name="jumlah" class="form-control">

<br>

<label>Kondisi</label>
<select name="kondisi_barang" class="form-control">
    <option value="baik">Baik</option>
    <option value="rusak">Rusak</option>
</select>

<br>

<label>Foto Barang</label>
<input type="file" name="foto" class="form-control" required>

<br>

<button name="simpan" class="btn btn-success">
    Simpan
</button>

<br>

<button
name="simpan"
class="btn btn-success">

Simpan

</button>

</form>

</div>

</body>
</html>