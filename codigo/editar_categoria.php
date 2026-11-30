<?php require_once "verificar_sessao.php"; ?>
<?php
require_once "conexao.php";

$idcategoria = $_GET['idcategoria'];

$sql = "SELECT * FROM categorias WHERE idcategoria = ?";
$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "i", $idcategoria);
mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);
$categoria = mysqli_fetch_array($resultado);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Categoria</title>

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

    <h2>Editar Categoria</h2>

    <form action="atualizar_categoria.php" method="POST">

        <input type="hidden" name="idcategoria"
        value="<?php echo $categoria['idcategoria']; ?>">

        <label class="form-label">Nome da categoria:</label>

        <input type="text" name="nome" class="form-control"
        value="<?php echo $categoria['nome']; ?>" required>

        <br>

        <label class="form-label">Descrição:</label>

        <textarea name="descricao" class="form-control"
        rows="4"><?php echo $categoria['descricao']; ?></textarea>

        <br>

        <button type="submit" class="btn btn-primary w-100">
            Atualizar Categoria
        </button>

    </form>

</div>

</body>
</html>
