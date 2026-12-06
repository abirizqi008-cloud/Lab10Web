<?php

class Mobil
{
    private $warna;
    private $merk;
    private $harga;

    public function __construct(
        $warna = "Biru",
        $merk = "BMW",
        $harga = 10000000
    ) {
        $this->warna = $warna;
        $this->merk = $merk;
        $this->harga = $harga;
    }

    public function gantiWarna($warnaBaru)
    {
        $this->warna = $warnaBaru;
    }

    public function tampilkanInfo()
    {
        echo "Merk: " . htmlspecialchars($this->merk) . "<br>";
        echo "Warna: " . htmlspecialchars($this->warna) . "<br>";
        echo "Harga: Rp " . number_format(
            $this->harga, 0, ',', '.'
        );
    }
}

// Membuat dua object
$mobilA = new Mobil();
$mobilB = new Mobil("Hijau", "Toyota", 250000000);

// Menampilkan mobil pertama
echo "<h3>Mobil Pertama</h3>";
$mobilA->tampilkanInfo();

// Mengubah warna mobil pertama
$mobilA->gantiWarna("Merah");

echo "<h3>Mobil Pertama Setelah Ganti Warna</h3>";
$mobilA->tampilkanInfo();

// Menampilkan mobil kedua
echo "<h3>Mobil Kedua</h3>";
$mobilB->tampilkanInfo();

?>