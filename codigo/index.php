
<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Chaparral Pesca - Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

    <div class="container">

        <div class="card shadow p-4 mx-auto mt-5" style="max-width:420px">

            <h1 class="text-center text-success">
                Chaparral Pesca
            </h1>

            <p class="text-center">
                Bem-vindo à nossa loja!
            </p>

            <?php

            if (isset($_GET['erro'])) {

                echo '<div class="alert alert-danger">E-mail ou senha inválidos.</div>';

            }

            ?>

            <form action="verificar_login.php" method="post">

                <label class="form-label">E-mail</label>

                <input class="form-control mb-3" type="email" name="email" required>


                <label class="form-label">Senha</label>

                <input class="form-control mb-3" type="password" name="senha" required>


                <button class="btn btn-success w-100">
                    Entrar
                </button>

            </form>

            <a class="text-center mt-3" href="form_usuario.php">
                Não tenho cadastro. Cadastre-se!
            </a>

        </div>

    </div>

</body>

</html>
