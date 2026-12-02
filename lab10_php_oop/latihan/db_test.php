<?php
// Latihan 3 - uji koneksi database
require_once __DIR__ . '/_layout.php';
require_once __DIR__ . '/../class/Database.php';

try {
    $db = new Database();
    $ok = true;  $pesan = "Koneksi database berhasil.";
} catch (RuntimeException $e) {
    $ok = false; $pesan = $e->getMessage();
}
lh_head("Latihan 3 - Uji Koneksi Database", "Membuat object Database dan memeriksa hasilnya.");
?>
<div class="card" style="max-width:520px;text-align:center">
  <div style="font-size:54px"><?= $ok ? "✅" : "❌" ?></div>
  <h2><?= h($pesan) ?></h2>
  <?php if (!$ok): ?><p class="sub">Periksa config.php dan pastikan MySQL di XAMPP sudah Start.</p><?php endif; ?>
</div>
<?php lh_foot(); ?>
