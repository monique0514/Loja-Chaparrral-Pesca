<?php require_once "verificar_sessao.php"; ?>
<?php

require_once "conexao.php";

$sql = "SELECT * FROM marcas";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta charset="UTF-8">
    <title>Listar Marcas</title>
</head>

<body>

    <h2>Marcas Cadastradas</h2>

    <a href="form_marca.php">Cadastrar Marca</a>

    <br><br>

    <table border="1">

        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Descrição</th>
            <th>Ação</th>
        </tr>

        <?php

        while ($marca = mysqli_fetch_assoc($resultado)) {

        ?>

        <tr>

            <td><?php echo $marca['idmarca']; ?></td>

            <td><?php echo $marca['nome']; ?></td>

            <td><?php echo $marca['descricao']; ?></td>

            <td>
                <a href="editar_marca.php?idmarca=<?php echo $marca['idmarca']; ?>">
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
