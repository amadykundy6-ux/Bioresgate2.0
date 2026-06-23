<?php
// Inicia a sessão atual
session_start();

// Limpa todas as variáveis de sessão guardadas
session_unset();

// Destrói a sessão no servidor
session_destroy();

// Redireciona o utilizador de volta para a página inicial (já deslogado)
header("Location: lista_animal.php");
exit();
?>
