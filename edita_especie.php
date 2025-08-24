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
$id_publicacao = $_POST['id_publicacao'];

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

// Atualizar na tabela Publicacao - EDITAR
$sql = "UPDATE Publicacao SET TIPO_SERVIVO=?, NOME_POPULAR=?, NOME_CIENTIFICO=?, IDADE=?, SEXO=?, LOCAL_OBSERVACAO=?, DATA_FOTO=?, HORA_FOTO=?, OBSERVACOES=?
WHERE ID = ?;";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "sssssssssi",
    $categoria, $nome_comum, $nome_cientifico,
    $idade, $sexo, $localizacao,
    $data_foto, $hora_foto, $observacoes, $id_publicacao
);

 if (mysqli_stmt_execute($stmt)) {
        header("Location: especie.php");
        exit();
 }
?>
