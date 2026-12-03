<?php
require __DIR__ . '/../../scripts/librerias/sesion.php';
require __DIR__ . '/../../scripts/librerias/bd.php';
require __DIR__ . '/../../scripts/librerias/validacion.php';
exigirLogin();

$pdo = conectar();
$focas = $pdo->query("SELECT * FROM focas ORDER BY fecha_ingreso DESC")->fetchAll(PDO::FETCH_ASSOC);

$titulo = 'Listado de focas';
include __DIR__ . '/../../cabecera.php';
?>
<h2>Focas en el refugio</h2>
<table>
  <tr>
    <th>ID</th><th>Nombre</th><th>Especie</th><th>Ingreso</th>
    <th>Estado</th><th>Observaciones</th><th>Acciones</th>
  </tr>
  <?php foreach ($focas as $f): ?>
  <tr>
    <td><?= $f['id'] ?></td>
    <td><?= e($f['nombre']) ?></td>
    <td><?= e($f['especie']) ?></td>
    <td><?= e($f['fecha_ingreso']) ?></td>
    <td><?= e($f['estado']) ?></td>
    <td><?= e($f['observaciones']) ?></td>
    <td>
      <a href="modificar.php?id=<?= $f['id'] ?>">Modificar</a>
      <a href="borrar.php?id=<?= $f['id'] ?>" onclick="return confirm('¿Borrar esta foca?')">Borrar</a>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
<?php include __DIR__ . '/../../pie.php'; ?>
