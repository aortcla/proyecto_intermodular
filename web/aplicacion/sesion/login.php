<?php
require __DIR__ . '/../../scripts/librerias/sesion.php';
require __DIR__ . '/../../scripts/librerias/bd.php';
require __DIR__ . '/../../scripts/librerias/validacion.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo = conectar();
    $st = $pdo->prepare("SELECT * FROM usuarios WHERE username = ?");
    $st->execute([$_POST['username'] ?? '']);
    $u = $st->fetch(PDO::FETCH_ASSOC);

    if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['usuario'] = $u['username'];
        header('Location: /aplicacion/focas/index.php');
        exit;
    }
    $error = 'Usuario o contraseña incorrectos';
}

$titulo = 'Iniciar sesión';
include __DIR__ . '/../../cabecera.php';
?>
<section class="login">
  <h2>Iniciar sesión</h2>
  <?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
  <form method="post">
    <input name="username" placeholder="Usuario" required>
    <input name="password" type="password" placeholder="Contraseña" required>
    <button>Entrar</button>
  </form>
</section>
<?php include __DIR__ . '/../../pie.php'; ?>
