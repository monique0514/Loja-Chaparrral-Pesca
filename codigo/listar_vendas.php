<?php require_once "verificar_sessao.php"; ?>
<?php

require_once "conexao.php";

$sql = "SELECT
            vendas.idvenda,
            vendas.data_venda,
            vendas.quantidade,
            vendas.valor_total,
            clientes.nome AS cliente,
            produtos.nome AS produto,
            usuarios.nome AS usuario
        FROM vendas
        INNER JOIN clientes
            ON vendas.idcliente = clientes.idcliente
        INNER JOIN produtos
            ON vendas.idproduto = produtos.idproduto
        INNER JOIN usuarios
            ON vendas.idusuario = usuarios.idusuario
        ORDER BY vendas.idvenda DESC";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta charset="UTF-8">
    <title>Listar Vendas</title>
</head>

<body>

    <h2>Vendas Realizadas</h2>

    <a href="form_venda.php">Registrar Nova Venda</a>

    <br><br>

    <table border="1">

        <tr>
            <th>ID</th>
            <th>Data</th>
            <th>Cliente</th>
            <th>Produto</th>
            <th>Quantidade</th>
            <th>Valor Total</th>
            <th>Vendedor</th>
        </tr>

        <?php

        while ($venda = mysqli_fetch_assoc($resultado)) {

        ?>

        <tr>

            <td><?php echo $venda['idvenda']; ?></td>

            <td><?php echo $venda['data_venda']; ?></td>

            <td><?php echo htmlspecialchars($venda['cliente']); ?></td>

            <td><?php echo htmlspecialchars($venda['produto']); ?></td>

            <td><?php echo $venda['quantidade']; ?></td>

            <td>
                R$ <?php echo number_format($venda['valor_total'], 2, ',', '.'); ?>
            </td>

            <td><?php echo htmlspecialchars($venda['usuario']); ?></td>

        </tr>

        <?php
        }
        ?>

    </table>

    <br>

    <a href="principal.php">Voltar</a>

</body>
</html>
