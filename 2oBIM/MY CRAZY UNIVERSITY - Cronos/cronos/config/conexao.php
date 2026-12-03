<?php
// Copie conexao.local.exemplo.php para conexao.local.php e informe suas credenciais.
function banco(): PDO {
    static $pdo = null;
    if ($pdo !== null) return $pdo;
    $config = require __DIR__ . '/conexao.local.exemplo.php';
    if (is_file(__DIR__ . '/conexao.local.php')) {
        $config = require __DIR__ . '/conexao.local.php';
    }
    try {
        $pdo = new PDO(
            "mysql:host={$config['host']};port={$config['port']};dbname={$config['dbname']};charset=utf8mb4",
            $config['user'], $config['password'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
        return $pdo;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        http_response_code(503);
        exit('Não foi possível conectar ao banco. Confira o serviço MySQL, o driver pdo_mysql e config/conexao.local.php.');
    }
}
