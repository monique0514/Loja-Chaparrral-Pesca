
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Categoria</title>

    <style>
        body {
            font-family: Arial;
            background-color: #f4f6f8;
            margin: 0;
            padding: 30px;
        }

        .formulario {
            background-color: white;
            width: 400px;
            margin: auto;
            padding: 25px;
            border-radius: 10px;
        }

        h2 {
            text-align: center;
            color: #2c3e50;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            box-sizing: border-box;
        }

        input[type="submit"] {
            background-color: #2c3e50;
            color: white;
            border: none;
            cursor: pointer;
        }

        a {
            display: block;
            text-align: center;
            color: #2c3e50;
        }
    </style>
</head>

<body>

<div class="formulario">

    <h2>Cadastrar Categoria</h2>

    <form action="salvar_categoria.php" method="post">

        Nome:
        <input type="text" name="nome" required>

        Descrição:
        <textarea name="descricao" required></textarea>

        <input type="submit" value="Cadastrar Categoria">

    </form>

    <a href="principal.php">Voltar ao menu</a>

</div>

</body>
</html>
