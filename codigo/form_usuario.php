
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Cadastro de Usuário</title>
</head>

<body>

    <h2>Cadastro de Usuário</h2>

    <form action="salvar_usuario.php" method="post">

        Nome: <br>
        <input type="text" name="nome" required>
        <br><br>

        E-mail: <br>
        <input type="email" name="email" required>
        <br><br>

        Senha: <br>
        <input type="password" name="senha" required>
        <br><br>

        <input type="submit" value="Cadastrar">

    </form>

    <br>

    <a href="index.php">Voltar ao login</a>

</body>
</html>
