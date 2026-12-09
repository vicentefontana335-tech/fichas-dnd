<?php
session_start();
// Cambia estos datos por los de tu servidor MySQL.
const DB_HOST = 'localhost';
const DB_NAME = 'dnd_fichas';
const DB_USER = 'root';
const DB_PASS = '';

function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }

    return $pdo;
}

function usuario_actual(): ?array
{
    return $_SESSION['usuario'] ?? null;
}

function exigir_login(): array
{
    $usuario = usuario_actual();
    if (!$usuario) {
        header('Location: login.php');
        exit;
    }
    return $usuario;
}

function cerrar_sesion(): void
{
    $_SESSION = [];
    session_destroy();
}
