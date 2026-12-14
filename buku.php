<?php
require_once "auth.php";
require_once "koneksi.php";

if (isset($_POST['simpan'])) {
    $judul = trim($_POST['judul']);
    $penulis = trim($_POST['penulis']);
    $penerbit = trim($_POST['penerbit']);
    $tahun = (int) $_POST['tahun_terbit'];
    $stok = (int) $_POST['stok'];

    $stmt = mysqli_prepare($conn,
        "INSERT INTO buku (judul, penulis, penerbit, tahun_terbit, stok)
         VALUES (?, ?, ?, ?, ?)"
    );
    mysqli_stmt_bind_param($stmt, "sssii",
        $judul, $penulis, $penerbit, $tahun, $stok
    );
    mysqli_stmt_execute($stmt);

    header("Location: buku.php");
    exit;
}

if (isset($_POST['update'])) {
    $id = (int) $_POST['id_buku'];
    $judul = trim($_POST['judul']);
    $penulis = trim($_POST['penulis']);
    $penerbit = trim($_POST['penerbit']);
    $tahun = (int) $_POST['tahun_terbit'];
    $stok = (int) $_POST['stok'];

    $stmt = mysqli_prepare($conn,
        "UPDATE buku SET judul=?, penulis=?, penerbit=?,
         tahun_terbit=?, stok=? WHERE id_buku=?"
    );
    mysqli_stmt_bind_param($stmt, "sssiii",
        $judul, $penulis, $penerbit, $tahun, $stok, $id
    );
    mysqli_stmt_execute($stmt);

    header("Location: buku.php");
    exit;
}

if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    $stmt = mysqli_prepare($conn,
        "DELETE FROM buku WHERE id_buku=? 
         AND id_buku NOT IN (SELECT id_buku FROM peminjaman)"
    );
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    header("Location: buku.php");
    exit;
}

$edit = null;
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $result = mysqli_query($conn,
        "SELECT * FROM buku WHERE id_buku=$id"
    );
    $edit = mysqli_fetch_assoc($result);
}

$data = mysqli_query($conn, "SELECT * FROM buku ORDER BY id_buku DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Buku</title>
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
        <a href="penggembalian.php">Pengembalian</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <h1>Data Buku</h1>

    <div class="form-box">
        <h3><?= $edit ? "Edit Buku" : "Tambah Buku" ?></h3>

        <form method="POST">
            <?php if ($edit): ?>
                <input type="hidden" name="id_buku"
                       value="<?= $edit['id_buku'] ?>">
            <?php endif; ?>

            <label>Judul Buku</label>
            <input type="text" name="judul"
                   value="<?= htmlspecialchars($edit['judul'] ?? '') ?>" required>

            <label>Penulis</label>
            <input type="text" name="penulis"
                   value="<?= htmlspecialchars($edit['penulis'] ?? '') ?>" required>

            <label>Penerbit</label>
            <input type="text" name="penerbit"
                   value="<?= htmlspecialchars($edit['penerbit'] ?? '') ?>" required>

            <label>Tahun Terbit</label>
            <input type="number" name="tahun_terbit" min="1901" max="2155"
                   value="<?= htmlspecialchars($edit['tahun_terbit'] ?? '') ?>" required>

            <label>Stok</label>
            <input type="number" name="stok" min="0"
                   value="<?= htmlspecialchars($edit['stok'] ?? '0') ?>" required>

            <button type="submit" name="<?= $edit ? 'update' : 'simpan' ?>">
                <?= $edit ? "Update Buku" : "Simpan Buku" ?>
            </button>

            <?php if ($edit): ?>
                <a class="btn-secondary" href="buku.php">Batal</a>
            <?php endif; ?>
        </form>
    </div>

    <h3>Daftar Buku</h3>
    <div class="table-wrap">
    <table>
        <tr>
            <th>No.</th>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Penerbit</th>
            <th>Tahun</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        <?php $no = 1; while ($row = mysqli_fetch_assoc($data)): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['judul']) ?></td>
            <td><?= htmlspecialchars($row['penulis']) ?></td>
            <td><?= htmlspecialchars($row['penerbit']) ?></td>
            <td><?= $row['tahun_terbit'] ?></td>
            <td><?= $row['stok'] ?></td>
            <td>
                <a href="buku.php?edit=<?= $row['id_buku'] ?>">Edit</a>
                |
                <a href="buku.php?hapus=<?= $row['id_buku'] ?>"
                   onclick="return confirm('Hapus buku ini?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    </div>
</div>

</body>
</html>
