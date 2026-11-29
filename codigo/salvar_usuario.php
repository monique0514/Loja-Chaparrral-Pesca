
<?php

require_once "conexao.php";

$nome = $_POST['nome'];
$email = $_POST['email'];
$senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

$sql = "INSERT INTO usuarios (nome, email, senha)
        VALUES (?, ?, ?)";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "sss", $nome, $email, $senha);

if (mysqli_stmt_execute($comando)) {
    header("Location: index.php");
    exit;
} else {
    echo "Erro ao cadastrar usuário. Verifique se o e-mail já está cadastrado.";
}

?>
