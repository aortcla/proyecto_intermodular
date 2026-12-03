<?php
require __DIR__ . '/../../scripts/librerias/sesion.php';
require __DIR__ . '/../../scripts/librerias/bd.php';
exigirLogin();

$pdo = conectar();
$st = $pdo->prepare("DELETE FROM focas WHERE id = ?");
$st->execute([(int)($_GET['id'] ?? 0)]);
header('Location: index.php');
exit;
