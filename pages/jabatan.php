<?php
require_once '../config/koneksi.php';

$pesan = "";

// Tambah data jabatan
if (isset($_POST['simpan'])) {
    $nama = trim($_POST['nama_jabatan']);
    $gaji = (float) $_POST['gaji_pokok'];
    $tunjangan = (float) $_POST['tunjangan'];

    if ($nama == "" || $gaji < 0 || $tunjangan < 0) {
        $pesan = "Data tidak valid!";
    } else {
        $stmt = mysqli_prepare($conn, "
            INSERT INTO jabatan (nama_jabatan, gaji_pokok, tunjangan)
            VALUES (?, ?, ?)
        ");
        mysqli_stmt_bind_param($stmt, "sdd", $nama, $gaji, $tunjangan);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: jabatan.php");
            exit;
        } else {
            $pesan = "Gagal menyimpan data.";
        }
    }
}

// Hapus data jabatan
if (isset($_POST['hapus'])) {
    $id = (int) $_POST['id'];

    $stmt = mysqli_prepare($conn, "DELETE FROM jabatan WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: jabatan.php");
        exit;
    } else {
        $pesan = "Gagal menghapus. Pastikan jabatan tidak sedang digunakan karyawan.";
    }
}

// Ambil data jabatan
$data = mysqli_query($conn, "
    SELECT * FROM jabatan ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Jabatan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background: #f4f6f9;
        }
        .container {
            background: white;
            padding: 25px;
            border-radius: 10px;
        }
        input {
            padding: 10px;
            margin: 5px 0 12px;
            width: 100%;
            box-sizing: border-box;
        }
        button {
            padding: 9px 15px;
            cursor: pointer;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background: #2563eb;
            color: white;
        }
        .pesan {
            color: #dc2626;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Data Jabatan</h2>

    <p class="pesan"><?= htmlspecialchars($pesan) ?></p>

    <h3>Tambah Jabatan</h3>

    <form method="POST">
        <label>Nama Jabatan</label>
        <input type="text" name="nama_jabatan" required>

        <label>Gaji Pokok</label>
        <input type="number" name="gaji_pokok" min="0" required>

        <label>Tunjangan</label>
        <input type="number" name="tunjangan" min="0" required>

        <button type="submit" name="simpan">Simpan Jabatan</button>
    </form>

    <h3>Daftar Jabatan</h3>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Jabatan</th>
            <th>Gaji Pokok</th>
            <th>Tunjangan</th>
            <th>Aksi</th>
        </tr>

        <?php $no = 1; ?>
        <?php while ($row = mysqli_fetch_assoc($data)) : ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['nama_jabatan']) ?></td>
            <td>Rp <?= number_format($row['gaji_pokok'], 0, ',', '.') ?></td>
            <td>Rp <?= number_format($row['tunjangan'], 0, ',', '.') ?></td>
            <td>
                <a href="edit_jabatan.php?id=<?= $row['id'] ?>">Edit</a>

                <form method="POST" style="display:inline"
                    onsubmit="return confirm('Yakin ingin menghapus jabatan ini?')">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <button type="submit" name="hapus">Hapus</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <br>
    <a href="../index.php">Kembali ke Dashboard</a>
</div>

</body>
</html>