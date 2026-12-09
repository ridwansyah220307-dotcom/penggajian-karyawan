<?php
require_once '../config/koneksi.php';
require_once '../config/classes/penggajian.php';

if (!isset($_GET['id'])) {
    header("Location: penggajian.php");
    exit;
}

$id = (int) $_GET['id'];
$pesan = "";

// Mengambil data penggajian
$stmt = mysqli_prepare($conn,
    "SELECT * FROM penggajian WHERE id = ?");

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$gaji = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$gaji) {
    die("Data penggajian tidak ditemukan.");
}

// Proses update
if (isset($_POST['update'])) {

    $karyawan_id = (int) $_POST['karyawan_id'];
    $bulan = $_POST['bulan'];
    $tahun = (int) $_POST['tahun'];
    $gaji_pokok = (float) $_POST['gaji_pokok'];
    $tunjangan = (float) $_POST['tunjangan'];
    $potongan = (float) $_POST['potongan'];

    if ($gaji_pokok < 0 || $tunjangan < 0 || $potongan < 0) {
        $pesan = "Nominal tidak boleh negatif.";
    } else {
        $hitung = new Penggajian(
            $gaji_pokok, $tunjangan, $potongan
        );

        $gaji_bersih = $hitung->hitungGaji();

        $stmt = mysqli_prepare($conn, "
            UPDATE penggajian SET
            karyawan_id = ?, bulan = ?, tahun = ?,
            gaji_pokok = ?, tunjangan = ?,
            potongan = ?, gaji_bersih = ?
            WHERE id = ?
        ");

        mysqli_stmt_bind_param(
            $stmt, "isiddddi",
            $karyawan_id, $bulan, $tahun,
            $gaji_pokok, $tunjangan,
            $potongan, $gaji_bersih, $id
        );

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header("Location: penggajian.php");
            exit;
        } else {
            $pesan = "Gagal memperbarui data.";
        }

        mysqli_stmt_close($stmt);
    }

    $gaji = array_merge($gaji, $_POST);
}

// Mengambil data karyawan
$karyawan = mysqli_query($conn,
    "SELECT id, nama FROM karyawan ORDER BY nama ASC");

$bulanList = [
    'Januari', 'Februari', 'Maret',
    'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September',
    'Oktober', 'November', 'Desember'
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Penggajian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container mt-4">

    <div class="card p-4">
        <h3>Edit Penggajian</h3>

        <?php if ($pesan != ""): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($pesan) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="mb-3">
                <label>Nama Karyawan</label>
                <select name="karyawan_id" class="form-select" required>
                    <?php while ($k = mysqli_fetch_assoc($karyawan)): ?>
                        <option value="<?= $k['id'] ?>"
                            <?= $gaji['karyawan_id'] == $k['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($k['nama']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="mb-3">
                <label>Bulan</label>
                <select name="bulan" class="form-select" required>
                    <?php foreach ($bulanList as $b): ?>
                        <option value="<?= $b ?>"
                            <?= $gaji['bulan'] == $b ? 'selected' : '' ?>>
                            <?= $b ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label>Tahun</label>
                <input type="number" name="tahun"
                    class="form-control"
                    value="<?= htmlspecialchars($gaji['tahun']) ?>" required>
            </div>

            <div class="mb-3">
                <label>Gaji Pokok</label>
                <input type="number" name="gaji_pokok"
                    class="form-control" min="0" step="0.01"
                    value="<?= htmlspecialchars($gaji['gaji_pokok']) ?>" required>
            </div>

            <div class="mb-3">
                <label>Tunjangan</label>
                <input type="number" name="tunjangan"
                    class="form-control" min="0" step="0.01"
                    value="<?= htmlspecialchars($gaji['tunjangan']) ?>" required>
            </div>

            <div class="mb-3">
                <label>Potongan</label>
                <input type="number" name="potongan"
                    class="form-control" min="0" step="0.01"
                    value="<?= htmlspecialchars($gaji['potongan']) ?>" required>
            </div>

            <button type="submit" name="update"
                class="btn btn-success">Update Penggajian</button>

            <a href="penggajian.php" class="btn btn-secondary">Batal</a>

        </form>
    </div>
</div>
</body>
</html>