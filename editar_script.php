<?php
include "conexao.php";

// Dados do formulário
$id = $_POST['id'];
$nome = $_POST['nome'];
$cpf = $_POST['cpf'];


// Monta a query de atualização
$sql = "UPDATE visitantes SET
    nome = '$nome',
    cpf = '$cpf'
    WHERE id = $id";

// Executa
if (mysqli_query($conn, $sql)) {
    header("Location: listar_visitantes.php?msg=editado");
    exit;
} else {
    echo "Erro ao atualizar: " . mysqli_error($conn);
}