
<?php

// Inicia a sessão
session_start();

// Limpa todas as variáveis da sessão
$_SESSION = [];

// Destrói a sessão
session_destroy();

// Redireciona para a página de login
header("Location: index.php");

// Encerra a execução do código
exit;

?>
