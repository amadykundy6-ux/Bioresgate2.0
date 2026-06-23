<?php
session_start();
include("conexao.php");

// 1. Proteção: Garante que apenas utilizadores logados podem executar esta ação
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id']) && isset($_GET['tabela'])) {
    $id = intval($_GET['id']);
    $tabela = $conexao->real_escape_string($_GET['tabela']);
    $usuario_id = $_SESSION['usuario_id'];
    $usuario_perfil = $_SESSION['usuario_perfil'];

    // 2. Segurança: Bloqueia se tentarem passar uma tabela que não existe no sistema
    if ($tabela !== 'animais' && $tabela !== 'animais_domesticos' && $tabela !== 'animais_selvagens') {
        die("Operação inválida para esta tabela!");
    }

    // 3. Lógica de Permissão: Se for Admin, apaga direto. Se for usuário comum, só apaga o que for DELE
    if ($usuario_perfil === 'admin') {
        $sql = "DELETE FROM $tabela WHERE id = $id";
    } else {
        // Nota: Se na tua tabela a coluna do criador for 'utilizador_id', mudamos aqui
        $sql = "DELETE FROM $tabela WHERE id = $id AND utilizador_id = $usuario_id";
    }

    if ($conexao->query($sql)) {
        // Define as variáveis para a nossa Modal bonita de sucesso aparecer na página seguinte
        $_SESSION['sucesso_titulo'] = "Eliminado com Sucesso!";
        $_SESSION['sucesso_texto'] = "O registo foi removido definitivamente da base de dados da plataforma.";
        
        // Redireciona de volta para a página onde o usuário estava
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();
    } else {
        echo "Erro ao eliminar o registo: " . $conexao->error;
    }
} else {
    header("Location: index.php");
    exit();
}
?>