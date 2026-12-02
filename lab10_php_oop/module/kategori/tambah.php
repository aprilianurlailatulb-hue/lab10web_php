<?php
require_once __DIR__ . "/_form.php";
$form = kategoriForm();
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $in  = ["nama" => trim($_POST["nama"] ?? "")];
    $err = kategoriValidasi($in);
    if (!$err) {
        $db->insert("kategori", $in);
        flash("Kategori berhasil ditambahkan.");
        redirect("/kategori/index");
    }
    $form->setValues($in);
    $form->setErrors($err);
}
?>
<h2>Tambah Kategori</h2>
<div class="card"><?php $form->displayForm(); ?></div>
