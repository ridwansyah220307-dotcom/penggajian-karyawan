<?php
require_once '../config/koneksi.php';

$bulan = $_GET['bulan'] ?? '';
$tahun = $_GET['tahun'] ?? '';

$sql = "
    SELECT p.*, k.nama
    FROM penggajian p
    JOIN karyawan k ON p.karyawan_id = k.id
    WHERE 1=1
";

if ($bulan !== '') {
    $sql .= " AND p.bulan = ?";
}

if ($tahun !== '') {
    $sql .= " AND p.tahun = ?";
}

$sql .= " ORDER BY p.tahun DESC, p.id DESC";

$stmt = mysqli_prepare($conn, $sql);

if ($bulan !== '' && $tahun !== '') {
    mysqli_stmt_bind_param($stmt, "si", $bulan, $tahun);
} elseif ($bulan !== '') {
    mysqli_stmt_bind_param($stmt, "s", $bulan);
} elseif ($tahun !== '') {
    mysqli_stmt_bind_param($stmt, "i", $tahun);
}

mysqli_stmt_execute($stmt);
$data = mysqli_stmt_get_result($stmt);

$total_gaji = 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Gaji</title>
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
        input, button {
            padding: 9px;
            margin: 5px;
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
        @media print {
            .no-print {
                display: none;
            }
            body {
                background: white;
                margin: 10px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Laporan Penggajian Karyawan</h2>

    <form method="GET" class="no-print">
        <label>Bulan:</label>
        <input type="text" name="bulan"
            placeholder="Contoh: Desember"
            value="<?= htmlspecialchars($bulan) ?>">

        <label>Tahun:</label>
        <input type="number" name="tahun"
            placeholder="Contoh: 2026"
            value="<?= htmlspecialchars($tahun) ?>">

        <button type="submit">Filter</button>
        <a href="laporan_gaji.php">Reset</a>
    </form>

    <button onclick="window.print()" class="no-print">
        Cetak Laporan
    </button>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Karyawan</th>
            <th>Bulan</th>
            <th>Tahun</th>
            <th>Gaji Pokok</th>
            <th>Tunjangan</th>
            <th>Potongan</th>
            <th>Gaji Bersih</th>
            <th>Tanggal Bayar</th>
        </tr>

        <?php $no = 1; ?>

        <?php while ($row = mysqli_fetch_assoc($data)) : ?>
        <?php $total_gaji += $row['gaji_bersih']; ?>

        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td><?= htmlspecialchars($row['bulan']) ?></td>
            <td><?= htmlspecialchars($row['tahun']) ?></td>
            <td>Rp <?= number_format($row['gaji_pokok'], 0, ',', '.') ?></td>
            <td>Rp <?= number_format($row['tunjangan'], 0, ',', '.') ?></td>
            <td>Rp <?= number_format($row['potongan'], 0, ',', '.') ?></td>
            <td>Rp <?= number_format($row['gaji_bersih'], 0, ',', '.') ?></td>
            <td><?= htmlspecialchars($row['tanggal_bayar']) ?></td>
        </tr>

        <?php endwhile; ?>

        <tr>
            <th colspan="7">Total Gaji Bersih</th>
            <th colspan="2">
                Rp <?= number_format($total_gaji, 0, ',', '.') ?>
            </th>
        </tr>
    </table>

    <br>
    <a href="../index.php" class="no-print">Kembali ke Dashboard</a>
</div>

</body>
</html>