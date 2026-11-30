<?php require_once "verificar_sessao.php"; ?>
<?php
require_once "conexao.php";
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta charset="UTF-8">
    <title>Registrar Venda</title>
</head>

<body>

    <h2>Registrar Venda</h2>

    <form action="salvar_venda.php" method="post">

        Cliente: <br>
        <select name="idcliente" required>

            <option value="">Selecione um cliente</option>

            <?php
            $sql = "SELECT * FROM clientes";
            $comando = mysqli_prepare($conexao, $sql);
            mysqli_stmt_execute($comando);
            $clientes = mysqli_stmt_get_result($comando);

            while ($cliente = mysqli_fetch_assoc($clientes)) {
                echo "<option value='" . $cliente['idcliente'] . "'>"
                    . htmlspecialchars($cliente['nome']) .
                    "</option>";
            }
            ?>

        </select>

        <br><br>

        Produto: <br>
        <select name="idproduto" required>

            <option value="">Selecione um produto</option>

            <?php
            $sql = "SELECT * FROM produtos WHERE estoque > 0";
            $comando = mysqli_prepare($conexao, $sql);
            mysqli_stmt_execute($comando);
            $produtos = mysqli_stmt_get_result($comando);

            while ($produto = mysqli_fetch_assoc($produtos)) {
                echo "<option value='" . $produto['idproduto'] . "'>"
                    . htmlspecialchars($produto['nome']) .
                    " - R$ " . number_format($produto['preco'], 2, ',', '.') .
                    " (Estoque: " . $produto['estoque'] . ")</option>";
            }
            ?>

        </select>

        <br><br>

        Quantidade: <br>
        <input type="number" name="quantidade" min="1" required>

        <br><br>

        <input type="submit" value="Salvar Venda">

    </form>

    <br>

    <a href="principal.php">Voltar</a>

</body>
</html>
