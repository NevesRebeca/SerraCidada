 <?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
  header("Location: Login.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Atropelamentos - Serra Cidadã</title>
  <link rel="stylesheet" href="especie.css">
  <link rel="stylesheet" href="atropelamento.css">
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

  <main>
    <button class="btn-cadastrar">Registrar atropelamento</button>

    <section class="tabela-container">
      <table class="atrop-table">
        <thead>
          <tr>
            <th>Espécie</th>
            <th>Data</th>
            <th>Local</th>
            <th>Foto</th>
            <th>Saiba Mais</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>Quati (Nasua nasua)</td>
            <td>12/06/2025</td>
            <td>Avenida Brasil Tâmega</td>
            <td class="texto-oculto"> Restrito </td>
            <td><a href="#" class="btn-saiba">Saiba Mais</a></td>
          </tr>
          <tr>
            <td>Tamanduá-mirim (Tamandua tetradactyla)</td>
            <td>05/05/2025</td>
            <td>Rodovia Akira Hashimoto</td>
            <td class="texto-oculto"> Restrito </td>
            <td><a href="#" class="btn-saiba">Saiba Mais</a></td>
          </tr>
          <tr>
            <td>Jacu (Penelope obscura)</td>
            <td>28/04/2025</td>
            <td>Estrada do Japi</td>
            <td class="texto-oculto"> Restrito </td>
            <td><a href="#" class="btn-saiba">Saiba Mais</a></td>
          </tr>
        </tbody>
      </table>
    </section>
  </main>
</body>
</html>