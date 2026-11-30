
<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$id = (int) ($_GET['idusuario'] ?? 0);

$sql = "SELECT idusuario, nome, email
        FROM usuarios
        WHERE idusuario = ?";

$c = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($c, "i", $id);

mysqli_stmt_execute($c);

$u = mysqli_fetch_assoc(mysqli_stmt_get_result($c));

if (!$u) {
    die('Usuário não encontrado');
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">

    <title>Editar Usuário</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container">

        <div class="card p-4 mt-5 mx-auto" style="max-width:500px">

            <h2>Editar Usuário</h2>

            <form action="atualizar_usuario.php" method="post">

                <input type="hidden"
                       name="idusuario"
                       value="<?php echo $u['idusuario']; ?>">

                <label>Nome</label>

                <input
                    class="form-control mb-3"
                    name="nome"
                    value="<?php echo htmlspecialchars($u['nome']); ?>"
                    required
                >

                <label>E-mail</label>

                <input
                    class="form-control mb-3"
                    type="email"
                    name="email"
                    value="<?php echo htmlspecialchars($u['email']); ?>"
                    required
                >

                <label>Nova senha (deixe em branco para manter)</label>

                <input
                    class="form-control mb-3"
                    type="password"
                    name="senha"
                >

                <button class="btn btn-success">
                    Atualizar
                </button>

            </form>

        </div>

    </div>

</body>
</html>
