<?php
require_once __DIR__ . '/_layout.php';

class Mobil
{
    private $warna;
    private $merk;
    private $harga;

    public function __construct($warna = "Biru", $merk = "BMW", $harga = 10000000)
    {
        $this->warna = $warna;
        $this->merk = $merk;
        $this->harga = $harga;
    }

    public function gantiWarna($warnaBaru)
    {
        $this->warna = $warnaBaru;
    }

    // Menampilkan info dalam bentuk kartu
    public function tampilkanInfo()
    {
        echo '<div class="card obj">';
        echo '<div class="row"><span>Merk</span><b>' . htmlspecialchars($this->merk) . '</b></div>';
        echo '<div class="row"><span>Warna</span><b>' . htmlspecialchars($this->warna) . '</b></div>';
        echo '<div class="price">Rp ' . number_format($this->harga, 0, ',', '.') . '</div>';
        echo '</div>';
    }
}

lh_head("Class Mobil", "Dua object dari class yang sama memiliki data sendiri-sendiri.");

$mobilA = new Mobil();
$mobilB = new Mobil("Hijau", "Toyota", 250000000);
?>
<div class="grid">
  <div><h3>🚗 Mobil pertama</h3><?php $mobilA->tampilkanInfo(); ?></div>
  <div><h3>🎨 Mobil pertama setelah ganti warna</h3><?php $mobilA->gantiWarna("Merah"); $mobilA->tampilkanInfo(); ?></div>
  <div><h3>🚙 Mobil kedua</h3><?php $mobilB->tampilkanInfo(); ?></div>
</div>
<p class="sub" style="margin-top:18px">$mobilA dan $mobilB adalah dua object berbeda. Perubahan property pada satu object tidak mengubah object lainnya.</p>
<?php lh_foot(); ?>
