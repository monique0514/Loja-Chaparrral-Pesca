
<?php

require_once "conexao.php";

$sql = "SELECT idusuario, nome, email FROM usuarios";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Listar Usuários</title>
</head>

<body>

    <h2>Usuários Cadastrados</h2>

    <a href="form_usuario.php">Cadastrar Usuário</a>

    <br><br>

    <table border="1">

        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>E-mail</th>
        </tr>

        <?php

        while ($usuario = mysqli_fetch_assoc($resultado)) {

        ?>

        <tr>

            <td><?php echo $usuario['idusuario']; ?></td>

            <td><?php echo htmlspecialchars($usuario['nome']); ?></td>

            <td><?php echo htmlspecialchars($usuario['email']); ?></td>

        </tr>

        <?php
        }
        ?>

    </table>

    <br>

    <a href="principal.php">Voltar</a>

</body>

</html>
