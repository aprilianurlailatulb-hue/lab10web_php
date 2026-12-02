<?php require_once __DIR__ . '/_layout.php';
lh_head("Menu Latihan Praktikum 10", "Pilih latihan di bawah ini. Semua halaman dijalankan lewat http://localhost/lab10_php_oop/latihan/");
$items = [
  ["🚗","Class Mobil","Bagian 2.2 - class, object, constructor, visibility","mobil.php",""],
  ["🎓","Latihan 1 - Mahasiswa","Tiga object independen dengan data berbeda","mahasiswa.php",""],
  ["📝","Latihan 2 - Form Dinamis","Text, password, date, radio, select, checkbox, textarea","form_input.php",""],
  ["🔌","Latihan 3 - Uji Koneksi","Membuat object Database dan menguji koneksi","db_test.php",""],
  ["🗄️","Latihan 3 - CRUD Users","Baca, tambah, hapus dengan prepared statement","db_users.php",""],
  ["🔗","Integrasi Form + Database","Menyimpan data form ke tabel users","form_user.php",""],
  ["📦","Pengayaan A - Produk","Class Produk: ubahHarga, tambahStok","produk.php",""],
  ["📰","Aplikasi Modular","Tugas integrasi: artikel dan kategori (CRUD)","../artikel/index","alt"],
];
?>
<div class="grid menu">
<?php foreach ($items as [$ico,$t,$d,$href,$cls]): ?>
  <a class="item <?= $cls ?>" href="<?= h($href) ?>">
    <div class="ico"><?= $ico ?></div><b><?= h($t) ?></b><span><?= h($d) ?></span>
  </a>
<?php endforeach; ?>
</div>
<?php lh_foot(); ?>
