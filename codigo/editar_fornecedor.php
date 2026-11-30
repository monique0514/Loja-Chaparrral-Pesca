<?php require_once "verificar_sessao.php"; ?>
<?php

require_once "conexao.php";

$idfornecedor = $_GET['idfornecedor'];

$sql = "SELECT * FROM fornecedores WHERE idfornecedor = ?";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "i", $idfornecedor);

mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);

$fornecedor = mysqli_fetch_assoc($resultado);

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta charset="UTF-8">
    <title>Editar Fornecedor</title>
</head>

<body>

    <h2>Editar Fornecedor</h2>

    <form action="atualizar_fornecedor.php" method="post">

        <input type="hidden" name="idfornecedor"
        value="<?php echo $fornecedor['idfornecedor']; ?>">

        Nome: <br>
        <input type="text" name="nome"
        value="<?php echo $fornecedor['nome']; ?>" required>
        <br><br>

        Telefone: <br>
        <input type="text" name="telefone"
        value="<?php echo $fornecedor['telefone']; ?>">
        <br><br>

        E-mail: <br>
        <input type="email" name="email"
        value="<?php echo $fornecedor['email']; ?>">
        <br><br>

        Endereço: <br>
        <input type="text" name="endereco"
        value="<?php echo $fornecedor['endereco']; ?>">
        <br><br>

        <input type="submit" value="Atualizar">

    </form>

    <br>

    <a href="principal.php">Voltar</a>

</body>

</html>
