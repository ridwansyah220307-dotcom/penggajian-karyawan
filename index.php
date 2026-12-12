<?php
require_once 'config/koneksi.php';

$queryKaryawan = mysqli_query($conn, "SELECT COUNT(*) AS total FROM karyawan");
$totalKaryawan = mysqli_fetch_assoc($queryKaryawan)['total'];

$queryJabatan = mysqli_query($conn, "SELECT COUNT(*) AS total FROM jabatan");
$totalJabatan = mysqli_fetch_assoc($queryJabatan)['total'];

$queryGaji = mysqli_query($conn, "SELECT SUM(gaji_bersih) AS total FROM penggajian");
$totalGaji = mysqli_fetch_assoc($queryGaji)['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Penggajian</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container-fluid">
    <div class="row">

        <div class="col-md-2 bg-dark text-white min-vh-100 p-3">
            <h5 class="mb-4">PAYROLL APP</h5>

            <a href="index.php" class="d-block text-white mb-3">Dashboard</a>
            <a href="pages/karyawan.php" class="d-block text-white mb-3">Data Karyawan</a>
            <a href="pages/jabatan.php" class="d-block text-white mb-3">Data Jabatan</a>
            <a href="pages/penggajian.php" class="d-block text-white mb-3">Penggajian</a>
            <a href="pages/laporan_gaji.php" class="d-block text-white mb-3">Laporan Gaji</a>
        </div>
  
        <div class="col-md-10 p-4">

            <h3>Dashboard</h3>
            <p>Selamat datang di Sistem Penggajian Karyawan.</p>

            <div class="row mt-4">

                <div class="col-md-4 mb-3">
                    <div class="card bg-primary text-white p-3">
                        <h6>Total Karyawan</h6>
                        <h2><?= $totalKaryawan ?></h2>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="card bg-success text-white p-3">
                        <h6>Total Jabatan</h6>
                        <h2><?= $totalJabatan ?></h2>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="card bg-warning text-dark p-3">
                        <h6>Total Penggajian</h6>
                        <h4>Rp <?= number_format((float)$totalGaji, 0, ',', '.') ?></h4>
                    </div>
                </div>

            </div>

            <div class="card mt-4 p-4">
                <h5>Sistem Penggajian Karyawan</h5>
                <p>Aplikasi ini digunakan untuk mengelola data karyawan,
                jabatan, dan proses penggajian secara sederhana.</p>
            </div>

        </div>
    </div>
</div>

</body>
</html>