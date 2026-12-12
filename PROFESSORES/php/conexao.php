<?php

$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "lumi_professor";

$conexao = new mysqli(
    $host,
    $usuario,
    $senha,
    $banco
);

if ($conexao->connect_error) {
    die("Erro na conexão com o banco: " . $conexao->connect_error);
}

// Corrige automaticamente bancos criados/importados de forma parcial
// (tabelas ausentes, sem PRIMARY KEY ou sem AUTO_INCREMENT).
require_once __DIR__ . '/esquema.php';
lumi_garantir_esquema($conexao);

?>