<?php
require_once __DIR__ . "/_form.php";
$form = artikelForm($db);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $in  = artikelInput();
    $err = artikelValidasi($in, $db);
    if (!$err) {
        $db->insert("artikel", $in);
        flash("Artikel berhasil ditambahkan.");
        redirect("/artikel/index");
    }
    $form->setValues($in);      // data input tidak hilang
    $form->setErrors($err);
}
?>
<h2>Tambah Artikel</h2>
<div class="card"><?php $form->displayForm(); ?></div>
