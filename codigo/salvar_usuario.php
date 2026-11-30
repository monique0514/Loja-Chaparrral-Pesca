
<?php

require_once "conexao.php";

$nome = trim($_POST['nome'] ?? '');

$email = trim($_POST['email'] ?? '');

$senha = $_POST['senha'] ?? '';


if (
    $nome === '' ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    strlen($senha) < 6
) {

    die("Preencha os dados corretamente. <a href='form_usuario.php'>Voltar</a>");

}


$hash = password_hash($senha, PASSWORD_DEFAULT);


$sql = "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)";


$comando = mysqli_prepare($conexao, $sql);


mysqli_stmt_bind_param(
    $comando,
    "sss",
    $nome,
    $email,
    $hash
);


if (mysqli_stmt_execute($comando)) {

    header("Location: index.php?cadastro=ok");

    exit;

}


die("Não foi possível cadastrar. Talvez esse e-mail já esteja cadastrado. <a href='form_usuario.php'>Voltar</a>");

?>
