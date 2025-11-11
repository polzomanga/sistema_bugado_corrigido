<?php
require_once 'conexao.php';

if (!isset($_GET['id'])) {
    die('ID não informado');
}

$id = $_GET['id'];

// Execução da exclusão do registro
$sql = "DELETE FROM clientes WHERE id = $id";
mysqli_query($conn, $sql);

// Redirecionamento após a operação
header('Location: index.php');
exit;
?>