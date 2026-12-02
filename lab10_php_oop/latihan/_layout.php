<?php
// Layout bersama halaman latihan (tampilan saja, tidak mengubah logika class)
function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }

function lh_head($judul, $sub = "")
{
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($judul) ?> - Praktikum 10</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<header class="topbar">
  <h1>🧪 <?= h($judul) ?><small>Praktikum 10 - PHP OOP dan Framework Modular</small></h1>
  <a class="home" href="index.php">← Menu Latihan</a>
</header>
<div class="wrap">
<?php if ($sub): ?><p class="sub"><?= h($sub) ?></p><?php endif; ?>
<?php
}

function lh_foot()
{
    ?>
</div>
<footer class="foot">Praktikum Pemrograman Web &middot; PHP OOP dan Framework Modular</footer>
</body>
</html>
<?php
}
