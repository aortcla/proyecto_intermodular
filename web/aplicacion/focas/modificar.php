<?php
require __DIR__ . '/../../scripts/librerias/sesion.php';
require __DIR__ . '/../../scripts/librerias/bd.php';
require __DIR__ . '/../../scripts/librerias/validacion.php';
exigirLogin();

$pdo = conectar();
$id = (int)($_GET['id'] ?? 0);
$errores = [];

$st = $pdo->prepare("SELECT * FROM focas WHERE id = ?");
$st->execute([$id]);
$f = $st->fetch(PDO::FETCH_ASSOC);
if (!$f) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $f = array_merge($f, $_POST);
    $errores = validarFoca($f);

    if (!$errores) {
        $st = $pdo->prepare(
            "UPDATE focas SET nombre=?, especie=?, fecha_ingreso=?, estado=?, observaciones=?
             WHERE id=?"
        );
        $st->execute([$f['nombre'], $f['especie'], $f['fecha_ingreso'], $f['estado'], $f['observaciones'], $id]);
        header('Location: index.php');
        exit;
    }
}

$titulo = 'Modificar foca';
include __DIR__ . '/../../cabecera.php';
?>
<h2>Modificar foca</h2>
<?php foreach ($errores as $err): ?><p class="error"><?= e($err) ?></p><?php endforeach; ?>
<form method="post">
  <input name="nombre" value="<?= e($f['nombre']) ?>" required>
  <input name="especie" value="<?= e($f['especie']) ?>" required>
  <input name="fecha_ingreso" type="date" value="<?= e($f['fecha_ingreso']) ?>" required>
  <select name="estado">
    <?php foreach (estadosFoca() as $est): ?>
      <option value="<?= e($est) ?>" <?= $f['estado'] === $est ? 'selected' : '' ?>><?= e($est) ?></option>
    <?php endforeach; ?>
  </select>
  <textarea name="observaciones"><?= e($f['observaciones']) ?></textarea>
  <button>Actualizar</button>
</form>
<?php include __DIR__ . '/../../pie.php'; ?>
