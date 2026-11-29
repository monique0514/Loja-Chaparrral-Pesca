
<?php
require_once "conexao.php";

$idcategoria = $_GET['idcategoria'];
$nome = $_GET['nome'];
$descricao = $_GET['descricao'];

$sql = "UPDATE categorias SET nome = ?, descricao = ? WHERE idcategoria = ?";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "ssi", $nome, $descricao, $idcategoria);

mysqli_stmt_execute($comando);

header("Location: listar_categoria.php");
?>
