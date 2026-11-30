<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

if (!isset($_SESSION['idusuario'])) {
    die("Você precisa estar logado para registrar uma venda.");
}

$idcliente = (int) $_POST['idcliente'];
$idproduto = (int) $_POST['idproduto'];
$quantidade = (int) $_POST['quantidade'];
$idusuario = (int) $_SESSION['idusuario'];

if ($quantidade <= 0) {
    die("Quantidade inválida.");
}

mysqli_begin_transaction($conexao);

try {

    $sql = "SELECT preco, estoque FROM produtos
            WHERE idproduto = ? FOR UPDATE";

    $comando = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($comando, "i", $idproduto);
    mysqli_stmt_execute($comando);

    $resultado = mysqli_stmt_get_result($comando);
    $produto = mysqli_fetch_assoc($resultado);

    if (!$produto) {
        throw new Exception("Produto não encontrado.");
    }

    if ($quantidade > $produto['estoque']) {
        throw new Exception("Estoque insuficiente.");
    }

    $valor_total = $produto['preco'] * $quantidade;

    $sql = "INSERT INTO vendas
            (quantidade, valor_total, idcliente, idproduto, idusuario)
            VALUES (?, ?, ?, ?, ?)";

    $comando = mysqli_prepare($conexao, $sql);

    mysqli_stmt_bind_param(
        $comando,
        "idiii",
        $quantidade,
        $valor_total,
        $idcliente,
        $idproduto,
        $idusuario
    );

    mysqli_stmt_execute($comando);

    $sql = "UPDATE produtos
            SET estoque = estoque - ?
            WHERE idproduto = ?";

    $comando = mysqli_prepare($conexao, $sql);

    mysqli_stmt_bind_param($comando, "ii", $quantidade, $idproduto);
    mysqli_stmt_execute($comando);

    mysqli_commit($conexao);

    header("Location: listar_vendas.php");
    exit;

} catch (Exception $erro) {

    mysqli_rollback($conexao);

    echo $erro->getMessage();
    echo "<br><a href='form_venda.php'>Voltar</a>";

}

?>
