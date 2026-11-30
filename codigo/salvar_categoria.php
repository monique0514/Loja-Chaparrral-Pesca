
<?php

require_once "verificar_sessao.php";

require_once "conexao.php";

$nome = trim($_POST['nome']);

$descricao = trim($_POST['descricao']);

$sql = "INSERT INTO categorias (nome, descricao) VALUES (?, ?)";

$c = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($c, "ss", $nome, $descricao);

mysqli_stmt_execute($c);

header("Location: listar_categorias.php");

exit;

?>
