<?php
// Conexão com o banco usando PDO. Os dados vêm do .env (nada fixo no código).
require_once __DIR__ . '/env.php';

$host  = $_ENV['DB_HOST'] ?? 'localhost';
$porta = $_ENV['DB_PORT'] ?? '3306';
$banco = $_ENV['DB_NAME'] ?? '';
$user  = $_ENV['DB_USER'] ?? '';
$senha = $_ENV['DB_PASS'] ?? '';

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$porta;dbname=$banco;charset=utf8mb4",
        $user,
        $senha,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die('Erro ao conectar no banco. Confira se o MySQL está ligado no XAMPP, se o schema.sql foi importado e se o .env está certo.');
}
