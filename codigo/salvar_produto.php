
<?php

require_once "verificar_sessao.php";

require_once "conexao.php";



$nome = trim($_POST['nome'] ?? '');

$descricao = trim($_POST['descricao'] ?? '');

$preco = (float)($_POST['preco'] ?? 0);

$estoque = (int)($_POST['estoque'] ?? 0);

$destaque = isset($_POST['destaque']) ? 1 : 0;

$idcategoria = (int)($_POST['idcategoria'] ?? 0);

$idfornecedor = (int)($_POST['idfornecedor'] ?? 0);

$idmarca = (int)($_POST['idmarca'] ?? 0);


$foto = '';


if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {

    // Verifica se ocorreu algum erro no envio
    if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {

        die("Erro no envio da foto.");

    }

    $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {

        die("Formato de foto não permitido.");

    }

    if ($_FILES['foto']['size'] > 3 * 1024 * 1024) {

        die("A foto deve ter até 3 MB.");

    }

    $foto = uniqid('produto_', true) . '.' . $ext;

    if (!move_uploaded_file($_FILES['foto']['tmp_name'], __DIR__ . '/uploads/' . $foto)) {

        die("Não foi possível salvar a foto.");

    }

}


$sql = "INSERT INTO produtos
(nome, descricao, preco, estoque, foto, destaque, idcategoria, idfornecedor, idmarca)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";


$c = mysqli_prepare($conexao, $sql);


mysqli_stmt_bind_param(
    $c,
    "ssdissiii",
    $nome,
    $descricao,
    $preco,
    $estoque,
    $foto,
    $destaque,
    $idcategoria,
    $idfornecedor,
    $idmarca
);


if (mysqli_stmt_execute($c)) {

    header("Location: listar_produto.php");

    exit;

}


die("Erro ao cadastrar produto: " . mysqli_stmt_error($c));

?>
