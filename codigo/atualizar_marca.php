<?php require_once "verificar_sessao.php"; ?>
<?php

require_once "conexao.php";

$idmarca = $_POST['idmarca'];
$nome = $_POST['nome'];
$descricao = $_POST['descricao'];

$sql = "UPDATE marcas
        SET nome = ?, descricao = ?
        WHERE idmarca = ?";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "ssi", $nome, $descricao, $idmarca);

mysqli_stmt_execute($comando);

header("Location: listar_marcas.php");

?>
