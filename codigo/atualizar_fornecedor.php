<?php require_once "verificar_sessao.php"; ?>
<?php

require_once "conexao.php";

$idfornecedor = $_POST['idfornecedor'];
$nome = $_POST['nome'];
$telefone = $_POST['telefone'];
$email = $_POST['email'];
$endereco = $_POST['endereco'];

$sql = "UPDATE fornecedores
        SET nome = ?, telefone = ?, email = ?, endereco = ?
        WHERE idfornecedor = ?";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "ssssi", $nome, $telefone, $email, $endereco, $idfornecedor);

mysqli_stmt_execute($comando);

header("Location: listar_fornecedores.php");

?>
