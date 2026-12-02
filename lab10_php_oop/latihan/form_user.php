<?php
// Bagian 6 - Integrasi class Form dan Database
require_once __DIR__ . '/_layout.php';
require_once __DIR__ . '/../class/Form.php';
require_once __DIR__ . '/../class/Database.php';

$pesan = ""; $ok = false;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama  = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama wajib diisi dan email harus valid.";
    } else {
        try {
            $db = new Database();
            $ok = $db->insertUser($nama, $email);
            $pesan = $ok ? "Data berhasil disimpan." : "Data gagal disimpan.";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan saat menyimpan data (email mungkin sudah terdaftar).";
        }
    }
}
$form = new Form("", "💾 Simpan Pengguna");
$form->addField("nama", "Nama Lengkap", "text", [], ["required" => true]);
$form->addField("email", "Email", "email", [], ["required" => true]);

lh_head("Integrasi Form + Database", "Form menghasilkan input, Database menyimpan data, halaman mengatur alurnya.");
?>
<?php if ($pesan): ?><div class="alert <?= $ok ? "ok" : "fail" ?>"><?= h($pesan) ?></div><?php endif; ?>
<div class="card" style="max-width:560px">
  <h3>👤 Form Input User (OOP)</h3>
  <?php $form->displayForm(); ?>
</div>
<p style="margin-top:16px"><a class="btn gray" href="db_users.php">Lihat daftar user →</a></p>
<?php lh_foot(); ?>
