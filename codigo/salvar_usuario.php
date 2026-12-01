<?php

require_once "verificar_sessao.php";
require_once "conexao.php";

// Receber os dados do formulário
$username = trim($_POST['username'] ?? '');
$nome = trim($_POST['nome'] ?? '');
$email = trim($_POST['email'] ?? '');
$senha = $_POST['senha'] ?? '';
$foto = $_POST['foto'] ?? '';

// Verificar se os campos obrigatórios foram preenchidos
if (
    $username === '' ||
    $nome === '' ||
    $email === '' ||
    $senha === ''
) {
    die("Preencha todos os campos obrigatórios!
    <br>
    <a href='form_usuario.php'>Voltar</a>");
}

// Verificar se o e-mail já está cadastrado
$sql = "SELECT idusuario FROM usuarios WHERE email = ?";

$consulta = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($consulta, "s", $email);

mysqli_stmt_execute($consulta);

$resultado = mysqli_stmt_get_result($consulta);

if (mysqli_num_rows($resultado) > 0) {

    die("
        Este e-mail já está cadastrado!
        <br>
        <a href='form_usuario.php'>Voltar</a>
    ");

}

// Criptografar a senha
$senha_hash = password_hash($senha, PASSWORD_DEFAULT);

// Inserir o usuário no banco de dados
$sql = "INSERT INTO usuarios
        (username, nome, email, senha, foto)
        VALUES (?, ?, ?, ?, ?)";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param(
    $comando,
    "sssss",
    $username,
    $nome,
    $email,
    $senha_hash,
    $foto
);

// Executar o cadastro
if (mysqli_stmt_execute($comando)) {

    header("Location: listar_usuarios.php");
    exit;

} else {

    die("Erro ao cadastrar usuário: " . mysqli_stmt_error($comando));

}

?>
