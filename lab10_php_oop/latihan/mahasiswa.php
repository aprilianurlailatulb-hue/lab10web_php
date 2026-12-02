<?php
// Latihan 1 - Class dan Object
require_once __DIR__ . '/_layout.php';

class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function tampilkanData()
    {
        echo '<div class="card obj">';
        echo '<h3>🎓 ' . htmlspecialchars($this->nama) . '</h3>';
        echo '<div class="row"><span>NIM</span><b>' . htmlspecialchars($this->nim) . '</b></div>';
        echo '<div class="row"><span>Program Studi</span><b>' . htmlspecialchars($this->programStudi) . '</b></div>';
        echo '</div>';
    }

    public function ubahProgramStudi($programBaru)
    {
        $this->programStudi = $programBaru;
    }
}

lh_head("Latihan 1 - Class Mahasiswa", "Bukti bahwa setiap object bersifat independen.");

$m1 = new Mahasiswa("312410001", "Ani Lestari", "Teknik Informatika");
$m2 = new Mahasiswa("312410002", "Budi Santoso", "Sistem Informasi");
$m3 = new Mahasiswa("312410003", "Citra Dewi", "Teknik Informatika");
?>
<h2>Data awal</h2>
<div class="grid"><?php $m1->tampilkanData(); $m2->tampilkanData(); $m3->tampilkanData(); ?></div>

<?php $m2->ubahProgramStudi("Teknik Elektro"); ?>
<h2 style="margin-top:26px">Setelah <code>$m2->ubahProgramStudi("Teknik Elektro")</code></h2>
<div class="grid"><?php $m1->tampilkanData(); $m2->tampilkanData(); $m3->tampilkanData(); ?></div>
<p class="sub" style="margin-top:18px">Hanya $m2 yang berubah; $m1 dan $m3 tetap, sehingga terbukti object bersifat independen.</p>
<?php lh_foot(); ?>
