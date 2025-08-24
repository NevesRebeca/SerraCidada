<?php
session_start();
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="Login.css" />
  <title>Serra Cidadã</title>
</head>

<body>
  <div class="container">
    <h1 class="titulo">Serra Cidadã</h1>
    <div class="login-form">
      <h2>Login</h2>

      <?php
      if (isset($_SESSION['erro'])) {
        echo "<p style='color: red;'>" . $_SESSION['erro'] . "</p>";
        unset($_SESSION['erro']);
      }
      ?>

      <form action="valida_login.php" method="POST">
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required />

        <label for="senha">Senha:</label>
        <input type="password" id="senha" name="senha" required />

        <button type="submit">Entrar</button>
      </form>

      <p class="cadastro">
        Não tem uma conta? <a href="cadastro.php">Cadastre-se</a>
      </p>
    </div>
  </div>
</body>

</html>
