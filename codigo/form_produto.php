
<?php
require_once "verificar_sessao.php";
require_once "conexao.php";
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <title>Cadastrar Produto</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

    <div class="container">

        <div class="card p-4 my-4 mx-auto" style="max-width:650px">

            <h2>Cadastro de Produtos</h2>

            <form action="salvar_produto.php" method="post" enctype="multipart/form-data">

                <label class="form-label">Nome</label>

                <input class="form-control mb-3" name="nome" required>


                <label class="form-label">Descrição</label>

                <textarea class="form-control mb-3" name="descricao"></textarea>


                <label class="form-label">Preço</label>

                <input class="form-control mb-3" type="number" step="0.01" min="0" name="preco" required>


                <label class="form-label">Estoque</label>

                <input class="form-control mb-3" type="number" min="0" name="estoque" required>


                <label class="form-label">Foto do produto</label>

                <input class="form-control mb-3" type="file" name="foto" accept="image/jpeg,image/png,image/webp">


                <div class="form-check mb-3">

                    <input class="form-check-input" type="checkbox" name="destaque" value="1" id="destaque">

                    <label class="form-check-label" for="destaque">
                        Produto em destaque
                    </label>

                </div>


                <label class="form-label">Categoria</label>

                <select class="form-select mb-3" name="idcategoria" required>

                    <option value="">Selecione</option>

                    <?php

                    $r = mysqli_query($conexao, "SELECT * FROM categorias ORDER BY nome");

                    while ($x = mysqli_fetch_assoc($r)) {

                        echo '<option value="'.$x['idcategoria'].'">'.htmlspecialchars($x['nome']).'</option>';

                    }

                    ?>

                </select>


                <label class="form-label">Fornecedor</label>

                <select class="form-select mb-3" name="idfornecedor" required>

                    <option value="">Selecione</option>

                    <?php

                    $r = mysqli_query($conexao, "SELECT * FROM fornecedores ORDER BY nome");

                    while ($x = mysqli_fetch_assoc($r)) {

                        echo '<option value="'.$x['idfornecedor'].'">'.htmlspecialchars($x['nome']).'</option>';

                    }

                    ?>

                </select>


                <label class="form-label">Marca</label>

                <select class="form-select mb-3" name="idmarca" required>

                    <option value="">Selecione</option>

                    <?php

                    $r = mysqli_query($conexao, "SELECT * FROM marcas ORDER BY nome");

                    while ($x = mysqli_fetch_assoc($r)) {

                        echo '<option value="'.$x['idmarca'].'">'.htmlspecialchars($x['nome']).'</option>';

                    }

                    ?>

                </select>


                <button class="btn btn-success">
                    Cadastrar Produto
                </button>

                <a class="btn btn-secondary" href="principal.php">
                    Voltar
                </a>

            </form>

        </div>

    </div>

</body>

</html>
