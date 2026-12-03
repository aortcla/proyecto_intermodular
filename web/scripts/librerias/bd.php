<?php

function conectar(): PDO
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    $dsn = "mysql:host=" . getenv('DB_HOST') . ";dbname=" . getenv('DB_NAME') . ";charset=utf8mb4";

    for ($i = 0; $i < 15; $i++) {
        try {
            $pdo = new PDO($dsn, getenv('DB_USER'), getenv('DB_PASS'), [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]);
            break;
        } catch (PDOException $e) {
            sleep(2);
        }
    }
    if ($pdo === null) {
        die('No se pudo conectar con la base de datos');
    }

    if ($pdo->query("SELECT COUNT(*) FROM usuarios")->fetchColumn() == 0) {
        $st = $pdo->prepare("INSERT INTO usuarios (username, password) VALUES (?, ?)");
        $st->execute(['admin', password_hash('admin123', PASSWORD_DEFAULT)]);
    }

    return $pdo;
}
