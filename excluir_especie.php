<?php
session_start();
include_once("conexao.php");

if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}

// Pegando o id da publicação
$id_publicacao = $_POST['id_publicacao'];

echo $id_publicacao;

// Exclui na tabela Cadastro
$sql = "DELETE FROM Cadastro_Especie WHERE ID=?";

echo $sql;

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id_publicacao);

if (mysqli_stmt_execute($stmt)) {
    // Exclui na tabela Publicação
    $sql2 = "DELETE FROM Publicacao WHERE ID = ?;";
    echo $sql2;
    $stmt2 = mysqli_prepare($conn, $sql2);
    mysqli_stmt_bind_param($stmt2, "i", $id_publicacao);
    mysqli_stmt_execute($stmt2);
}

header("Location: especie.php");
exit();
?>
