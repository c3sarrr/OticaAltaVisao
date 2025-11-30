<?php
$host = 'localhost';
$usuario = 'root';
$senha = ''; // Padrão do XAMPP é vazio
$banco = 'otica_alta_visao';

$conn = new mysqli($host, $usuario, $senha, $banco);

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// Define charset para aceitar acentos corretamente
$conn->set_charset("utf8mb4");
?>
