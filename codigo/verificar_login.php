
<?php

session_start();

require_once "conexao.php";


$email = trim($_POST['email'] ?? '');

$senha = $_POST['senha'] ?? '';


$sql = "SELECT idusuario, nome, email, senha FROM usuarios WHERE email = ?";


$comando = mysqli_prepare($conexao, $sql);


mysqli_stmt_bind_param(
    $comando,
    "s",
    $email
);


mysqli_stmt_execute($comando);


$resultado = mysqli_stmt_get_result($comando);


$usuario = mysqli_fetch_assoc($resultado);


if ($usuario && password_verify($senha, $usuario['senha'])) {

    session_regenerate_id(true);

    $_SESSION['idusuario'] = $usuario['idusuario'];

    $_SESSION['nome'] = $usuario['nome'];

    $_SESSION['email'] = $usuario['email'];


    header("Location: principal.php");

    exit;

}


header("Location: index.php?erro=login");

exit;

?>
