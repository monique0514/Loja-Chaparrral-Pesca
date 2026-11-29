
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Categoria</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f2f2f2;
            padding: 40px;
        }

        .formulario {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            max-width: 500px;
            margin: auto;
            box-shadow: 0 0 10px #ccc;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
        }
    </style>
</head>

<body>

<div class="formulario">

    <h2>Cadastrar Categoria</h2>

    <form action="salvar_categoria.php" method="POST">

        <label class="form-label">Nome da categoria:</label>
        <input type="text" name="nome" class="form-control" required>

        <br>

        <label class="form-label">Descrição:</label>
        <textarea name="descricao" class="form-control" rows="4"></textarea>

        <br>

        <button type="submit" class="btn btn-success w-100">
            Salvar Categoria
        </button>

    </form>

</div>

</body>
</html>
