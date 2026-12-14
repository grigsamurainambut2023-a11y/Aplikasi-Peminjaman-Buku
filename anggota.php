<?php
require_once "auth.php";
require_once "koneksi.php";

if (isset($_POST['simpan'])) {
    $nama = trim($_POST['nama']);
    $nim = trim($_POST['nim']);
    $alamat = trim($_POST['alamat']);
    $no_hp = trim($_POST['no_hp']);

    $stmt = mysqli_prepare($conn,
        "INSERT INTO anggota (nama, nim, alamat, no_hp)
         VALUES (?, ?, ?, ?)"
    );
    mysqli_stmt_bind_param($stmt, "ssss", $nama, $nim, $alamat, $no_hp);
    mysqli_stmt_execute($stmt);

    header("Location: anggota.php");
    exit;
}

if (isset($_POST['update'])) {
    $id = (int) $_POST['id_anggota'];
    $nama = trim($_POST['nama']);
    $nim = trim($_POST['nim']);
    $alamat = trim($_POST['alamat']);
    $no_hp = trim($_POST['no_hp']);

    $stmt = mysqli_prepare($conn,
        "UPDATE anggota SET nama=?, nim=?, alamat=?, no_hp=?
         WHERE id_anggota=?"
    );
    mysqli_stmt_bind_param($stmt, "ssssi",
        $nama, $nim, $alamat, $no_hp, $id
    );
    mysqli_stmt_execute($stmt);

    header("Location: anggota.php");
    exit;
}

if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    $stmt = mysqli_prepare($conn,
        "DELETE FROM anggota WHERE id_anggota=?
         AND id_anggota NOT IN (SELECT id_anggota FROM peminjaman)"
    );
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    header("Location: anggota.php");
    exit;
}

$edit = null;
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $result = mysqli_query($conn,
        "SELECT * FROM anggota WHERE id_anggota=$id"
    );
    $edit = mysqli_fetch_assoc($result);
}

$data = mysqli_query($conn, "SELECT * FROM anggota ORDER BY id_anggota DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Anggota</title>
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
    <h1>Data Anggota</h1>

    <div class="form-box">
        <h3><?= $edit ? "Edit Anggota" : "Tambah Anggota" ?></h3>

        <form method="POST">
            <?php if ($edit): ?>
                <input type="hidden" name="id_anggota"
                       value="<?= $edit['id_anggota'] ?>">
            <?php endif; ?>

            <label>Nama Anggota</label>
            <input type="text" name="nama"
                   value="<?= htmlspecialchars($edit['nama'] ?? '') ?>" required>

            <label>NIM</label>
            <input type="text" name="nim"
                   value="<?= htmlspecialchars($edit['nim'] ?? '') ?>" required>

            <label>Alamat</label>
            <textarea name="alamat"><?= htmlspecialchars($edit['alamat'] ?? '') ?></textarea>

            <label>Nomor HP</label>
            <input type="text" name="no_hp"
                   value="<?= htmlspecialchars($edit['no_hp'] ?? '') ?>">

            <button type="submit" name="<?= $edit ? 'update' : 'simpan' ?>">
                <?= $edit ? "Update Anggota" : "Simpan Anggota" ?>
            </button>

            <?php if ($edit): ?>
                <a class="btn-secondary" href="anggota.php">Batal</a>
            <?php endif; ?>
        </form>
    </div>

    <h3>Daftar Anggota</h3>
    <div class="table-wrap">
    <table>
        <tr>
            <th>No.</th>
            <th>Nama</th>
            <th>NIM</th>
            <th>Alamat</th>
            <th>No. HP</th>
            <th>Aksi</th>
        </tr>

        <?php $no = 1; while ($row = mysqli_fetch_assoc($data)): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td><?= htmlspecialchars($row['nim']) ?></td>
            <td><?= htmlspecialchars($row['alamat'] ?? '') ?></td>
            <td><?= htmlspecialchars($row['no_hp'] ?? '') ?></td>
            <td>
                <a href="anggota.php?edit=<?= $row['id_anggota'] ?>">Edit</a>
                |
                <a href="anggota.php?hapus=<?= $row['id_anggota'] ?>"
                   onclick="return confirm('Hapus anggota ini?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    </div>
</div>

</body>
</html>
