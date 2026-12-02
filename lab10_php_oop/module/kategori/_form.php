<?php
function kategoriForm($action = "", $submit = "Simpan Kategori")
{
    $f = new Form($action, $submit);
    $f->addField("nama", "Nama Kategori", "text", [], ["required" => true]);
    return $f;
}
function kategoriValidasi($in)
{
    $err = [];
    if ($in["nama"] === "") $err["nama"] = "Nama kategori wajib diisi.";
    elseif (mb_strlen($in["nama"]) > 100) $err["nama"] = "Maksimal 100 karakter.";
    return $err;
}
?>
