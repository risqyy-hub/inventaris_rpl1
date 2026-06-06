
<?php

session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'user'){
    header("Location: ../auth/login.php");
    exit;
}

include "../config/koneksi.php";

$id_user = $_SESSION['id_user'];

$total_pinjam = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) as total
        FROM peminjaman
        WHERE id_user='$id_user'"
    )
);

$total_belum = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) as total
        FROM peminjaman
        WHERE id_user='$id_user'
        AND status_pinjam='Dipinjam'"
    )
);

$total_kembali = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) as total
        FROM peminjaman
        WHERE id_user='$id_user'
        AND status_pinjam='Dikembalikan'"
    )
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard User</title>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark shadow">

<div class="container">

<a class="navbar-brand fw-bold" href="#">

<img
src="../assets/img/logo_sterida.png"
width="45"
height="45"
class="me-2">

INVENTARIS SEKOLAH

</a>

<div>

<span class="text-white me-3 fw-semibold">

👤 <?= $_SESSION['nama']; ?>

</span>

<a href="../auth/logout.php"
class="btn btn-light">

Logout

</a>

</div>

</div>

</nav>

<div class="container mt-4">

<div class="card shadow-lg border-0 rounded-4 dashboard-watermark">

<div class="card-body p-4">

<h2 class="fw-bold text-primary">

👋 Selamat Datang,
<?= $_SESSION['nama']; ?>

</h2>

<p class="text-muted mb-0">

Gunakan sistem inventaris untuk melakukan peminjaman
dan pengembalian barang sekolah.

</p>

</div>

</div>

<div class="row mt-4">

<div class="col-md-4 mb-3">

<div class="card border-0 bg-primary text-white shadow">

<div class="card-body text-center">

<h5>Total Peminjaman</h5>

<h1 class="fw-bold">
<?= $total_pinjam['total']; ?>
</h1>

</div>

</div>

</div>

<div class="col-md-4 mb-3">

<div class="card border-0 bg-warning text-dark shadow">

<div class="card-body text-center">

<h5>Belum Dikembalikan</h5>

<h1 class="fw-bold">
<?= $total_belum['total']; ?>
</h1>

</div>

</div>

</div>

<div class="col-md-4 mb-3">

<div class="card border-0 bg-success text-white shadow">

<div class="card-body text-center">

<h5>Sudah Dikembalikan</h5>

<h1 class="fw-bold">
<?= $total_kembali['total']; ?>
</h1>

</div>

</div>

</div>

</div>

<div class="card shadow border-0 rounded-4 mt-4 dashboard-watermark">

<div class="card-body">

<h4 class="fw-bold mb-4">

🎯 Menu Pengguna

</h4>

<div class="row">

<div class="col-md-6 mb-3">

<div class="card shadow-sm border-0 h-100">

<div class="card-body text-center">

<div style="font-size:60px;">
📦
</div>

<h4 class="fw-bold">

Daftar Barang

</h4>

<p class="text-muted">

Melihat seluruh inventaris yang tersedia.

</p>

<a
href="barang.php"
class="btn btn-primary btn-lg">

Lihat Barang

</a>

</div>

</div>

</div>

<div class="col-md-6 mb-3">

<div class="card shadow-sm border-0 h-100">

<div class="card-body text-center">

<div style="font-size:60px;">
📋
</div>

<h4 class="fw-bold">

Riwayat Peminjaman

</h4>

<p class="text-muted">

Melihat riwayat dan melakukan pengembalian barang.

</p>

<a
href="riwayat.php"
class="btn btn-success btn-lg">

Buka Riwayat

</a>

</div>

</div>

</div>

</div>

</div>

</div>

<div class="card shadow border-0 rounded-4 mt-4 dashboard-watermark">

<div class="card-body">

<h5 class="fw-bold">

ℹ️ Informasi Pengguna

</h5>

<hr>

<ul>

<li>Pinjam barang sesuai stok yang tersedia.</li>

<li>Lakukan pengembalian setelah selesai menggunakan barang.</li>

<li>Pantau status peminjaman melalui menu riwayat.</li>

<li>Semua transaksi tercatat otomatis oleh sistem.</li>

</ul>

</div>

</div>

<footer class="text-center text-white mt-4 mb-3">

<hr class="text-white">

<p>

© 2026 Sistem Inventaris Barang Sekolah
<br>
XI RPL 1

</p>

</footer>

</div>

</body>
</html>
```
