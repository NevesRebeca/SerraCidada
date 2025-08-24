<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Cadastro - Serra Cidadã</title>
  <link rel="stylesheet" href="cadastro.css" />
</head>

<body>
  <div class="container">
    <h1>Cadastro</h1>

    <?php if (isset($_SESSION['erro'])): ?>
    <p style="color: red;">
      <?= $_SESSION['erro']; unset($_SESSION['erro']); ?>
    </p>
    <?php elseif (isset($_SESSION['sucesso'])): ?>
    <p style="color: green;">
      <?= $_SESSION['sucesso']; unset($_SESSION['sucesso']); ?>
    </p>
    <?php endif; ?>

    <form method="post" action="processa_cadastro.php" enctype="multipart/form-data">
      <label for="nome">Nome completo</label>
      <input type="text" id="nome" name="nome" required />

      <label for="cidade">Cidade</label>
      <input type="text" id="cidade" name="cidade" required />

      <label for="nivel">Nível de experiência</label>
      <select id="nivel" name="nivel" required onchange="mostrarCamposEspecialista(this.value)">
        <option value="">Selecione</option>
        <option value="cidadao">Sou apenas um cidadão da região</option>
        <option value="especialista">Sou especialista da área</option>
      </select>

      <div id="especialistaCampos" style="display: none;">
        <label for="formacao">Formação</label>
        <input type="text" id="formacao" name="formacao" />

        <label for="documento">Documento comprobatório</label>
        <input type="file" id="documento" name="documento" />
      </div>

      <label for="email">E-mail</label>
      <input type="email" id="email" name="email" required />

      <label for="senha">Senha</label>
      <input type="password" id="senha" name="senha" required />

      <label for="confirmarSenha">Confirmar senha</label>
      <input type="password" id="confirmarSenha" name="confirmarSenha" required />

      <label class="termos">
        <input type="checkbox" name="termos" required />
        Aceito os termos de uso e política de privacidade.
      </label>

      <button type="submit">Cadastrar</button>
    </form>
  </div>

  <script>
    function mostrarCamposEspecialista(valor) {
      document.getElementById("especialistaCampos").style.display =
        valor === "especialista" ? "block" : "none";
    }
  </script>
</body>

</html>