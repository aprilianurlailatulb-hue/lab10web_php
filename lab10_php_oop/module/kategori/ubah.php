<?php
require_once __DIR__ . "/_form.php";
$id  = (int)($_GET["id"] ?? 0);
$row = $db->getOne("SELECT * FROM kategori WHERE id = ?", "i", [$id]);
if (!$row) {
    http_response_code(404);
    echo "<h2>Kategori tidak ditemukan</h2>";
    return;
}
$form = kategoriForm(BASE_URL . "/kategori/ubah?id=" . $id, "Simpan Perubahan");
$form->setValues($row);
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $in  = ["nama" => trim($_POST["nama"] ?? "")];
    $err = kategoriValidasi($in);
    if (!$err) {
        $db->update("kategori", $id, $in);
        flash("Kategori berhasil diubah.");
        redirect("/kategori/index");
    }
    $form->setValues($in);
    $form->setErrors($err);
}
?>
<h2>Ubah Kategori</h2>
<div class="card"><?php $form->displayForm(); ?></div>
