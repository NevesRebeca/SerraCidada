<?php
session_start();
include 'conexao.php';

$nome = $_POST['nome'];
$cidade = $_POST['cidade'];
$email = $_POST['email'];
$senha = $_POST['senha'];
$confirmarSenha = $_POST['confirmarSenha'];
$nivel = $_POST['nivel'];
$formacao = $_POST['formacao'] ?? null;
$documento = $_FILES['documento'] ?? null;

if ($senha !== $confirmarSenha) {
    $_SESSION['erro'] = "As senhas não coincidem.";
    header("Location: cadastro.php");
    exit;
}

// Verifica se e-mail já existe
$stmt = $conn->prepare("SELECT ID FROM Usuario WHERE EMAIL = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    $_SESSION['erro'] = "Este e-mail já está cadastrado.";
    header("Location: cadastro.php");
    exit;
}

// Insere usuário
$stmt = $conn->prepare("INSERT INTO Usuario (NOME, EMAIL, SENHA, CIDADE) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $nome, $email, $senha, $cidade); // Em produção, use hash na senha
$stmt->execute();
$usuario_id = $stmt->insert_id;

// Se for especialista, insere na tabela Especialista
if ($nivel === 'especialista') {
    $caminhoDocumento = null;
    if ($documento && $documento['error'] === UPLOAD_ERR_OK) {
        $extensao = pathinfo($documento['name'], PATHINFO_EXTENSION);
        $nomeArquivo = uniqid() . "." . $extensao;
        $caminhoDocumento = "uploads/" . $nomeArquivo;
        move_uploaded_file($documento['tmp_name'], $caminhoDocumento);
    }

    $stmtEsp = $conn->prepare("INSERT INTO Especialista (ID, FORMACAO, DOCUMENTO_COMPROVANTE) VALUES (?, ?, ?)");
    $stmtEsp->bind_param("iss", $usuario_id, $formacao, $caminhoDocumento);
    $stmtEsp->execute();
}

$_SESSION['sucesso'] = "Cadastro realizado com sucesso! Faça login para continuar.";
header("Location: login.php");
exit;
