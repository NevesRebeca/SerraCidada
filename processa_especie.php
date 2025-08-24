<?php
session_start();
include_once("conexao.php");

if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}

// Pegando os dados do formulário
$nome_comum = $_POST['nome_comum'] ?? '';
$nome_cientifico = $_POST['nome_cientifico'] ?? '';
$categoria = $_POST['categoria'] ?? '';
$localizacao = $_POST['localizacao'] ?? '';
$observacoes = $_POST['observacoes'] ?? '';
$idade = $_POST['idade'] ?? '';
$sexo = $_POST['sexo'] ?? 'Desconhecido';
$data_foto = $_POST['data_foto'] ?? null;
$hora_foto = $_POST['hora_foto'] ?? null;
$id_usuario = $_SESSION['id_usuario'];

// Upload da imagem
$imagem = '';
if (!empty($_FILES['imagem']['name']) && $_FILES['imagem']['error'] == 0) {
    $imagem = time() . '_' . basename($_FILES['imagem']['name']);
    move_uploaded_file($_FILES['imagem']['tmp_name'], 'uploads/' . $imagem);
}

// Upload do som
$som = '';
if (!empty($_FILES['som']['name']) && $_FILES['som']['error'] == 0) {
    $som = time() . '_' . basename($_FILES['som']['name']);
    move_uploaded_file($_FILES['som']['tmp_name'], 'uploads/' . $som);
}

// INSERÇÃO - TABELA PUBLICAÇÃO
$sql = "INSERT INTO Publicacao (
            DATA_PUBLICACAO, TIPO, TIPO_SERVIVO, NOME_POPULAR, NOME_CIENTIFICO,
            IDADE, SEXO, LOCAL_OBSERVACAO, DATA_FOTO, HORA_FOTO, OBSERVACOES, STATUS, ID_USUARIO
        ) VALUES (
            NOW(), 'Cadastro_Especie', ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Nao Verificado', ?
        )";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "sssssssssi",
    $categoria, $nome_comum, $nome_cientifico,
    $idade, $sexo, $localizacao,
    $data_foto, $hora_foto, $observacoes, $id_usuario
);

if (mysqli_stmt_execute($stmt)) {
    $id_publicacao = mysqli_insert_id($conn);

    // Inserir na tabela Cadastro_Especie
    $sql2 = "INSERT INTO Cadastro_Especie (ID, FOTO, SOM) VALUES (?, ?, ?)";
    $stmt2 = mysqli_prepare($conn, $sql2);
    mysqli_stmt_bind_param($stmt2, "iss", $id_publicacao, $imagem, $som);
    mysqli_stmt_execute($stmt2);
}

header("Location: especie.php");
exit();
?>
