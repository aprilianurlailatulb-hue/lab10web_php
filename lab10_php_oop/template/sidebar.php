<?php
function navLink($mod, $pg, $label) {
    global $module, $page;
    $cls = ($module === $mod && $page === $pg) ? ' class="active"' : '';
    echo '<a' . $cls . ' href="' . BASE_URL . '/' . $mod . '/' . $pg . '">' . $label . '</a>';
}
?>
<nav class="side">
<div class="sec">ARTIKEL</div>
<?php navLink("artikel", "index", "📰 Daftar Artikel"); ?>
<?php navLink("artikel", "tambah", "➕ Tambah Artikel"); ?>
<div class="sec">KATEGORI</div>
<?php navLink("kategori", "index", "🗂️ Daftar Kategori"); ?>
<?php navLink("kategori", "tambah", "➕ Tambah Kategori"); ?>
</nav>
