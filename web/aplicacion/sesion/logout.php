<?php
require __DIR__ . '/../../scripts/librerias/sesion.php';
session_destroy();
header('Location: /aplicacion/sesion/login.php');
exit;
