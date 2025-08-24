<?php
session_start();
require_once 'conexao.php'; // conexão com o banco

// Consulta para buscar as estatísticas
$qtdEspecies = 0;
$qtdUsuarios = 0;
// $qtdEspecialistas = 0;

$sqlEstatisticas = "
  SELECT 
    (SELECT COUNT(*) FROM cadastro_especie) AS total_especies,
    (SELECT COUNT(*) FROM usuario) AS total_contribuintes
";
// (SELECT COUNT(*) FROM especialista) AS total_especialistas

$resultEst = $conn->query($sqlEstatisticas);
if ($resultEst && $row = $resultEst->fetch_assoc()) {
  $qtdEspecies = $row['total_especies'];
  $qtdUsuarios = $row['total_contribuintes'];
  // $qtdEspecialistas = $row['total_especialistas'];
}

// Consulta para buscar as espécies
$sql = "
  SELECT 
    p.NOME_POPULAR, 
    p.OBSERVACOES,
    ce.FOTO 
  FROM Publicacao p
  INNER JOIN Cadastro_Especie ce ON p.ID = ce.ID
  WHERE p.TIPO = 'Cadastro_Especie'
  ORDER BY p.DATA_PUBLICACAO DESC
";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Serra Cidadã</title>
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
      <p><strong><?php echo $qtdEspecies; ?></strong><br>Espécies Registradas</p>
      <p><strong><?php echo $qtdUsuarios; ?></strong><br>Contribuintes</p>
      <p id="estatisticas-especialistas-mobile"><strong>
        <!-- <?php echo $qtdEspecialistas; ?> -->
         2
      </strong><br>Especialistas Cadastrados</p>
    </aside>

    <section class="destaque">
      <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <div class="registro-especie">
          <h3><?php echo htmlspecialchars($row['NOME_POPULAR']); ?></h3>
          <?php if (!empty($row['FOTO'])): ?>
            <img width="100%" src="uploads/<?php echo htmlspecialchars($row['FOTO']); ?>" alt="Foto da espécie">
          <?php endif; ?>
          <p><?php echo htmlspecialchars($row['OBSERVACOES']); ?></p>
        </div>
      <?php } ?>
    </section>

    <aside class="estatisticas direita" id="estatistica-especialistas">
      <p><strong>2</strong><br>Especialistas Cadastrados</p>
    </aside>
  </main>
</body>
</html>

