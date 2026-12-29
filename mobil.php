<?php
class Mobil {
    public function __construct(private $warna = "Biru", private $merk = "BMW", private $harga = 10000000) {}
    public function gantiWarna($w) { $this->warna = $w; }
    public function tampilkanInfo() {
        echo "Merk: " . htmlspecialchars($this->merk) . "<br>Warna: " . htmlspecialchars($this->warna)
           . "<br>Harga: Rp " . number_format($this->harga, 0, ',', '.');
    }
}
$a = new Mobil();
$b = new Mobil("Hijau", "Toyota", 250000000);
echo "<h3>Mobil pertama</h3>"; $a->tampilkanInfo();
$a->gantiWarna("Merah");
echo "<h3>Setelah ganti warna</h3>"; $a->tampilkanInfo();
echo "<h3>Mobil kedua</h3>"; $b->tampilkanInfo();
