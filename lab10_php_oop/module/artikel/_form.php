<?php
// Helper form & validasi artikel (bukan route; hanya berisi fungsi)
function artikelOpsiKategori($db)
{
    $opsi = [];
    foreach ($db->getAll("SELECT id, nama FROM kategori ORDER BY nama") as $k) {
        $opsi[$k["id"]] = $k["nama"];
    }
    return $opsi;
}

function artikelTagOpsi()
{
    return ["php" => "PHP", "oop" => "OOP", "mysql" => "MySQL", "web" => "Web"];
}

function artikelForm($db, $action = "", $submit = "Simpan Artikel")
{
    $f = new Form($action, $submit);
    $f->addField("judul", "Judul", "text", [], ["required" => true]);
    $f->addField("kategori_id", "Kategori", "select", artikelOpsiKategori($db), ["required" => true]);
    $f->addField("status", "Status", "radio", ["draft" => "Draft", "terbit" => "Terbit"], ["default" => "draft", "required" => true]);
    $f->addField("tag", "Tag", "checkbox", artikelTagOpsi());
    $f->addField("isi", "Isi", "textarea", [], ["required" => true]);
    return $f;
}

// Ambil & bersihkan input POST
function artikelInput()
{
    $tag = array_intersect((array)($_POST["tag"] ?? []), array_keys(artikelTagOpsi()));
    return [
        "judul"       => trim($_POST["judul"] ?? ""),
        "kategori_id" => (int)($_POST["kategori_id"] ?? 0),
        "status"      => $_POST["status"] ?? "",
        "tag"         => implode(",", $tag),
        "isi"         => trim($_POST["isi"] ?? ""),
    ];
}

function artikelValidasi($in, $db)
{
    $err = [];
    if ($in["judul"] === "") $err["judul"] = "Judul wajib diisi.";
    elseif (mb_strlen($in["judul"]) > 200) $err["judul"] = "Judul maksimal 200 karakter.";
    if (!array_key_exists($in["kategori_id"], artikelOpsiKategori($db))) $err["kategori_id"] = "Pilih kategori yang valid.";
    if (!in_array($in["status"], ["draft", "terbit"], true)) $err["status"] = "Status tidak valid.";
    if ($in["isi"] === "") $err["isi"] = "Isi artikel wajib diisi.";
    return $err;
}
?>
