<?php require_once "verificar_sessao.php"; ?>

<?php
require_once "conexao.php";

$pesquisa = trim($_GET['pesquisa'] ?? '');
$sql = "SELECT * FROM produtos WHERE nome LIKE ? ORDER BY idproduto DESC";
$comando = mysqli_prepare($conexao, $sql);
$termo = "%" . $pesquisa . "%";
mysqli_stmt_bind_param($comando, "s", $termo);
mysqli_stmt_execute($comando);
$resultado = mysqli_stmt_get_result($comando);

if (!$resultado) {
    die("Erro ao listar produtos: " . mysqli_error($conexao));
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Produtos - Chaparral Pesca</title>

    <style>
        body {
            background-color: #e8eee9;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 1000px;
            margin: 30px auto;
            padding: 25px;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0px 4px 12px #00000030;
            overflow-x: auto;
        }

        h1 {
            color: #17452c;
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th {
            background-color: #17452c;
            color: white;
        }

        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: center;
        }

        tr:nth-child(even) {
            background-color: #f2f5f2;
        }

        a {
            color: #17452c;
            text-decoration: none;
        }

        .botao {
            display: inline-block;
            background-color: #d6a72c;
            color: white;
            padding: 10px 15px;
            border-radius: 6px;
            margin-top: 20px;
        }

        .botao:hover {
            background-color: #b58b20;
        }

        .vazio {
            text-align: center;
            padding: 20px;
        }
    </style>

</head>

<body>

<div class="container">

    <h1>Chaparral Pesca</h1>

    <h3>Produtos Cadastrados</h3>
    <form method="get" class="mb-3"><input type="text" name="pesquisa" placeholder="Pesquisar produto" value="<?php echo htmlspecialchars($pesquisa); ?>"><button type="submit">Pesquisar</button> <a href="listar_produto.php">Limpar</a></form>

    <table>

        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Descrição</th>
            <th>Preço</th>
            <th>Estoque</th>
            <th>Foto</th>
            <th>Destaque</th>
            <th>Ações</th>
        </tr>

        <?php if (mysqli_num_rows($resultado) > 0) { ?>

            <?php while ($produto = mysqli_fetch_assoc($resultado)) { ?>

                <tr>
                    <td><?php echo htmlspecialchars($produto['idproduto']); ?></td>

                    <td><?php echo htmlspecialchars($produto['nome']); ?></td>

                    <td><?php echo htmlspecialchars($produto['descricao']); ?></td>

                    <td>R$ <?php echo number_format((float)$produto['preco'], 2, ',', '.'); ?></td>

                    <td><?php echo htmlspecialchars($produto['estoque']); ?></td>

                    <td>
                        <?php if (!empty($produto['foto'])) { ?><img src="uploads/<?php echo rawurlencode($produto['foto']); ?>" width="70" alt="Foto do produto"><?php } else { echo 'Sem foto'; } ?>
                    </td>

                    <td><?php echo htmlspecialchars($produto['destaque']); ?></td>

                    <td>
                        <a href="editar_produto.php?idproduto=<?php echo urlencode($produto['idproduto']); ?>">
                            Editar
                        </a>
                    </td>
                </tr>

            <?php } ?>

        <?php } else { ?>

            <tr>
                <td colspan="8" class="vazio">
                    Nenhum produto cadastrado.
                </td>
            </tr>

        <?php } ?>

    </table>

    <a href="form_produto.php" class="botao">
        Cadastrar Produto
    </a>

    <a href="principal.php" class="botao">
        Voltar ao Menu
    </a>

</div>

</body>
</html>
