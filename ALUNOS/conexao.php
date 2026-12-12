<?php
$host     = 'localhost';
$dbname   = 'lumi_professor';
$usuario  = 'root';
$senha    = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", "$usuario", "$senha");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erro ao conectar com o banco de dados: " . $e->getMessage());
}

// Corrige automaticamente bancos criados/importados de forma parcial
// (tabelas ausentes, sem PRIMARY KEY ou sem AUTO_INCREMENT).
require_once __DIR__ . '/../PROFESSORES/php/esquema.php';
lumi_garantir_esquema_pdo($pdo);
?>