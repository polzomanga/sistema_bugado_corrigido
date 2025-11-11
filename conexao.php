<?php
// Conexão com o banco de dados
$host = "localhost";
$user = "root";
// Configuração da senha
$pass = "root";
$db   = "manutencao";

// Ajuste no nome da variável
$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Erro na conexão: " . mysqli_connect_error());
}
?>