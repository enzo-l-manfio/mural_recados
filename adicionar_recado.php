<?php
// Detalhes da conexão
$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "mini_blog_db";

// Estabelecer conexão
$conexao = new mysqli($servidor, $usuario, $senha, $banco);

if ($conexao->connect_error) {
    die("Falha na conexão: " . $conexao->connect_error);
}

// Receber dados do formulário
$autor = $_POST['autor'];
$mensagem = $_POST['mensagem'];

// Preparar e executar a query
$sql = "INSERT INTO recados (autor, mensagem, data_publicacao) VALUES (?, ?, current_timestamp())";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("ss", $autor, $mensagem);
$stmt->execute();

// Redirecionar de volta para a página principal
header("Location: index.php");
exit();

$conexao->close();
?>