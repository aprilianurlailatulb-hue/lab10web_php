<?php
// Latihan 2 - Pengembangan Form (hasil POST ditampilkan kembali dengan escaping)
require_once __DIR__ . '/_layout.php';
require_once __DIR__ . '/../class/Form.php';

$form = new Form("", "💾 Simpan Data");
$form->addField("nama", "Nama Lengkap", "text", [], ["required" => true]);
$form->addField("email", "Email", "email", [], ["required" => true]);
$form->addField("pass", "Password", "password", [], ["required" => true]);
$form->addField("tgl_lahir", "Tanggal Lahir", "date", [], ["required" => true]);
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", ["L" => "Laki-laki", "P" => "Perempuan"], ["required" => true]);
$form->addField("agama", "Agama", "select", [
    "Islam" => "Islam", "Kristen" => "Kristen", "Katolik" => "Katolik",
    "Hindu" => "Hindu", "Budha" => "Budha"
], ["default" => "Islam"]);
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca" => "Membaca", "Coding" => "Coding", "Traveling" => "Traveling"
]);
$form->addField("alamat", "Alamat Lengkap", "textarea", [], ["default" => "Jl. "]);

$hasil = null;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $hasil = $_POST;
    unset($hasil["pass"]);      // password tidak ditampilkan kembali
    $form->setValues($hasil);
}

lh_head("Latihan 2 - Form Dinamis", "Form dibangun oleh class Form; data yang dikirim ditampilkan kembali dengan escaping HTML.");
?>
<div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(340px,1fr));align-items:start">
  <div class="card"><h3>📝 Form Input Mahasiswa</h3><?php $form->displayForm(); ?></div>
  <div class="card">
    <h3>📥 Data yang diterima</h3>
    <?php if ($hasil): ?>
      <div class="tbl"><table>
      <?php foreach ($hasil as $k => $v): ?>
        <tr><th><?= h($k) ?></th><td><?= is_array($v) ? h(implode(", ", $v)) : h($v) ?></td></tr>
      <?php endforeach; ?>
      </table></div>
    <?php else: ?>
      <p class="empty">Belum ada data. Isi form lalu klik Simpan.</p>
    <?php endif; ?>
  </div>
</div>
<?php lh_foot(); ?>
