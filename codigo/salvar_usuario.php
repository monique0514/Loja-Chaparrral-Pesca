$sql = "SELECT idusuario FROM usuarios WHERE email = ?";

$consulta = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($consulta, "s", $email);

mysqli_stmt_execute($consulta);

$resultado = mysqli_stmt_get_result($consulta);

if (mysqli_num_rows($resultado) > 0) {

    die("Este e-mail já está cadastrado!
    <br>
    <a href='form_usuario.php'>Voltar</a>");

}