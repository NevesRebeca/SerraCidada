<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Contato - Serra Cidadã</title>
  <link rel="stylesheet" href="inicio.css" />
</head>

<body>
  <header class="topo">
    <div class="info-principal">
      <h1 class="titulo">Serra Cidadã</h1>
      <p class="descricao">
        Contribua com a biodiversidade da Serra do Japi registrando espécies e compartilhando conhecimento com a comunidade.
      </p>
    </div>
    <div class="acesso">
  <?php if (isset($_SESSION['nome_usuario'])): ?>
    <span class="bem-vindo">Bem-vindo, <?php echo htmlspecialchars($_SESSION['nome_usuario']); ?></span>
    <a href="notificacoes.php" class="icone-notificacao" title="Notificações">🔔</a>
    <a href="logout.php" class="botao-sair">Sair</a>
  <?php else: ?>
    <a href="login.php" class="botao-login">Login</a>
    <a href="cadastro.php" class="botao-cadastro">Cadastro</a>
  <?php endif; ?>
</div>

  </header>

  <nav class="menu">
    <ul>
      <li><a href="inicio.php">Início</a></li>
      <li><a href="especie.php">Espécies</a></li>
      <li><a href="atropelamento.php">Atropelamentos</a></li>
      <li><a href="sobre.php">Sobre</a></li>
      <li><a href="contato.php">Contato</a></li>
    </ul>
  </nav>

  <main class="conteudo">
    <aside class="estatisticas esquerda">
    </aside>

    <section class="destaque" style="padding: 30px; font-size: 16px; line-height: 1.6;">
      <h2>Desenvolvedores</h2>
      <p><strong>Rebeca Rocha Neves</strong><br>
        E-mail: <a href="mailto:rebeca.neves@fatec.sp.gov.br">rebeca.neves@fatec.sp.gov.br</a></p>

      <p><strong>Samantha Cirillo</strong><br>
        E-mail: <a href="mailto:samantha.cirillo@fatec.sp.gov.br">samantha.cirillo@fatec.sp.gov.br</a></p>
    </section>

    <aside class="estatisticas direita">
    </aside>
  </main>
</body>

</html>