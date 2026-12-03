<?php
require __DIR__ . '/../../scripts/librerias/sesion.php';
require __DIR__ . '/../../scripts/librerias/bd.php';
require __DIR__ . '/../../scripts/librerias/validacion.php';
exigirLogin();

$errores = [];
$f = ['nombre' => '', 'especie' => '', 'fecha_ingreso' => date('Y-m-d'),
      'estado' => 'Crítico', 'observaciones' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $f = array_merge($f, $_POST);
    $errores = validarFoca($f);

    if (!$errores) {
        $pdo = conectar();
        $st = $pdo->prepare(
            "INSERT INTO focas (nombre, especie, fecha_ingreso, estado, observaciones)
             VALUES (?, ?, ?, ?, ?)"
        );
        $st->execute([$f['nombre'], $f['especie'], $f['fecha_ingreso'], $f['estado'], $f['observaciones']]);
        header('Location: index.php');
        exit;
    }
}

$titulo = 'Nueva foca';
include __DIR__ . '/../../cabecera.php';
?>
<h2>Registrar foca</h2>
<?php foreach ($errores as $err): ?><p class="error"><?= e($err) ?></p><?php endforeach; ?>
<form method="post">
  <input name="nombre" placeholder="Nombre" value="<?= e($f['nombre']) ?>" required>
  <input name="especie" placeholder="Especie (foca común, foca gris...)" value="<?= e($f['especie']) ?>" required>
  <input name="fecha_ingreso" type="date" value="<?= e($f['fecha_ingreso']) ?>" required>
  <select name="estado">
    <?php foreach (estadosFoca() as $est): ?>
      <option value="<?= e($est) ?>" <?= $f['estado'] === $est ? 'selected' : '' ?>><?= e($est) ?></option>
    <?php endforeach; ?>
  </select>
  <textarea name="observaciones" placeholder="Observaciones"><?= e($f['observaciones']) ?></textarea>
  <button>Guardar</button>
</form>
<?php include __DIR__ . '/../../pie.php'; ?>
