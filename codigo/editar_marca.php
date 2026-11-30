<?php require_once "verificar_sessao.php"; ?>
<?php

require_once "conexao.php";

$idmarca = $_GET['idmarca'];

$sql = "SELECT * FROM marcas WHERE idmarca = ?";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "i", $idmarca);

mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);

$marca = mysqli_fetch_assoc($resultado);

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta charset="UTF-8">
    <title>Editar Marca</title>
</head>

<body>

    <h2>Editar Marca</h2>

    <form action="atualizar_marca.php" method="post">

        <input type="hidden" name="idmarca"
        value="<?php echo $marca['idmarca']; ?>">

        Nome da Marca: <br>
        <input type="text" name="nome"
        value="<?php echo $marca['nome']; ?>" required>
        <br><br>

        Descrição: <br>
        <textarea name="descricao"><?php echo $marca['descricao']; ?></textarea>
        <br><br>

        <input type="submit" value="Atualizar">

    </form>

    <br>

    <a href="listar_marcas.php">Voltar</a>

</body>

</html>
