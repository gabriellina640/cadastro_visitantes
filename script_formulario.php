<?php  
include "conexao.php"; 
error_reporting(E_ALL);
ini_set('display_errors', 1);
$nome = $_POST ['nome'];
$cpf = $_POST ['cpf'];

$sql = "INSERT INTO visitantes (nome,cpf) VALUES ('$nome', '$cpf')";

if (mysqli_query($conn, $sql)) {
    header("Location: formulario.php?sucesso=1");
    exit;
} else {
    echo "Erro ao cadastrar: " . mysqli_error($conn);
}

        ?>