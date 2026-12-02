<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect("/artikel/index");
}
$id = (int)($_POST["id"] ?? 0);
if ($db->delete("artikel", $id)) flash("Artikel berhasil dihapus.");
else flash("Artikel tidak ditemukan.", "fail");
redirect("/artikel/index");
