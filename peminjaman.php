
<?php
require_once "auth.php";
require_once "koneksi.php";

$pesan = "";

if (isset($_POST['pinjam'])) {
    $id_buku = (int) $_POST['id_buku'];
    $id_anggota = (int) $_POST['id_anggota'];
    $tanggal_pinjam = $_POST['tanggal_pinjam'];
    $tanggal_kembali = $_POST['tanggal_kembali'];

    if ($tanggal_kembali < $tanggal_pinjam) {
        $pesan = "Tanggal kembali tidak boleh sebelum tanggal pinjam.";
    } else {
        mysqli_begin_transaction($conn);

        try {
            $stmt = mysqli_prepare($conn,
                "UPDATE buku SET stok = stok - 1
                 WHERE id_buku = ? AND stok > 0"
            );
            mysqli_stmt_bind_param($stmt, "i", $id_buku);
            mysqli_stmt_execute($stmt);

            if (mysqli_stmt_affected_rows($stmt) !== 1) {
                throw new Exception("Stok buku tidak tersedia.");
            }

            $stmt = mysqli_prepare($conn,
                "INSERT INTO peminjaman
                 (id_buku, id_anggota, tanggal_pinjam, tanggal_kembali)
                 VALUES (?, ?, ?, ?)"
            );
            mysqli_stmt_bind_param($stmt, "iiss",
                $id_buku, $id_anggota, $tanggal_pinjam, $tanggal_kembali
            );
            mysqli_stmt_execute($stmt);

            mysqli_commit($conn);
            header("Location: peminjaman.php?berhasil=1");
            exit;
        } catch (Throwable $e) {
            mysqli_rollback($conn);
            $pesan = $e->getMessage();
        }
    }
}

$buku = mysqli_query($conn,
    "SELECT * FROM buku WHERE stok > 0 ORDER BY judul"
);

$anggota = mysqli_query($conn,
    "SELECT * FROM anggota ORDER BY nama"
);

$data = mysqli_query($conn,
    "SELECT p.*, b.judul, a.nama
     FROM peminjaman p
     JOIN buku b ON p.id_buku = b.id_buku
     JOIN anggota a ON p.id_anggota = a.id_anggota
     ORDER BY p.id_pinjam DESC"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Peminjaman Buku</title>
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
    <h1>Transaksi Peminjaman</h1>

    <?php if ($pesan): ?>
        <p class="error"><?= htmlspecialchars($pesan) ?></p>
    <?php endif; ?>

    <?php if (isset($_GET['berhasil'])): ?>
        <p class="success">Peminjaman berhasil dicatat!</p>
    <?php endif; ?>

    <div class="form-box">
        <h3>Form Peminjaman</h3>

        <form method="POST">
            <label>Pilih Buku</label>
            <select name="id_buku" required>
                <option value="">-- Pilih Buku --</option>
                <?php while ($row = mysqli_fetch_assoc($buku)): ?>
                    <option value="<?= $row['id_buku'] ?>">
                        <?= htmlspecialchars($row['judul']) ?>
                        (Stok: <?= $row['stok'] ?>)
                    </option>
                <?php endwhile; ?>
            </select>

            <label>Pilih Anggota</label>
            <select name="id_anggota" required>
                <option value="">-- Pilih Anggota --</option>
                <?php while ($row = mysqli_fetch_assoc($anggota)): ?>
                    <option value="<?= $row['id_anggota'] ?>">
                        <?= htmlspecialchars($row['nama']) ?>
                        - <?= htmlspecialchars($row['nim']) ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label>Tanggal Pinjam</label>
            <input type="date" name="tanggal_pinjam"
                   value="<?= date('Y-m-d') ?>" required>

            <label>Tanggal Kembali</label>
            <input type="date" name="tanggal_kembali" required>

            <button type="submit" name="pinjam">Proses Peminjaman</button>
        </form>
    </div>

    <h3>Riwayat Peminjaman</h3>
    <div class="table-wrap">
    <table>
        <tr>
            <th>No.</th>
            <th>Judul Buku</th>
            <th>Nama Anggota</th>
            <th>Tanggal Pinjam</th>
            <th>Batas Kembali</th>
            <th>Status</th>
        </tr>

        <?php $no = 1; while ($row = mysqli_fetch_assoc($data)): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['judul']) ?></td>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td><?= $row['tanggal_pinjam'] ?></td>
            <td><?= $row['tanggal_kembali'] ?></td>
            <td><?= htmlspecialchars($row['status']) ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
    </div>
</div>

</body>
</html>
