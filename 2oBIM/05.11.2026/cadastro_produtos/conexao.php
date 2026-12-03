<?php
// Configuração padrão de um MySQL/MariaDB local (XAMPP).
function conectarBanco(): PDO
{
    $host = '127.0.0.1';
    $banco = 'loja';
    $usuario = 'root';
    $senha = '';

    $dsn = "mysql:host=$host;dbname=$banco;charset=utf8mb4";

    return new PDO($dsn, $usuario, $senha, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
}
