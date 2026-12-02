<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Aplikasi Modular PHP</title>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
</head>
<body>
<header class="topbar">
  <h1>📚 Aplikasi Modular PHP<small>Praktikum 10 - PHP OOP dan Framework Modular</small></h1>
  <a class="home" href="<?= BASE_URL ?>/latihan/">← Menu Latihan</a>
</header>
<div class="layout">
<?php include __DIR__ . "/sidebar.php"; ?>
<main>
<?php
if (!empty($_SESSION["flash"])) {
    $f = $_SESSION["flash"]; unset($_SESSION["flash"]);
    echo '<div class="alert ' . e($f["type"]) . '">' . e($f["msg"]) . '</div>';
}
?>
