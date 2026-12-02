<?php
$rows = $db->getAll(
    "SELECT k.id, k.nama, COUNT(a.id) AS jumlah
     FROM kategori k LEFT JOIN artikel a ON a.kategori_id = k.id
     GROUP BY k.id, k.nama ORDER BY k.id"
);
?>
<div class="page-title"><h2>Daftar Kategori</h2>
<a class="btn" href="<?= BASE_URL ?>/kategori/tambah">➕ Tambah Kategori</a></div>
<div class="tbl"><table>
<tr><th>No</th><th>Nama</th><th>Jumlah Artikel</th><th>Aksi</th></tr>
<?php if (!$rows): ?><tr><td colspan="4">Belum ada kategori.</td></tr><?php endif; ?>
<?php foreach ($rows as $i => $r): ?>
<tr>
  <td><?= $i + 1 ?></td>
  <td><?= e($r["nama"]) ?></td>
  <td><?= (int)$r["jumlah"] ?></td>
  <td>
    <a class="btn sm" href="<?= BASE_URL ?>/kategori/ubah?id=<?= (int)$r["id"] ?>">Ubah</a>
    <form class="inline" method="post" action="<?= BASE_URL ?>/kategori/hapus"
          onsubmit="return confirm('Hapus kategori ini?')">
      <input type="hidden" name="id" value="<?= (int)$r["id"] ?>">
      <button class="btn sm red" type="submit">Hapus</button>
    </form>
  </td>
</tr>
<?php endforeach; ?>
</table></div>
