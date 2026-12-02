<?php
// Latihan 3 - baca, tambah, hapus user dengan prepared statement
require_once __DIR__ . '/_layout.php';
require_once __DIR__ . '/../class/Database.php';

$pesan = ""; $ok = true;
try {
    $db = new Database();
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (isset($_POST["hapus"])) {
            $ok = $db->deleteUser((int)$_POST["hapus"]);
            $pesan = $ok ? "User berhasil dihapus." : "User tidak ditemukan.";
        } else {
            $nama = trim($_POST["nama"] ?? "");
            $email = trim($_POST["email"] ?? "");
            if ($nama !== "" && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                try {
                    $ok = $db->insertUser($nama, $email);
                    $pesan = $ok ? "User berhasil ditambahkan." : "Gagal menambah user.";
                } catch (RuntimeException $e) {
                    $ok = false; $pesan = "Gagal menambah user (email mungkin sudah terdaftar).";
                }
            } else {
                $ok = false; $pesan = "Nama wajib diisi dan email harus valid.";
            }
        }
    }
    $users = $db->getAllUsers();
} catch (RuntimeException $e) {
    $ok = false; $pesan = $e->getMessage(); $users = [];
}

lh_head("Latihan 3 - CRUD Users", "Semua operasi memakai prepared statement.");
?>
<?php if ($pesan): ?><div class="alert <?= $ok ? "ok" : "fail" ?>"><?= h($pesan) ?></div><?php endif; ?>

<div class="card" style="margin-bottom:18px">
  <h3>➕ Tambah User</h3>
  <form method="post" class="toolbar" style="margin:0">
    <input type="text" name="nama" placeholder="Nama" required>
    <input type="email" name="email" placeholder="Email" required style="flex:1;min-width:160px;padding:10px 12px;border:1.5px solid var(--line);border-radius:10px;font:inherit">
    <button class="btn" type="submit">Tambah</button>
  </form>
  <p class="sub" style="margin:10px 0 0">Uji karakter khusus, misalnya: <code>O'Brien"; DROP TABLE users;--</code></p>
</div>

<div class="tbl"><table>
<tr><th>ID</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>
<?php if (!$users): ?><tr><td colspan="4" class="empty">Belum ada user.</td></tr><?php endif; ?>
<?php foreach ($users as $u): ?>
<tr>
  <td><?= (int)$u["id"] ?></td><td><?= h($u["nama"]) ?></td><td><?= h($u["email"]) ?></td>
  <td><form method="post" class="inline" onsubmit="return confirm('Hapus user ini?')">
      <button class="btn sm red" name="hapus" value="<?= (int)$u["id"] ?>">🗑️ Hapus</button></form></td>
</tr>
<?php endforeach; ?>
</table></div>
<?php lh_foot(); ?>
