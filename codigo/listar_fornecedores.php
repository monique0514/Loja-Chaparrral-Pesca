<?php require_once "verificar_sessao.php"; ?>
<?php

require_once "conexao.php";

$sql = "SELECT * FROM fornecedores";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta charset="UTF-8">
    <title>Listar Fornecedores</title>
</head>

<body>

    <h2>Fornecedores Cadastrados</h2>

    <a href="form_fornecedor.php">Cadastrar Fornecedor</a>

    <br><br>

    <table border="1">

        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Telefone</th>
            <th>E-mail</th>
            <th>Endereço</th>
            <th>Ação</th>
        </tr>

        <?php

        while ($fornecedor = mysqli_fetch_assoc($resultado)) {

        ?>

        <tr>
            <td><?php echo $fornecedor['idfornecedor']; ?></td>
            <td><?php echo $fornecedor['nome']; ?></td>
            <td><?php echo $fornecedor['telefone']; ?></td>
            <td><?php echo $fornecedor['email']; ?></td>
            <td><?php echo $fornecedor['endereco']; ?></td>

            <td>
                <a href="editar_fornecedor.php?idfornecedor=<?php echo $fornecedor['idfornecedor']; ?>">
                    Editar
                </a>
            </td>
        </tr>

        <?php
        }
        ?>

    </table>

    <br>

    <a href="principal.php">Voltar</a>

</body>

</html>
