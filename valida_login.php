<?php
session_start();
include 'conexao.php';

$email = $_POST['email'];
$senha = $_POST['senha'];

$sql = "SELECT * FROM Usuario WHERE EMAIL = ? AND SENHA = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $email, $senha);
$stmt->execute();
$result = $stmt->get_result();

if ($usuario = $result->fetch_assoc()) {
    $_SESSION['id_usuario'] = $usuario['ID'];
    $_SESSION['nome_usuario'] = $usuario['NOME'];

    $sqlEsp = "SELECT * FROM Especialista WHERE ID = ?";
    $stmtEsp = $conn->prepare($sqlEsp);
    $stmtEsp->bind_param("i", $usuario['ID']);
    $stmtEsp->execute();
    $resultEsp = $stmtEsp->get_result();

    $_SESSION['tipo_usuario'] = $resultEsp->num_rows > 0 ? 'especialista' : 'comum';

    header("Location: inicio.php"); 
} else {
    $_SESSION['erro'] = "E-mail ou senha inválidos.";
    header("Location: Login.php");
}


