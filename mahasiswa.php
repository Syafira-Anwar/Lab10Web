<?php
class Mahasiswa {
    public function __construct(private $nim, private $nama, private $programStudi) {}
    public function ubahProgramStudi($p) { $this->programStudi = $p; }
    public function tampilkanData() {
        echo "<p>" . htmlspecialchars("$this->nim - $this->nama - $this->programStudi") . "</p>";
    }
}
$m1 = new Mahasiswa("001", "Andi", "Teknik Informatika");
$m2 = new Mahasiswa("002", "Budi", "Sistem Informasi");
$m3 = new Mahasiswa("003", "Citra", "Teknik Industri");
$m1->ubahProgramStudi("Sistem Informasi");
foreach ([$m1, $m2, $m3] as $m) $m->tampilkanData();
