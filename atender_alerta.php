<?php
session_start();
include("conexao.php");

if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_perfil'] !== 'autoridade') {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $alerta_id = intval($_GET['id']);

    $sql = "UPDATE animais_selvagens SET status = 'Em Resgate' WHERE id = '$alerta_id'";

    if ($conexao->query($sql)) {
        // Define uma variável de sessão para avisar o painel que deve mostrar a modal bonita
        $_SESSION['resgate_sucesso'] = true;
        header("Location: gerenciar_alertas.php");
        exit();
    } else {
        echo "Erro ao atualizar o estado do alerta: " . $conexao->error;
    }
} else {
    header("Location: gerenciar_alertas.php");
    exit();
}
?>