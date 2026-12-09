<?php
require_once '../config/koneksi.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$stmt = mysqli_prepare($conn, "SELECT * FROM jabatan WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$jabatan = mysqli_fetch_assoc($result);

if (!$jabatan) {
    die("Data jabatan tidak ditemukan.");
}

$pesan = "";

if (isset($_POST['update'])) {
    $nama = trim($_POST['nama_jabatan']);
    $gaji = (float) $_POST['gaji_pokok'];
    $tunjangan = (float) $_POST['tunjangan'];

    if ($nama == "" || $gaji < 0 || $tunjangan < 0) {
        $pesan = "Data tidak valid!";
    } else {
        $stmt = mysqli_prepare($conn, "
            UPDATE jabatan
            SET nama_jabatan = ?, gaji_pokok = ?, tunjangan = ?
            WHERE id = ?
        ");

        mysqli_stmt_bind_param(
            $stmt, "sddi",
            $nama, $gaji, $tunjangan, $id
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: jabatan.php");
            exit;
        } else {
            $pesan = "Gagal mengubah data.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Jabatan</title>
</head>
<body>

<h2>Edit Data Jabatan</h2>

<p style="color:red;">
    <?= htmlspecialchars($pesan) ?>
</p>

<form method="POST">
    <label>Nama Jabatan</label><br>
    <input type="text" name="nama_jabatan"
        value="<?= htmlspecialchars($jabatan['nama_jabatan']) ?>"
        required><br><br>

    <label>Gaji Pokok</label><br>
    <input type="number" name="gaji_pokok" min="0"
        value="<?= htmlspecialchars($jabatan['gaji_pokok']) ?>"
        required><br><br>

    <label>Tunjangan</label><br>
    <input type="number" name="tunjangan" min="0"
        value="<?= htmlspecialchars($jabatan['tunjangan']) ?>"
        required><br><br>

    <button type="submit" name="update">Simpan Perubahan</button>
    <a href="jabatan.php">Kembali</a>
</form>

</body>
</html>