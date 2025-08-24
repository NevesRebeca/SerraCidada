<?php
session_start();
include_once("conexao.php");

if (!isset($_SESSION['id_usuario'])) {
    header("Location: Login.php");
    exit();
}

$id_usuario = $_SESSION['id_usuario'];
$tipo_usuario = $_SESSION['tipo_usuario'];
$nome_usuario = $_SESSION['nome_usuario'];

// Filtro de categoria - CONSULTA
$categoriaSelecionada = isset($_GET['categoria']) ? $_GET['categoria'] : '';

$query = "SELECT 
            p.*,
            p.id AS identificacao,
            u.NOME AS nome_usuario, 
            ce.FOTO AS imagem, 
            ce.SOM AS som
          FROM Publicacao p
          JOIN Usuario u ON p.ID_USUARIO = u.ID
          JOIN Cadastro_Especie ce ON p.ID = ce.ID
          WHERE p.TIPO = 'Cadastro_Especie'";

if (!empty($categoriaSelecionada) && $categoriaSelecionada !== 'todas') {
    $categoriaSelecionada = mysqli_real_escape_string($conn, $categoriaSelecionada);
    $query .= " AND p.TIPO_SERVIVO = '" . $categoriaSelecionada . "'";
}

$query .= " ORDER BY p.DATA_PUBLICACAO DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espécies - Serra Cidadã</title>
    <link rel="stylesheet" href="especie.css">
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
            <form method="GET" action="especie.php">
                <label for="categoria"><strong>Filtrar por Categoria:</strong></label>
                <select name="categoria" id="categoria" onchange="this.form.submit()">
                    <option value="todas">Todas</option>
                    <option value="ave" <?php if ($categoriaSelecionada == 'ave') echo 'selected'; ?>>Ave</option>
                    <option value="mamifero" <?php if ($categoriaSelecionada == 'mamifero') echo 'selected'; ?>>Mamífero</option>
                    <option value="reptil" <?php if ($categoriaSelecionada == 'reptil') echo 'selected'; ?>>Réptil</option>
                    <option value="anfibio" <?php if ($categoriaSelecionada == 'anfibio') echo 'selected'; ?>>Anfíbio</option>
                    <option value="inseto" <?php if ($categoriaSelecionada == 'inseto') echo 'selected'; ?>>Inseto</option>
                    <option value="invertebrado" <?php if ($categoriaSelecionada == 'invertebrado') echo 'selected'; ?>>Invertebrado</option>
                    <option value="peixe" <?php if ($categoriaSelecionada == 'peixe') echo 'selected'; ?>>Peixe</option>
                    <option value="arvore" <?php if ($categoriaSelecionada == 'arvore') echo 'selected'; ?>>Árvore</option>
                    <option value="arbusto" <?php if ($categoriaSelecionada == 'arbusto') echo 'selected'; ?>>Arbusto</option>
                    <option value="rasteira" <?php if ($categoriaSelecionada == 'rasteira') echo 'selected'; ?>>Planta rasteira</option>
                    <option value="nao_identificado" <?php if ($categoriaSelecionada == 'nao_identificado') echo 'selected'; ?>>Não identificado</option>
                </select>
            </form>
        </aside>

        <section class="destaque">
            <button id="btnAbrirModal">Cadastrar Espécie</button>
            <div id="feed">
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <div class="publicacao">
                        <div class="usuario-info">
                            <strong><?php echo htmlspecialchars($row['nome_usuario']); ?></strong>
                            <span><?php echo date('d/m/Y H:i', strtotime($row['DATA_PUBLICACAO'])); ?></span>
                        </div>
                        <div class="conteudo">
                            <h3><?php echo htmlspecialchars($row['NOME_POPULAR']); ?> (<?php echo htmlspecialchars($row['NOME_CIENTIFICO']); ?>)</h3>
                            <p><strong>Categoria:</strong> <?php echo htmlspecialchars($row['TIPO_SERVIVO']); ?></p>
                            <p><strong>Localização:</strong> <?php echo htmlspecialchars($row['LOCAL_OBSERVACAO']); ?></p>
                            <p><strong>Descrição:</strong> <?php echo htmlspecialchars($row['OBSERVACOES']); ?></p>
                            <?php if (!empty($row['imagem'])) { ?>
                                <img class="imagem-especie" src="uploads/<?php echo $row['imagem']; ?>" alt="Imagem da espécie">
                            <?php } ?>
                            <?php if (!empty($row['som'])) { ?>
                                <audio controls>
                                    <source src="uploads/<?php echo $row['som']; ?>" type="audio/mpeg">
                                    Seu navegador não suporta o elemento de áudio.
                                </audio>
                            <?php } ?>
                            <!-- <input type="hidden" id="identificacao"> -->
                            <a class="link-saiba-mais" href="saibaMais.php?id=<?php echo $row['identificacao']; ?>">Saiba Mais</a>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </section>
    </main>

    <div id="modalCadastro" class="modal">
        <div class="modal-conteudo grande">
            <span class="fechar">&times;</span>
            <form action="processa_especie.php" method="post" enctype="multipart/form-data">
                <h2>Cadastrar Nova Espécie</h2>

                <label>Nome Comum:
                    <input type="text" name="nome_comum" required>
                </label>

                <label>Nome Científico:
                    <input type="text" name="nome_cientifico" required>
                </label>

                <label>Categoria (Tipo de Ser Vivo):
                    <select name="categoria" required>
                        <option value="ave">Ave</option>
                        <option value="mamifero">Mamífero</option>
                        <option value="reptil">Réptil</option>
                        <option value="anfibio">Anfíbio</option>
                        <option value="inseto">Inseto</option>
                        <option value="invertebrado">Invertebrado</option>
                        <option value="peixe">Peixe</option>
                        <option value="arvore">Árvore</option>
                        <option value="arbusto">Arbusto</option>
                        <option value="rasteira">Planta rasteira</option>
                        <option value="nao_identificado">Não identificado</option>
                    </select>
                </label>

                <label>Idade:
                    <input type="text" name="idade">
                </label>

                <label>Sexo:
                    <select name="sexo">
                        <option value="Macho">Macho</option>
                        <option value="Fêmea">Fêmea</option>
                        <option value="Desconhecido">Desconhecido</option>
                    </select>
                </label>

                <label>Localização (Local da observação):
                    <input type="text" name="localizacao" required>
                </label>

                <label>Data da Foto:
                    <input type="date" name="data_foto">
                </label>

                <label>Hora da Foto:
                    <input type="time" name="hora_foto">
                </label>

                <label>Observações:
                    <textarea name="observacoes" rows="3"></textarea>
                </label>

                <label>Imagem:
                    <input type="file" name="imagem" accept="image/*">
                </label>

                <label>Som:
                    <input type="file" name="som" accept="audio/*">
                </label>

                <input type="submit" value="Cadastrar">
            </form>
        </div>
    </div>

    <script>
        const btnAbrirModal = document.getElementById("btnAbrirModal");
        const modal = document.getElementById("modalCadastro");
        
        const spanFechar = document.getElementsByClassName("fechar")[0];

        btnAbrirModal.onclick = function () {
            modal.style.display = "block";
        }

        spanFechar.onclick = function () {
            modal.style.display = "none";
        }

        window.onclick = function (event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
    </script>
</body>
</html>