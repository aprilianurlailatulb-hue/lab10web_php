<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") redirect("/kategori/index");
$id = (int)($_POST["id"] ?? 0);
if ($db->delete("kategori", $id)) flash("Kategori berhasil dihapus.");
else flash("Kategori tidak ditemukan.", "fail");
redirect("/kategori/index");
