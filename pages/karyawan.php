<?php
require_once '../config/koneksi.php';

$pesan = "";

// Menampilkan pesan
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'tambah') {
        $pesan = "Data karyawan berhasil ditambahkan!";
    } elseif ($_GET['status'] == 'edit') {
        $pesan = "Data karyawan berhasil diperbarui!";
    } elseif ($_GET['status'] == 'hapus') {
        $pesan = "Data karyawan berhasil dihapus!";
    }
}

// Menambahkan karyawan
if (isset($_POST['simpan'])) {
    $nik = $_POST['nik'];
    $nama = $_POST['nama'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $alamat = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];
    $jabatan_id = $_POST['jabatan_id'];

    $stmt = mysqli_prepare($conn,
        "INSERT INTO karyawan
        (nik, nama, jenis_kelamin, alamat, no_hp, jabatan_id)
        VALUES (?, ?, ?, ?, ?, ?)");

    mysqli_stmt_bind_param(
        $stmt, "sssssi",
        $nik, $nama, $jenis_kelamin,
        $alamat, $no_hp, $jabatan_id
    );

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        header("Location: karyawan.php?status=tambah");
        exit;
    } else {
        $pesan = "Gagal menambahkan data karyawan.";
    }

    mysqli_stmt_close($stmt);
}

// Mengubah data karyawan
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nik = $_POST['nik'];
    $nama = $_POST['nama'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $alamat = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];
    $jabatan_id = $_POST['jabatan_id'];

    $stmt = mysqli_prepare($conn,
        "UPDATE karyawan SET
        nik = ?, nama = ?, jenis_kelamin = ?,
        alamat = ?, no_hp = ?, jabatan_id = ?
        WHERE id = ?");

    mysqli_stmt_bind_param(
        $stmt, "sssssii",
        $nik, $nama, $jenis_kelamin,
        $alamat, $no_hp, $jabatan_id, $id
    );

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        header("Location: karyawan.php?status=edit");
        exit;
    } else {
        $pesan = "Gagal mengubah data karyawan.";
    }

    mysqli_stmt_close($stmt);
}

// Menghapus data karyawan
if (isset($_POST['hapus'])) {
    $id = $_POST['id'];

    $stmt = mysqli_prepare($conn,
        "DELETE FROM karyawan WHERE id = ?");

    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        header("Location: karyawan.php?status=hapus");
        exit;
    } else {
        $pesan = "Gagal menghapus data karyawan.";
    }

    mysqli_stmt_close($stmt);
}

// Mengambil data untuk diedit
$editData = null;

if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];

    $stmt = mysqli_prepare($conn,
        "SELECT * FROM karyawan WHERE id = ?");

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $resultEdit = mysqli_stmt_get_result($stmt);
    $editData = mysqli_fetch_assoc($resultEdit);

    mysqli_stmt_close($stmt);
}

// Mengambil data jabatan
$jabatan = mysqli_query($conn,
    "SELECT * FROM jabatan");

// Mengambil data karyawan
$data = mysqli_query($conn, "
    SELECT k.*, j.nama_jabatan
    FROM karyawan k
    LEFT JOIN jabatan j ON k.jabatan_id = j.id
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Karyawan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

    <h2>Data Karyawan</h2>
    <p>Kelola data karyawan perusahaan.</p>

    <?php if ($pesan != ""): ?>
        <div class="alert alert-info">
            <?= htmlspecialchars($pesan) ?>
        </div>
    <?php endif; ?>

    <div class="card p-4 mb-4">

        <h5>
            <?= $editData ? 'Edit Karyawan' : 'Tambah Karyawan' ?>
        </h5>

        <form method="POST">

            <?php if ($editData): ?>
                <input type="hidden" name="id"
                value="<?= $editData['id'] ?>">
            <?php endif; ?>

            <div class="mb-3">
                <label>NIK</label>
                <input type="text" name="nik"
                class="form-control" required
                value="<?= htmlspecialchars($editData['nik'] ?? '') ?>">
            </div>

            <div class="mb-3">
                <label>Nama Karyawan</label>
                <input type="text" name="nama"
                class="form-control" required
                value="<?= htmlspecialchars($editData['nama'] ?? '') ?>">
            </div>

            <div class="mb-3">
                <label>Jenis Kelamin</label>

                <select name="jenis_kelamin"
                class="form-select" required>

                    <option value="">Pilih Jenis Kelamin</option>

                    <option value="Laki-laki"
                    <?= ($editData['jenis_kelamin'] ?? '') == 'Laki-laki' ? 'selected' : '' ?>>
                        Laki-laki
                    </option>

                    <option value="Perempuan"
                    <?= ($editData['jenis_kelamin'] ?? '') == 'Perempuan' ? 'selected' : '' ?>>
                        Perempuan
                    </option>

                </select>
            </div>

            <div class="mb-3">
                <label>Alamat</label>
                <textarea name="alamat"
                class="form-control"><?= htmlspecialchars($editData['alamat'] ?? '') ?></textarea>
            </div>

            <div class="mb-3">
                <label>No HP</label>
                <input type="text" name="no_hp"
                class="form-control"
                value="<?= htmlspecialchars($editData['no_hp'] ?? '') ?>">
            </div>

            <div class="mb-3">
                <label>Jabatan</label>

                <select name="jabatan_id"
                class="form-select" required>

                    <option value="">Pilih Jabatan</option>

                    <?php while ($j = mysqli_fetch_assoc($jabatan)): ?>

                        <option value="<?= $j['id'] ?>"
                        <?= ($editData['jabatan_id'] ?? '') == $j['id'] ? 'selected' : '' ?>>

                            <?= htmlspecialchars($j['nama_jabatan']) ?>

                        </option>

                    <?php endwhile; ?>

                </select>
            </div>

            <?php if ($editData): ?>

                <button type="submit" name="update"
                class="btn btn-success">
                    Update Karyawan
                </button>

                <a href="karyawan.php"
                class="btn btn-secondary">
                    Batal
                </a>

            <?php else: ?>

                <button type="submit" name="simpan"
                class="btn btn-primary">
                    Simpan Karyawan
                </button>

                <a href="../index.php"
                class="btn btn-secondary">
                    Kembali
                </a>

            <?php endif; ?>

        </form>
    </div>

    <div class="card p-4">

        <h5>Daftar Karyawan</h5>

        <div class="table-responsive">

            <table class="table table-bordered table-striped">

                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>NIK</th>
                        <th>Nama</th>
                        <th>Jenis Kelamin</th>
                        <th>Alamat</th>
                        <th>No HP</th>
                        <th>Jabatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php $no = 1; ?>

                    <?php while ($k = mysqli_fetch_assoc($data)): ?>

                        <tr>
                            <td><?= $no++ ?></td>

                            <td><?= htmlspecialchars($k['nik']) ?></td>

                            <td><?= htmlspecialchars($k['nama']) ?></td>

                            <td><?= htmlspecialchars($k['jenis_kelamin']) ?></td>

                            <td><?= htmlspecialchars($k['alamat'] ?? '') ?></td>

                            <td><?= htmlspecialchars($k['no_hp'] ?? '') ?></td>

                            <td><?= htmlspecialchars($k['nama_jabatan'] ?? '-') ?></td>

                            <td>
                                <a href="karyawan.php?edit=<?= $k['id'] ?>"
                                class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form method="POST" style="display:inline;"
                                onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                    <input type="hidden" name="id"
                                    value="<?= $k['id'] ?>">

                                    <button type="submit" name="hapus"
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