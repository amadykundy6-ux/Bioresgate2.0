<?php
session_start();
include("conexao.php");

// Proteção básica
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

$pedido_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$nova_acao = isset($_GET['acao']) ? $_GET['acao'] : '';

// Valida se a ação é permitida
if ($pedido_id > 0 && ($nova_acao == 'Aprovado' || $nova_acao == 'Rejeitado')) {
    
    // Atualiza o estado na tabela do banco de dados
    $sql = "UPDATE solicitacoes_adocao SET status = '$nova_acao' WHERE id = '$pedido_id'";
    
    if ($conexao->query($sql)) {
        echo "<script>
                alert('Pedido atualizado para $nova_acao com sucesso!');
                window.location.href='gerenciar_solicitacoes.php';
              </script>";
    } else {
        echo "Erro ao atualizar o estado: " . $conexao->error;
    }
} else {
    header("Location: gerenciar_solicitacoes.php");
    exit();
}
?>