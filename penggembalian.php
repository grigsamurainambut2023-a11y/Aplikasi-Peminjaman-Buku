<?php
require_once "auth.php";
require_once "koneksi.php";

if (isset($_POST['kembalikan'])) {
    $id_pinjam = (int) $_POST['id_pinjam'];

    mysqli_begin_transaction($conn);

    try {
        $stmt = mysqli_prepare($conn,
            "SELECT id_buku FROM peminjaman
             WHERE id_pinjam = ? AND status = 'Dipinjam'
             FOR UPDATE"
        );
        mysqli_stmt_bind_param($stmt, "i", $id_pinjam);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $pinjam = mysqli_fetch_assoc($result);

        if (!$pinjam) {
            throw new Exception("Transaksi tidak ditemukan atau sudah dikembalikan.");
        }

        $id_buku = (int) $pinjam['id_buku'];

        $stmt = mysqli_prepare($conn,
            "UPDATE peminjaman SET status = 'Dikembalikan'
             WHERE id_pinjam = ? AND status = 'Dipinjam'"
        );
        mysqli_stmt_bind_param($stmt, "i", $id_pinjam);
        mysqli_stmt_execute($stmt);

        if (mysqli_stmt_affected_rows($stmt) !== 1) {
            throw new Exception("Penggembalian gagal diproses.");
        }

        $stmt = mysqli_prepare($conn,
            "UPDATE buku SET stok = stok + 1 WHERE id_buku = ?"
        );
        mysqli_stmt_bind_param($stmt, "i", $id_buku);
        mysqli_stmt_execute($stmt);

        mysqli_commit($conn);
        header("Location: penggembalian.php?berhasil=1");
        exit;
    } catch (Throwable $e) {
        mysqli_rollback($conn);
        $pesan = $e->getMessage();
    }
}

$data = mysqli_query($conn,
    "SELECT p.*, b.judul, a.nama
     FROM peminjaman p
     JOIN buku b ON p.id_buku = b.id_buku
     JOIN anggota a ON p.id_anggota = a.id_anggota
     WHERE p.status = 'Dipinjam'
     ORDER BY p.id_pinjam DESC"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengembalian Buku</title>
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
    <h1>Pengembalian Buku</h1>

    <?php if (isset($pesan)): ?>
        <p class="error"><?= htmlspecialchars($pesan) ?></p>
    <?php endif; ?>

    <?php if (isset($_GET['berhasil'])): ?>
        <p class="success">Buku berhasil dikembalikan!</p>
    <?php endif; ?>

    <div class="table-wrap">
    <table>
        <tr>
            <th>No.</th>
            <th>Judul Buku</th>
            <th>Nama Anggota</th>
            <th>Tanggal Pinjam</th>
            <th>Batas Kembali</th>
            <th>Aksi</th>
        </tr>

        <?php $no = 1; while ($row = mysqli_fetch_assoc($data)): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['judul']) ?></td>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td><?= $row['tanggal_pinjam'] ?></td>
            <td><?= $row['tanggal_kembali'] ?></td>
            <td>
                <form method="POST"
                      onsubmit="return confirm('Konfirmasi pengembalian buku?')">
                    <input type="hidden" name="id_pinjam"
                           value="<?= $row['id_pinjam'] ?>">
                    <button type="submit" name="kembalikan">
                        Kembalikan
                    </button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    </div>
</div>

</body>
</html>
