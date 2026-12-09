<?php

class Penggajian {

    private $gajiPokok;
    private $tunjangan;
    private $potongan;

    public function __construct($gaji, $tunjangan, $potongan) {
        $this->gajiPokok = $gaji;
        $this->tunjangan = $tunjangan;
        $this->potongan = $potongan;
    }

    public function hitungGaji() {

        if ($this->gajiPokok < 0 ||
            $this->tunjangan < 0 ||
            $this->potongan < 0) {
            return 0;
        }

        return $this->gajiPokok
             + $this->tunjangan
             - $this->potongan;
    }
}
?>