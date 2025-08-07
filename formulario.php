<?php include "conexao.php"; 
error_reporting(E_ALL);
ini_set('display_errors', 1);?>
<!doctype html>
<html lang="pt-br">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cadastro</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body>
    <div class="container mt-4">
        <div class="row">
            <div class="col">
                <h1>Cadastro</h1>
 <?php if (isset($_GET['sucesso'])): ?>
        <div class="alert alert-success">
            Visitante cadastrado com sucesso!
        </div>
    <?php endif; ?>
                <form action="script_formulario.php" method="POST" enctype="multipart/form-data">

                    <div class="form-group mb-3">
                        <label for="nome">Nome completo</label>
                        <input type="text" class="form-control" id="nome" name="nome" placeholder="Digite o nome" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="cpf">CPF</label>
                        <input type="text" class="form-control" id="cpf" name="cpf" placeholder="Digite o CPF" required>
                    </div>

               <input type="submit" class="btn btn-success" value="Enviar"><br><br>
                <a href="listar_visitantes.php" class="btn btn-success">Ver lista de Visitantes</a>

               </form>
            </div>
        </div>
    </div>
    


    <script src="js/bootstrap.bundle.min.js"></script>
  </body>
</html>
