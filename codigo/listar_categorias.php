<?php require_once "verificar_sessao.php"; ?>
<?php
require_once "conexao.php";

$sql = "SELECT * FROM categorias ORDER BY idcategoria DESC";
$resultado = mysqli_query($conexao, $sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Listar Categorias</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f2f2f2;
            padding: 40px;
        }

        .container {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px #ccc;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
        }

        th {
            background-color: #198754 !important;
            color: white !important;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Lista de Categorias</h2>

    <div class="mb-3">
        <a href="form_categoria.php" class="btn btn-success">
            + Nova Categoria
        </a>
    </div>

    <table class="table table-bordered table-striped">

        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Descrição</th>
                <th>Ações</th>
            </tr>
        </thead>

        <tbody>

            <?php while ($categoria = mysqli_fetch_array($resultado)) { ?>

            <tr>
                <td><?php echo $categoria['idcategoria']; ?></td>

                <td><?php echo $categoria['nome']; ?></td>

                <td><?php echo $categoria['descricao']; ?></td>

                <td>
                    <a href="editar_categoria.php?idcategoria=<?php echo $categoria['idcategoria']; ?>"
                    class="btn btn-primary btn-sm">
                        Editar
                    </a>
                </td>
            </tr>

            <?php } ?>

        </tbody>

    </table>

</div>

</body>
</html>
