<?php
session_start();
include_once("conexao.php");

if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET ['id'];

$query = "SELECT * FROM `cadastro_especie` c JOIN publicacao p ON c.ID = p.ID where c.id=". $id;
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saiba Mais - Serra Cidadã</title>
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

  <div id="modalEdicao" class=" ">
        <div class="modal-conteudo grande">
            <a href="especie.php" class="voltar-seta" title="Voltar para espécies">Voltar</a>
            <!-- <?php while ($row = mysqli_fetch_assoc($result)) {?> -->
             <?php if ($_SESSION['id_usuario'] == $row['ID_USUARIO']): ?>  
            <form action="excluir_especie.php" method="post" enctype="multipart/form-data">
              <input type="hidden" name="id_publicacao" value="<?php echo $row['ID']; ?>">
              <input type="submit" value="Excluir" style="background: red">
            </form>  <?php endif; ?>
            <form action="edita_especie.php" method="post" enctype="multipart/form-data">
                <h2>Saiba Mais</h2>

                <label>Nome Comum:
                    <input type="text" name="nome_comum" required value="<?php echo htmlspecialchars($row['NOME_POPULAR']); ?>" <?php if ($_SESSION['id_usuario'] != $row['ID_USUARIO']): ?> disabled <?php endif; ?> >
                </label>

                <label>Nome Científico:
                    <input type="text" name="nome_cientifico" required value="<?php echo htmlspecialchars($row['NOME_CIENTIFICO']); ?>" <?php if ($_SESSION['id_usuario'] != $row['ID_USUARIO']): ?> disabled <?php endif; ?>>
                </label>

                <label>Categoria (Tipo de Ser Vivo):
                    <select name="categoria" required <?php if ($_SESSION['id_usuario'] != $row['ID_USUARIO']): ?> disabled <?php endif; ?>>
                        <option value="ave" <?php if(htmlspecialchars($row['TIPO_SERVIVO']) == "ave"): ?> selected <?php endif; ?> >Ave</option>
                        <option value="mamifero" <?php if(htmlspecialchars($row['TIPO_SERVIVO']) == "mamifero"): ?> selected <?php endif; ?> >Mamífero</option>
                        <option value="reptil" <?php if(htmlspecialchars($row['TIPO_SERVIVO']) == "reptil"): ?> selected <?php endif; ?> >Réptil</option>
                        <option value="anfibio" <?php if(htmlspecialchars($row['TIPO_SERVIVO']) == "anfibio"): ?> selected <?php endif; ?> >Anfíbio</option>
                        <option value="inseto" <?php if(htmlspecialchars($row['TIPO_SERVIVO']) == "inseto"): ?> selected <?php endif; ?> >Inseto</option>
                        <option value="invertebrado" <?php if(htmlspecialchars($row['TIPO_SERVIVO']) == "invertebrado"): ?> selected <?php endif; ?> >Invertebrado</option>
                        <option value="peixe" <?php if(htmlspecialchars($row['TIPO_SERVIVO']) == "peixe"): ?> selected <?php endif; ?> >Peixe</option>
                        <option value="arvore" <?php if(htmlspecialchars($row['TIPO_SERVIVO']) == "arvore"): ?> selected <?php endif; ?> >Árvore</option>
                        <option value="arbusto" <?php if(htmlspecialchars($row['TIPO_SERVIVO']) == "arbusto"): ?> selected <?php endif; ?> >Arbusto</option>
                        <option value="rasteira" <?php if(htmlspecialchars($row['TIPO_SERVIVO']) == "rasteira"): ?> selected <?php endif; ?> >Planta rasteira</option>
                        <option value="nao_identificado" <?php if(htmlspecialchars($row['TIPO_SERVIVO']) == "nao_identificado"): ?> selected <?php endif; ?> >Não identificado</option>
                    </select>
                </label>

                <label>Idade:
                    <input type="text" name="idade" value="<?php echo htmlspecialchars($row['IDADE']); ?>" <?php if ($_SESSION['id_usuario'] != $row['ID_USUARIO']): ?> disabled <?php endif; ?> >
                </label>

                <label>Sexo:
                    <select name="sexo" <?php if ($_SESSION['id_usuario'] != $row['ID_USUARIO']): ?> disabled <?php endif; ?>>
                        <option value="Macho" <?php if(htmlspecialchars($row['SEXO']) == "Macho"): ?> selected <?php endif; ?> >Macho</option>
                        <option value="Fêmea" <?php if(htmlspecialchars($row['SEXO']) == "Fêmea"): ?> selected <?php endif; ?> >Fêmea</option>
                        <option value="Desconhecido" <?php if(htmlspecialchars($row['SEXO']) == "Desconhecido"): ?> selected <?php endif; ?> >Desconhecido</option>
                    </select>
                </label>

                <label>Localização (Local da observação):
                    <input type="text" name="localizacao" required value="<?php echo htmlspecialchars($row['LOCAL_OBSERVACAO']); ?>" <?php if ($_SESSION['id_usuario'] != $row['ID_USUARIO']): ?> disabled <?php endif; ?> >
                </label>

                <label>Data da Foto:
                    <input type="date" name="data_foto" value="<?php echo htmlspecialchars($row['DATA_FOTO']); ?>" <?php if ($_SESSION['id_usuario'] != $row['ID_USUARIO']): ?> disabled <?php endif; ?> >
                </label>

                <label>Hora da Foto:
                    <input type="time" name="hora_foto" value="<?php echo htmlspecialchars($row['HORA_FOTO']); ?>" <?php if ($_SESSION['id_usuario'] != $row['ID_USUARIO']): ?> disabled <?php endif; ?> >
                </label>

                <label>Observações:
                    <textarea name="observacoes" row="3" <?php if ($_SESSION['id_usuario'] != $row['ID_USUARIO']): ?> disabled <?php endif; ?> ><?php echo htmlspecialchars($row['OBSERVACOES']); ?></textarea>
                </label>

                <?php if (!empty($row['FOTO'])) { ?>
                    <img class="imagem-especie" src="uploads/<?php echo $row['FOTO']; ?>" alt="Imagem da espécie">
                <?php } ?>
                <?php if (!empty($row['SOM'])) { ?>
                    <audio controls>
                        <source src="uploads/<?php echo $row['SOM']; ?>" type="audio/mpeg">
                        Seu navegador não suporta o elemento de áudio.
                    </audio>
                <?php } ?>

                 <?php if ($_SESSION['id_usuario'] == $row['ID_USUARIO']): ?>

                <input type="hidden" name="id_publicacao" value="<?php echo $row['ID']; ?>">
                <input type="submit" value="Salvar">
                <?php endif; ?>
             <?php } ?>
            </form>
        </div>
    </div>

  </body>
</html>