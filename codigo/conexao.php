<?php
$servidor = 'db';
$usuario = 'root';
$password = '123';
$banco = 'loja_chaparral_pesca';
$conexao = mysqli_connect($servidor, $usuario, $password, $banco);
if (!$conexao) { die("Erro na conexão com o banco de dados: " . mysqli_connect_error()); }
mysqli_set_charset($conexao, "utf8mb4");
?>