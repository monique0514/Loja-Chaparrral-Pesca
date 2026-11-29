
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Fornecedores</title>
</head>

<body>

    <h2>Cadastro de Fornecedores</h2>

    <form action="salvar_fornecedor.php" method="post">

        Nome: <br>
        <input type="text" name="nome" required>
        <br><br>

        Telefone: <br>
        <input type="text" name="telefone">
        <br><br>

        E-mail: <br>
        <input type="email" name="email">
        <br><br>

        Endereço: <br>
        <input type="text" name="endereco">
        <br><br>

        <input type="submit" value="Salvar">

    </form>

    <br>

    <a href="principal.php">Voltar</a>

</body>

</html>
