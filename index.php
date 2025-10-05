<?php
// Detalhes da conexão com o banco de dados do XAMPP
$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "mini_blog_db";

// 1. Tentar estabelecer a conexão
$conexao = new mysqli($servidor, $usuario, $senha, $banco);

// Checar se a conexão falhou
if ($conexao->connect_error) {
    die("Falha na conexão: " . $conexao->connect_error);
}

// 2. Escrever a query SQL
$sql = "SELECT * FROM recados ORDER BY data_publicacao DESC";

// 3. Executar a query
$resultado = $conexao->query($sql);

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Produtos</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 50%; border-collapse: collapse; }
        th, td { border: 1px solid #dddddd; text-align: left; padding: 8px; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <header>
    <h1>Mural de Recados</h1>
    </header>
    <main>
    <h2>Recados</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Autor</th>
            <th>Recado</th>
            <th>Data de Publicação</th>
        </tr>
        <?php
        // 4. Processar e exibir os resultados
        if ($resultado->num_rows > 0) {
            // Loop para percorrer cada linha (produto) retornada
            while($linha = $resultado->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $linha["id"] . "</td>";
                echo "<td>" . $linha["autor"] . "</td>";
                echo "<td>" . $linha["mensagem"] . "</td>";
                echo "<td> " . $linha["data_publicacao"] . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='3'>Nenhum produto encontrado</td></tr>";
        }
        ?>
    </table>
    <h3>Escrever Recado:</h3>
    <form method="POST" action="adicionar_recado.php">
        <input type="text" name="autor" placeholder="Autor"> <br><br>
        <textarea name="mensagem" placeholder="Recado"></textarea> <br><br>
        <button type="submit">Publicar Recado</button>
    </form>
    </main>
    
    <?php
    // 5. Fechar a conexão
    $conexao->close();
    ?>
</body>
</html>