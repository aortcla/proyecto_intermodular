<?php

require __DIR__ . '/scripts/librerias/sesion.php';

if (isset($_SESSION['usuario'])) {
    header('Location: /aplicacion/focas/index.php');
} else {
    header('Location: /aplicacion/sesion/login.php');
}
exit;
