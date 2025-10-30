<?php
$localhost = "127.0.0.1";
$usuario = "root";
$senha = "";
$bd = "locadorasoso";

$conn = new mysqli($localhost, $usuario, $senha);

if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

// Cria o banco e seleciona
$conn->query("CREATE DATABASE IF NOT EXISTS $bd");
$conn->select_db($bd);
?>
