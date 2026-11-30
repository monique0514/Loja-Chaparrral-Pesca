
<?php

require_once "verificar_sessao.php";

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Chaparral Pesca</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

    <div class="container py-5">

        <div class="card p-4 shadow">

            <h1 class="text-success">
                Chaparral Pesca
            </h1>

            <p>
                Bem-vindo,
                <?php echo htmlspecialchars($_SESSION['nome']); ?>!
            </p>

            <div class="row g-2">

                <?php

                $links = [

                    'Cadastrar Produtos' => 'form_produto.php',

                    'Listar/Pesquisar Produtos' => 'listar_produto.php',

                    'Cadastrar Clientes' => 'form_cliente.php',

                    'Listar/Pesquisar Clientes' => 'listar_cliente.php',

                    'Cadastrar Categorias' => 'form_categoria.php',

                    'Listar Categorias' => 'listar_categorias.php',

                    'Cadastrar Fornecedores' => 'form_fornecedor.php',

                    'Listar Fornecedores' => 'listar_fornecedores.php',

                    'Cadastrar Marcas' => 'form_marca.php',

                    'Listar Marcas' => 'listar_marcas.php',

                    'Cadastrar Usuários' => 'form_usuario.php',

                    'Listar Usuários' => 'listar_usuarios.php',

                    'Registrar Venda' => 'form_venda.php',

                    'Listar Vendas' => 'listar_vendas.php'

                ];

                foreach ($links as $nome => $url) {

                    echo '<div class="col-md-4">';

                    echo '<a class="btn btn-success w-100" href="'.$url.'">'.$nome.'</a>';

                    echo '</div>';

                }

                ?>

            </div>

            <a class="btn btn-warning mt-3" href="logout.php">
                Sair do Sistema
            </a>

        </div>

    </div>

</body>

</html>
