<?php require_once "verificar_sessao.php"; ?>
<?php
require_once "conexao.php";
$id=(int)$_POST['idcategoria']; $nome=trim($_POST['nome']); $descricao=trim($_POST['descricao']);
$sql="UPDATE categorias SET nome=?, descricao=? WHERE idcategoria=?"; $c=mysqli_prepare($conexao,$sql); mysqli_stmt_bind_param($c,"ssi",$nome,$descricao,$id); mysqli_stmt_execute($c); header("Location: listar_categorias.php"); exit;
?>