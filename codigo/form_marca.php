
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Marcas</title>
</head>

<body>

    <h2>Cadastro de Marcas</h2>

    <form action="salvar_marca.php" method="post">

        Nome da Marca: <br>
        <input type="text" name="nome" required>
        <br><br>

        Descrição: <br>
        <textarea name="descricao"></textarea>
        <br><br>

        <input type="submit" value="Salvar">

    </form>

    <br>

    <a href="principal.php">Voltar</a>

</body>

</html>
