<?php
include "conexao.php";

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: listar_visitantes.php");
    exit;
}

// Pega os dados atuais do membro
$sql = "SELECT * FROM visitantes WHERE id = $id";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) == 0) {
    echo "Membro não encontrado.";
    exit;
}

$dados = mysqli_fetch_assoc($result);
?>

<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8" />
  <title>Editar Visitante</title>
  <link href="css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<div class="container mt-4">
  <h1>Editar Visitante</h1>

  <form action="editar_script.php" method="POST" enctype="multipart/form-data">

    <input type="hidden" name="id" value="<?= $dados['id'] ?>">

    <div class="mb-3">
      <label for="nome" class="form-label">Nome completo</label>
      <input type="text" id="nome" name="nome" class="form-control" value="<?= htmlspecialchars($dados['nome']) ?>" required>
    </div>

    <div class="mb-3">
      <label for="cpf" class="form-label">CPF</label>
      <input type="text" id="cpf" name="cpf" class="form-control" value="<?= htmlspecialchars($dados['cpf']) ?>" required>
    </div>

    <button type="submit" class="btn btn-primary">Salvar Alterações</button>
    <a href="lista.php" class="btn btn-secondary">Cancelar</a>
  </form>
</div>
<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>