<?php
require_once __DIR__ . "/scripts/librerias/validacion.php";
$titulo = $titulo ?? 'Refugio de focas';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titulo) ?> - Refugio de focas</title>
  <link rel="stylesheet" href="/estilos/base.css">
</head>
<body>
<header>
  <h1>🦭 Refugio de focas</h1>
  <?php if (isset($_SESSION['usuario'])): ?>
  <nav>
    <a href="/aplicacion/focas/index.php">Listado</a>
    <a href="/aplicacion/focas/insertar.php">Nueva foca</a>
    <span>Hola, <?= e($_SESSION['usuario']) ?> |
      <a href="/aplicacion/sesion/logout.php">Cerrar sesión</a></span>
  </nav>
  <?php endif; ?>
</header>
<main>
