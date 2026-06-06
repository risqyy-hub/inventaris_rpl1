<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

include "../config/koneksi.php";

$total_barang = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT COUNT(*) as total FROM barang")
);

$total_user = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT COUNT(*) as total FROM user WHERE role='user'")
);

$total_pinjam = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT COUNT(*) as total FROM peminjaman")
);
?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard Admin</title>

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

<span class="text-white me-3">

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

📊 Dashboard Administrator

</h2>

<p class="text-muted mb-0">

Selamat datang,
<b><?= $_SESSION['nama']; ?></b>

di Sistem Inventaris Barang Sekolah.

</p>

</div>

</div>

<div class="row mt-4">

<div class="col-md-4 mb-3">

<div class="card shadow border-0 text-white bg-primary">

<div class="card-body text-center">

<h5>Total Barang</h5>

<h1 class="fw-bold">
<?= $total_barang['total']; ?>
</h1>

</div>

</div>

</div>

<div class="col-md-4 mb-3">

<div class="card shadow border-0 text-white bg-success">

<div class="card-body text-center">

<h5>Total User</h5>

<h1 class="fw-bold">
<?= $total_user['total']; ?>
</h1>

</div>

</div>

</div>

<div class="col-md-4 mb-3">

<div class="card shadow border-0 text-white bg-danger">

<div class="card-body text-center">

<h5>Total Peminjaman</h5>

<h1 class="fw-bold">
<?= $total_pinjam['total']; ?>
</h1>

</div>

</div>

</div>

</div>

<div class="card shadow border-0 rounded-4 mt-4 dashboard-watermark">

<div class="card-body">

<h4 class="fw-bold mb-4">

⚙️ Menu Administrator

</h4>
<div class="row g-4">

<div class="col-md-4">
<div class="card menu-card shadow-sm">
<div class="card-body text-center">

<h1>📦</h1>
<h5>Kelola Barang</h5>

<a href="barang.php" class="btn btn-primary w-100">
Buka
</a>

</div>
</div>
</div>

<div class="col-md-4">
<div class="card menu-card shadow-sm">
<div class="card-body text-center">

<h1>📋</h1>
<h5>Data Peminjaman</h5>

<a href="peminjaman.php" class="btn btn-success w-100">
Buka
</a>

</div>
</div>
</div>

<div class="col-md-4">
<div class="card menu-card shadow-sm">
<div class="card-body text-center">

<h1>🔄</h1>
<h5>Data Pengembalian</h5>

<a href="pengembalian.php" class="btn btn-warning w-100">
Buka
</a>

</div>
</div>
</div>

<div class="col-md-4">
<div class="card menu-card shadow-sm">
<div class="card-body text-center">

<h1>✅</h1>
<h5>Konfirmasi Peminjaman</h5>

<a href="konfirmasi_pinjam.php" class="btn btn-info w-100">
Buka
</a>

</div>
</div>
</div>

<div class="col-md-4">
<div class="card menu-card shadow-sm">
<div class="card-body text-center">

<h1>✔️</h1>
<h5>Konfirmasi Pengembalian</h5>

<a href="konfirmasi_pengembalian.php" class="btn btn-secondary w-100">
Buka
</a>

</div>
</div>
</div>

<div class="col-md-4">
<div class="card menu-card shadow-sm">
<div class="card-body text-center">

<h1>📊</h1>
<h5>Laporan</h5>

<a href="laporan.php" class="btn btn-dark w-100">
Buka
</a>

</div>
</div>
</div>

</div>

<div class="card shadow border-0 rounded-4 mt-4 dashboard-watermark">

<div class="card-body">

<h5 class="fw-bold">

ℹ️ Informasi Sistem

</h5>

<hr>

<ul>

<li>Kelola data inventaris barang sekolah.</li>

<li>Mengatur peminjaman dan pengembalian barang.</li>

<li>Monitoring stok barang secara realtime.</li>

<li>Mencetak laporan peminjaman.</li>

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