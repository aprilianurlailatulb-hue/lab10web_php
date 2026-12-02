<?php
// Latihan Pengayaan A - class Produk
require_once __DIR__ . '/_layout.php';

class Produk
{
    private $kode;
    private $nama;
    private $harga;
    private $stok;

    public function __construct($kode, $nama, $harga, $stok)
    {
        $this->kode = $kode;
        $this->nama = $nama;
        $this->harga = $harga;
        $this->stok = $stok;
    }

    public function ubahHarga($hargaBaru)
    {
        if ($hargaBaru > 0) $this->harga = $hargaBaru;
    }

    public function tambahStok($jumlah)
    {
        if ($jumlah > 0) $this->stok += $jumlah;
    }

    public function tampilkanInfo()
    {
        echo '<div class="card obj">';
        echo '<h3>📦 ' . htmlspecialchars($this->nama) . '</h3>';
        echo '<div class="row"><span>Kode</span><b>' . htmlspecialchars($this->kode) . '</b></div>';
        echo '<div class="row"><span>Stok</span><b>' . (int)$this->stok . ' unit</b></div>';
        echo '<div class="price">Rp ' . number_format($this->harga, 0, ',', '.') . '</div>';
        echo '</div>';
    }
}

lh_head("Pengayaan A - Class Produk", "Perubahan harga dan stok hanya lewat method.");
$p = new Produk("P001", "Keyboard Mekanik", 450000, 10);
?>
<div class="grid">
  <div><h3>Awal</h3><?php $p->tampilkanInfo(); ?></div>
  <div><h3>Setelah ubahHarga(425000) dan tambahStok(15)</h3>
    <?php $p->ubahHarga(425000); $p->tambahStok(15); $p->tampilkanInfo(); ?></div>
</div>
<?php lh_foot(); ?>
