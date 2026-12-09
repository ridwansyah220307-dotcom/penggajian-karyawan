<?php

class Karyawan {

    private $conn;

    public function __construct($database) {
        $this->conn = $database;
    }

    public function tampilkanKaryawan() {
        $query = "SELECT * FROM karyawan";
        $result = mysqli_query($this->conn, $query);

        return $result;
    }

    public function tambahKaryawan($nik, $nama, $jenis_kelamin, $alamat, $no_hp, $jabatan_id) {

        $query = "INSERT INTO karyawan
        (nik, nama, jenis_kelamin, alamat, no_hp, jabatan_id)
        VALUES ('$nik', '$nama', '$jenis_kelamin', '$alamat', '$no_hp', '$jabatan_id')";

        return mysqli_query($this->conn, $query);
    }

    public function hapusKaryawan($id) {
        $query = "DELETE FROM karyawan WHERE id='$id'";

        return mysqli_query($this->conn, $query);
    }
}

?>