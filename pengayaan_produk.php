<?php
class Produk
{
    private $kode;
    private $nama;
    private $harga;
    private $stok;

    public function __construct($kode, $nama, $harga, $stok)
    {
        $this->kode  = $kode;
        $this->nama  = $nama;
        $this->harga = $harga;
        $this->stok  = $stok;
    }

    public function ubahHarga($hargaBaru)
    {
        if ($hargaBaru >= 0) {
            $this->harga = $hargaBaru;
        }
    }

    public function tambahStok($jumlah)
    {
        if ($jumlah > 0) {
            $this->stok += $jumlah;
        }
    }

    public function tampilkanInfo()
    {
        echo "Kode: " . htmlspecialchars($this->kode, ENT_QUOTES, 'UTF-8') . "<br>";
        echo "Nama Produk: " . htmlspecialchars($this->nama, ENT_QUOTES, 'UTF-8') . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ',', '.') . "<br>";
        echo "Stok: " . (int)$this->stok . " unit<hr>";
    }
}

$produk1 = new Produk("PRD-001", "Switch Mechanical Silent 25g", 45000, 20);
$produk2 = new Produk("PRD-002", "Kapasitor Kompresor AC 30uF", 65000, 10);

echo "<h3>Data Awal Produk</h3>";
$produk1->tampilkanInfo();
$produk2->tampilkanInfo();

$produk1->ubahHarga(42000);
$produk1->tambahStok(15);

echo "<h3>Produk 1 Setelah Update Harga & Stok</h3>";
$produk1->tampilkanInfo();
?>
