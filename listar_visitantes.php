<?php 
include "conexao.php"; 

$busca = $_GET['busca'] ?? '';
$busca = mysqli_real_escape_string($conn, $busca); // limpa o input para evitar SQL Injection

if ($busca != '') {
    $sql = "SELECT * FROM visitantes WHERE nome LIKE '%$busca%' OR cpf LIKE '%$busca%' ORDER BY nome";
} else {
    $sql = "SELECT * FROM visitantes ORDER BY nome";
}

$resultado = mysqli_query($conn, $sql);
?>

<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Lista de Membros</title>
  <link href="css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">

  <h1>Lista de Visitantes</h1>
  <?php if (isset($_GET['msg']) && $_GET['msg'] == 'excluido'): ?>
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    Visitante excluído com sucesso!
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
  </div>
<?php endif; ?>


  <!-- Form de busca -->
  <form method="GET" class="mb-3" action="listar_visitantes.php">
    <div class="input-group">
      <input type="text" name="busca" class="form-control" placeholder="Buscar" value="<?php echo htmlspecialchars($busca); ?>">
      <button class="btn btn-outline-primary" type="submit">Buscar</button>
      <a href="listar_visitantes.php" class="btn btn-outline-secondary">Limpar</a>
    </div>
  </form>

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>Nome</th>
        <th>CPF</th>
        <th>Ações</th>
      </tr>
    </thead>
    <tbody>
      <?php
      if (mysqli_num_rows($resultado) > 0) {
          while ($linha = mysqli_fetch_assoc($resultado)) {
              echo "<tr>";
              echo "<td>" . htmlspecialchars($linha['nome']) . "</td>";
              echo "<td>" . htmlspecialchars($linha['cpf']) . "</td>";
              echo "<td>
                      <a href='editar.php?id=" . $linha['id'] . "' class='btn btn-sm btn-warning mb-1'>Editar</a>
                      <a href='excluir.php?id=" . $linha['id'] . "' class='btn btn-sm btn-danger' onclick=\"return confirm('Tem certeza que deseja excluir este visitante?');\">Excluir</a>
                    </td>";
              echo "</tr>";
          }
      } else {
          echo "<tr><td colspan='3' class='text-center'>Nenhum registro encontrado.</td></tr>";
      }
      ?>
    </tbody>
  </table>

  <a href="formulario.php" class="btn btn-success">Voltar ao Cadastro</a>
</div>

<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
