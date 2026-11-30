<?php require_once "verificar_sessao.php"; ?>
<?php

require_once "conexao.php";

$idproduto = $_GET['idproduto'];

$sql = "DELETE FROM produtos WHERE idproduto = ?";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "i", $idproduto);

if (mysqli_stmt_execute($comando)) {
    header("Location: listar_produto.php");
    exit;
} else {
    echo "Não foi possível excluir o produto.";
    echo "<br>Ele pode estar relacionado a alguma venda.";
    echo "<br><a href='listar_produto.php'>Voltar</a>";
}

?>
