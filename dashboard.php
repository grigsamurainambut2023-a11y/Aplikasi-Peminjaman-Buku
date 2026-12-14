<?php
require_once "auth.php";
require_once "koneksi.php";

$total_buku = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM buku")
)['total'];

$total_anggota = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM anggota")
)['total'];

$total_pinjam = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM peminjaman WHERE status='Dipinjam'")
)['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Perpustakaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <h2>Perpustakaan</h2>
    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="buku.php">Data Buku</a>
        <a href="anggota.php">Data Anggota</a>
        <a href="peminjaman.php">Peminjaman</a>
        <a href="penggembalian.php">Penggembalian</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <h1>Dashboard Admin</h1>
    <p>Selamat datang, <?= htmlspecialchars($_SESSION['admin']) ?>!</p>

    <div class="cards">
        <div class="card">
            <h3>Total Buku</h3>
            <h2><?= $total_buku ?></h2>
        </div>

        <div class="card">
            <h3>Total Anggota</h3>
            <h2><?= $total_anggota ?></h2>
        </div>

        <div class="card">
            <h3>Sedang Dipinjam</h3>
            <h2><?= $total_pinjam ?></h2>
        </div>
    </div>
</div>

</body>
</html>
