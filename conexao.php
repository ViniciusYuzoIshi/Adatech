<?php
// Configure estas variáveis no ambiente do servidor.
// Em desenvolvimento local, os valores padrão abaixo podem ser ajustados.
$host = getenv('DB_HOST') ?: 'localhost';
$usuario = getenv('DB_USER') ?: 'root';
$senha = getenv('DB_PASS') ?: '';
$banco = getenv('DB_NAME') ?: 'adatech_db';

$conn = new mysqli($host, $usuario, $senha, $banco);
$conn->set_charset('utf8mb4');

if ($conn->connect_error) {
    error_log('Falha na conexão com o banco de dados: ' . $conn->connect_error);
    die('Não foi possível conectar ao banco de dados. Verifique a configuração.');
}
?>
