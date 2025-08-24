<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sobre - Serra Cidadã</title>
  <link rel="stylesheet" href="inicio.css">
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
      <!-- Conectar ao banco depois -->
    </aside>

    <section class="destaque" style="padding: 20px; overflow-y: auto; height: auto; min-height: 300px;">
      <h2 style="color: #2c6e49;">Sobre o Projeto</h2>
      <p style="text-align: justify; line-height: 1.8; max-width: 800px; margin: 0 auto;">
        O projeto Serra Cidadã teve início na Faculdade de Tecnologia Deputado Ary Fossen, por meio da colaboração entre alunos e professores dos cursos de Gestão Ambiental e Análise e Desenvolvimento de Sistemas.<br><br>

        Desenvolvido com foco na preservação da biodiversidade da Serra do Japi, o sistema busca atender às demandas ambientais dessa importante região, que abrange os municípios de Jundiaí, Cabreúva, Pirapora do Bom Jesus e Cajamar.<br><br>

        Com uma área de 354 km², a Serra do Japi é considerada uma das últimas grandes extensões de floresta contínua no estado de São Paulo, representando um patrimônio ambiental de grande relevância.<br><br>

        O objetivo do site é incentivar a participação popular na coleta e compartilhamento de informações sobre a região, colaborando com a construção de um acervo de dados mais rico e acessível.<br><br>

        A iniciativa visa promover o conhecimento científico e comunitário sobre a Serra, aproximando a população local e pesquisadores da realidade ambiental desses municípios, onde ainda há escassez de informações organizadas sobre a área.
      </p>
    </section>

    <aside class="estatisticas direita">
      <!-- Conectar ao banco depois -->
    </aside>
  </main>
</body>

</html>