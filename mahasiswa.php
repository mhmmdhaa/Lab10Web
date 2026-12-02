<?php
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim          = $nim;
        $this->nama         = $nama;
        $this->programStudi = $programStudi;
    }

    public function ubahProgramStudi($prodiBaru)
    {
        $this->programStudi = $prodiBaru;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim, ENT_QUOTES, 'UTF-8') . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama, ENT_QUOTES, 'UTF-8') . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi, ENT_QUOTES, 'UTF-8') . "<hr>";
    }
}

$mhs1 = new Mahasiswa("312510264", "Nur Muhammad Baha", "Teknik Informatika");
$mhs2 = new Mahasiswa("312510265", "Ahmad Fauzi", "Sistem Informasi");
$mhs3 = new Mahasiswa("312510266", "Siti Aminah", "Teknik Industri");

echo "<h3>Data Awal Mahasiswa</h3>";
$mhs1->tampilkanData();
$mhs2->tampilkanData();
$mhs3->tampilkanData();

$mhs2->ubahProgramStudi("Teknik Informatika");

echo "<h3>Setelah Mahasiswa Kedua Ubah Program Studi (Bukti Independen)</h3>";
$mhs1->tampilkanData();
$mhs2->tampilkanData();
$mhs3->tampilkanData();
