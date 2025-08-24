<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "SerraCidada");
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// Dados do formulário
$usuario_id = $_SESSION['usuario_id'];
$tipo_servivo = $_POST['tipo_servivo'];
$nome_popular = $_POST['nome_popular'];
$local = $_POST['local'];
$data_foto = $_POST['data_foto'];
$hora_foto = $_POST['hora_foto'];
$observacoes = $_POST['observacoes'];

// Upload da imagem
$foto_privada = null;
if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $pasta_destino = 'uploads/';
    if (!is_dir($pasta_destino)) {
        mkdir($pasta_destino, 0777, true);
    }
    $nome_arquivo = uniqid() . '-' . basename($_FILES['foto']['name']);
    $caminho_final = $pasta_destino . $nome_arquivo;

    if (move_uploaded_file($_FILES['foto']['tmp_name'], $caminho_final)) {
        $foto_privada = $caminho_final;
    } else {
        die("Erro ao salvar a imagem.");
    }
}

// Inserir na tabela Publicacao
$sql_pub = "INSERT INTO Publicacao (
    DATA_PUBLICACAO, TIPO, TIPO_SERVIVO, NOME_POPULAR,
    LOCAL_OBSERVACAO, DATA_FOTO, HORA_FOTO, OBSERVACOES, STATUS, ID_USUARIO
) VALUES (
    NOW(), 'Atropelamento', ?, ?, ?, ?, ?, ?, 'Nao Verificado', ?
)";
$stmt = $conn->prepare($sql_pub);
$stmt->bind_param("ssssssi", $tipo_servivo, $nome_popular, $local, $data_foto, $hora_foto, $observacoes, $usuario_id);
$stmt->execute();

$publicacao_id = $stmt->insert_id;
$stmt->close();

// Inserir na tabela Atropelamento
$sql_atrop = "INSERT INTO Atropelamento (ID, FOTO_PRIVADA) VALUES (?, ?)";
$stmt = $conn->prepare($sql_atrop);
$stmt->bind_param("is", $publicacao_id, $foto_privada);
$stmt->execute();
$stmt->close();

$conn->close();

// Redirecionar de volta
header("Location: atropelamento.php?sucesso=1");
exit();
?>