<?php

class Jabatan {

    private $conn;

    public function __construct($database) {
        $this->conn = $database;
    }

    public function tampilkanJabatan() {
        $query = "SELECT * FROM jabatan";
        return mysqli_query($this->conn, $query);
    }

    public function tambahJabatan($nama, $gaji, $tunjangan) {
        $query = "INSERT INTO jabatan
        (nama_jabatan, gaji_pokok, tunjangan)
        VALUES ('$nama', '$gaji', '$tunjangan')";

        return mysqli_query($this->conn, $query);
    }
}

?>