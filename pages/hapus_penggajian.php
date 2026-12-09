<?php

require_once '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'])) {

    $id = (int) $_POST['id'];

    $stmt = mysqli_prepare($conn,
        "DELETE FROM penggajian WHERE id = ?");

    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        header("Location: penggajian.php");
        exit;
    } else {
        mysqli_stmt_close($stmt);
        die("Gagal menghapus data penggajian.");
    }

} else {
    header("Location: penggajian.php");
    exit;
}

?>