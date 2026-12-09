<?php
require_once '../config/koneksi.php';
require_once '../config/classes/penggajian.php';

$pesan = "";

// Menyimpan data penggajian
if (isset($_POST['simpan'])) {

    $karyawan_id = (int) $_POST['karyawan_id'];
    $bulan = $_POST['bulan'];
    $tahun = (int) $_POST['tahun'];
    $gaji_pokok = (float) $_POST['gaji_pokok'];
    $tunjangan = (float) $_POST['tunjangan'];
    $potongan = (float) $_POST['potongan'];

    if ($gaji_pokok < 0 || $tunjangan < 0 || $potongan < 0) {
        $pesan = "Nominal gaji tidak boleh negatif.";
    } else {
        $hitung = new Penggajian(
            $gaji_pokok, $tunjangan, $potongan
        );

        $gaji_bersih = $hitung->hitungGaji();

        $stmt = mysqli_prepare($conn, "
            INSERT INTO penggajian
            (karyawan_id, bulan, tahun, gaji_pokok,
             tunjangan, potongan, gaji_bersih, tanggal_bayar)
            VALUES (?, ?, ?, ?, ?, ?, ?, CURDATE())
        ");

        mysqli_stmt_bind_param(
            $stmt, "isidddd",
            $karyawan_id, $bulan, $tahun,
            $gaji_pokok, $tunjangan,
            $potongan, $gaji_bersih
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: penggajian.php");
            exit;
        } else {
            $pesan = "Gagal menyimpan data penggajian.";
        }

        mysqli_stmt_close($stmt);
    }
}

// Mengambil data karyawan
$karyawan = mysqli_query($conn, "
    SELECT id, nama FROM karyawan ORDER BY nama ASC
");

// Mengambil daftar penggajian
$data = mysqli_query($conn, "
    SELECT p.*, k.nama
    FROM penggajian p
    JOIN karyawan k ON p.karyawan_id = k.id
    ORDER BY p.id DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Penggajian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

    <h2>Data Penggajian</h2>
    <p>Kelola data penggajian karyawan.</p>

    <?php if ($pesan != ""): ?>
        <div class="alert alert-info">
            <?= htmlspecialchars($pesan) ?>
        </div>
    <?php endif; ?>

    <div class="card p-4 mb-4">
        <h5>Tambah Penggajian</h5>

        <form method="POST">

            <div class="mb-3">
                <label>Nama Karyawan</label>
                <select name="karyawan_id" class="form-select" required>
                    <option value="">Pilih Karyawan</option>
                    <?php while ($k = mysqli_fetch_assoc($karyawan)): ?>
                        <option value="<?= $k['id'] ?>">
                            <?= htmlspecialchars($k['nama']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="mb-3">
                <label>Bulan</label>
                <select name="bulan" class="form-select" required>
                    <option value="">Pilih Bulan</option>
                    <?php
                    $bulanList = [
                        'Januari', 'Februari', 'Maret',
                        'April', 'Mei', 'Juni',
                        'Juli', 'Agustus', 'September',
                        'Oktober', 'November', 'Desember'
                    ];
                    foreach ($bulanList as $b):
                    ?>
                        <option value="<?= $b ?>"><?= $b ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label>Tahun</label>
                <input type="number" name="tahun"
                    class="form-control" value="<?= date('Y') ?>" required>
            </div>

            <div class="mb-3">
                <label>Gaji Pokok</label>
                <input type="number" name="gaji_pokok"
                    class="form-control" min="0" step="0.01" required>
            </div>

            <div class="mb-3">
                <label>Tunjangan</label>
                <input type="number" name="tunjangan"
                    class="form-control" min="0" step="0.01" value="0" required>
            </div>

            <div class="mb-3">
                <label>Potongan</label>
                <input type="number" name="potongan"
                    class="form-control" min="0" step="0.01" value="0" required>
            </div>

            <button type="submit" name="simpan"
                class="btn btn-primary">Simpan Penggajian</button>

            <a href="../index.php" class="btn btn-secondary">Kembali</a>

        </form>
    </div>

    <div class="card p-4">
        <h5>Daftar Penggajian</h5>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Karyawan</th>
                        <th>Bulan</th>
                        <th>Tahun</th>
                        <th>Gaji Pokok</th>
                        <th>Tunjangan</th>
                        <th>Potongan</th>
                        <th>Gaji Bersih</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $no = 1; ?>
                    <?php while ($p = mysqli_fetch_assoc($data)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($p['nama']) ?></td>
                        <td><?= htmlspecialchars($p['bulan']) ?></td>
                        <td><?= htmlspecialchars($p['tahun']) ?></td>
                        <td>Rp <?= number_format($p['gaji_pokok'], 0, ',', '.') ?></td>
                        <td>Rp <?= number_format($p['tunjangan'], 0, ',', '.') ?></td>
                        <td>Rp <?= number_format($p['potongan'], 0, ',', '.') ?></td>
                        <td>Rp <?= number_format($p['gaji_bersih'], 0, ',', '.') ?></td>

                        <td>
                            <a href="edit_penggajian.php?id=<?= $p['id'] ?>"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form method="POST"
                                  action="hapus_penggajian.php"
                                  style="display:inline;"
                                  onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                <input type="hidden" name="id"
                                       value="<?= $p['id'] ?>">

                                <button type="submit"
                                        class="btn btn-danger btn-sm">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
</body>
</html>