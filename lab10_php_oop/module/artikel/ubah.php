<?php
require_once __DIR__ . "/_form.php";
$id  = (int)($_GET["id"] ?? 0);
$row = $db->getOne("SELECT * FROM artikel WHERE id = ?", "i", [$id]);

if (!$row) {
    http_response_code(404);
    echo "<h2>Artikel tidak ditemukan</h2>";
    return;
}

$form = artikelForm($db, BASE_URL . "/artikel/ubah?id=" . $id, "Simpan Perubahan");
$form->setValues($row);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $in  = artikelInput();
    $err = artikelValidasi($in, $db);
    if (!$err) {
        $db->update("artikel", $id, $in);
        flash("Artikel berhasil diubah.");
        redirect("/artikel/index");
    }
    $form->setValues($in);
    $form->setErrors($err);
}
?>
<h2>Ubah Artikel</h2>
<div class="card"><?php $form->displayForm(); ?></div>
