<?php
session_start();

function exigirLogin(): void
{
    if (!isset($_SESSION['usuario'])) {
        header('Location: /aplicacion/sesion/login.php');
        exit;
    }
}
