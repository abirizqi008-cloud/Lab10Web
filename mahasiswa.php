<?php

class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    // Constructor
    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    // Method menampilkan data
    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br>";
    }

    // Method mengubah program studi
    public function ubahProgramStudi($prodiBaru)
    {
        $this->programStudi = $prodiBaru;
    }
}

// Membuat tiga object mahasiswa
$mahasiswa1 = new Mahasiswa("312510042", "Muhammad Agusti Abi Rizqi", "Teknik Informatika");

$mahasiswa2 = new Mahasiswa("312510046", "Muhammad Ikhsan Hilmi", "Sistem Informasi");

$mahasiswa3 = new Mahasiswa("312510023", "Faqih Muzaki", "Manajemen Lingkungan");

// Menampilkan data mahasiswa pertama
echo "<h3>Mahasiswa 1</h3>";
$mahasiswa1->tampilkanData();

// Mengubah program studi mahasiswa pertama
$mahasiswa1->ubahProgramStudi("Teknik Informatika - Web Development");

echo "<h3>Mahasiswa 1 Setelah Perubahan</h3>";
$mahasiswa1->tampilkanData();

// Menampilkan mahasiswa kedua
echo "<h3>Mahasiswa 2</h3>";
$mahasiswa2->tampilkanData();

// Menampilkan mahasiswa ketiga
echo "<h3>Mahasiswa 3</h3>";
$mahasiswa3->tampilkanData();

?>