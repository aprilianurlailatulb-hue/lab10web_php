<?php
$q   = trim($_GET["q"] ?? "");
$kat = (int)($_GET["kategori"] ?? 0);
$hal = max(1, (int)($_GET["hal"] ?? 1));
$per = 6;

// Filter dinamis (nilai tetap lewat prepared statement)
$where = []; $types = ""; $params = [];
if ($q !== "") {
    $where[] = "(a.judul LIKE ? OR a.isi LIKE ?)";
    $like = "%" . $q . "%";
    $types .= "ss"; $params[] = $like; $params[] = $like;
}
if ($kat > 0) {
    $where[] = "a.kategori_id = ?";
    $types .= "i"; $params[] = $kat;
}
$w = $where ? "WHERE " . implode(" AND ", $where) : "";

$total    = (int)$db->getOne("SELECT COUNT(*) AS n FROM artikel a $w", $types, $params)["n"];
$halTotal = max(1, (int)ceil($total / $per));
$hal      = min($hal, $halTotal);
$offset   = ($hal - 1) * $per;

$rows = $db->getAll(
    "SELECT a.id, a.judul, a.isi, a.status, a.tag, a.created_at, k.nama AS kategori
     FROM artikel a LEFT JOIN kategori k ON k.id = a.kategori_id
     $w ORDER BY a.id DESC LIMIT ? OFFSET ?",
    $types . "ii", array_merge($params, [$per, $offset])
);

$st = $db->getOne("SELECT COUNT(*) AS total, SUM(status='terbit') AS terbit, SUM(status='draft') AS draft FROM artikel");
$jmlKat = (int)$db->getOne("SELECT COUNT(*) AS n FROM kategori")["n"];
$opsiKat = $db->getAll("SELECT id, nama FROM kategori ORDER BY nama");

function urlHal($n, $q, $kat) {
    $qs = http_build_query(["q" => $q !== "" ? $q : null, "kategori" => $kat ?: null, "hal" => $n]);
    return BASE_URL . "/artikel/index?" . $qs;
}
?>
<div class="page-title">
  <h2>Daftar Artikel</h2>
  <a class="btn" href="<?= BASE_URL ?>/artikel/tambah">➕ Tambah Artikel</a>
</div>

<div class="stats">
  <div class="stat"><b><?= (int)$st["total"] ?></b><span>Total artikel</span></div>
  <div class="stat ok"><b><?= (int)$st["terbit"] ?></b><span>Terbit</span></div>
  <div class="stat warn"><b><?= (int)$st["draft"] ?></b><span>Draft</span></div>
  <div class="stat cy"><b><?= $jmlKat ?></b><span>Kategori</span></div>
</div>

<form class="toolbar" method="get" action="<?= BASE_URL ?>/artikel/index">
  <input type="text" name="q" value="<?= e($q) ?>" placeholder="🔍 Cari judul atau isi artikel...">
  <select name="kategori">
    <option value="0">Semua kategori</option>
    <?php foreach ($opsiKat as $k): ?>
    <option value="<?= (int)$k["id"] ?>" <?= $kat === (int)$k["id"] ? "selected" : "" ?>><?= e($k["nama"]) ?></option>
    <?php endforeach; ?>
  </select>
  <button class="btn" type="submit">Cari</button>
  <?php if ($q !== "" || $kat): ?><a class="btn gray" href="<?= BASE_URL ?>/artikel/index">Reset</a><?php endif; ?>
</form>

<p class="sub">Menampilkan <?= count($rows) ?> dari <?= $total ?> artikel (halaman <?= $hal ?>/<?= $halTotal ?>)</p>

<div class="artikel">
<?php if (!$rows): ?>
  <div class="card empty">Tidak ada artikel yang cocok.</div>
<?php endif; ?>
<?php foreach ($rows as $r): ?>
  <article class="post <?= e($r["status"]) ?>">
    <div class="meta">
      <span class="badge"><?= e($r["kategori"] ?? "Tanpa kategori") ?></span>
      <span class="badge <?= e($r["status"]) ?>"><?= e(ucfirst($r["status"])) ?></span>
      <?php foreach (array_filter(explode(",", $r["tag"])) as $t): ?>
        <span class="badge tag">#<?= e($t) ?></span>
      <?php endforeach; ?>
      <span>🕒 <?= e(date("d M Y", strtotime($r["created_at"]))) ?></span>
    </div>
    <h3><?= e($r["judul"]) ?></h3>
    <p><?= e(mb_strimwidth($r["isi"], 0, 170, "...")) ?></p>
    <div class="actions">
      <a class="btn sm" href="<?= BASE_URL ?>/artikel/ubah?id=<?= (int)$r["id"] ?>">✏️ Ubah</a>
      <form class="inline" method="post" action="<?= BASE_URL ?>/artikel/hapus" onsubmit="return confirm('Hapus artikel ini?')">
        <input type="hidden" name="id" value="<?= (int)$r["id"] ?>">
        <button class="btn sm red" type="submit">🗑️ Hapus</button>
      </form>
    </div>
  </article>
<?php endforeach; ?>
</div>

<?php if ($halTotal > 1): ?>
<div class="pager">
  <?php if ($hal > 1): ?><a href="<?= e(urlHal($hal - 1, $q, $kat)) ?>">‹ Sebelumnya</a><?php endif; ?>
  <?php for ($i = 1; $i <= $halTotal; $i++): ?>
    <?php if ($i === $hal): ?><span class="cur"><?= $i ?></span>
    <?php else: ?><a href="<?= e(urlHal($i, $q, $kat)) ?>"><?= $i ?></a><?php endif; ?>
  <?php endfor; ?>
  <?php if ($hal < $halTotal): ?><a href="<?= e(urlHal($hal + 1, $q, $kat)) ?>">Berikutnya ›</a><?php endif; ?>
</div>
<?php endif; ?>
