<?php
include "conexao.php";

$id = isset($_GET['id']) ? (int) $_GET['id'] : null;

if (!$id) {
    header("Location: listar_visitantes.php");
    exit;
}

// Apaga o registro
$sql_del = "DELETE FROM visitantes WHERE id = $id";

if (mysqli_query($conn, $sql_del)) {
    header("Location: listar_visitantes.php?msg=excluido");
    exit;
} else {
    echo "Erro ao excluir: " . mysqli_error($conn);
}
