
<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <title>Cadastro de Usuário</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

    <div class="container">

        <div class="card p-4 mx-auto mt-5" style="max-width:500px">

            <h2>Cadastro de Usuário</h2>

            <form action="salvar_usuario.php" method="post">

                <label class="form-label">Nome</label>

                <input class="form-control mb-3" name="nome" required>


                <label class="form-label">E-mail</label>

                <input class="form-control mb-3" type="email" name="email" required>


                <label class="form-label">Senha</label>

                <input class="form-control mb-3" type="password" name="senha" minlength="6" required>


                <button class="btn btn-success">
                    Cadastrar
                </button>

            </form>

            <a href="index.php" class="mt-3">
                Voltar ao login
            </a>

        </div>

    </div>

</body>

</html>
