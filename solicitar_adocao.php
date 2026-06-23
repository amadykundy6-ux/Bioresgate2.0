<?php
session_start();
include("conexao.php");

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php?erro=precisa_logar");
    exit();
}

$animal_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$adotante_id = $_SESSION['usuario_id'];
$data_atual = date('Y-m-d H:i:s');
$status_inicial = 'Pendente';

if ($animal_id > 0) {

    // Verifica duplicados
    $verificar = "SELECT * FROM solicitacoes_adocao WHERE adotante_id = '$adotante_id' AND animal_id = '$animal_id'";
    $resultado_verificar = $conexao->query($verificar);
    
    if ($resultado_verificar && $resultado_verificar->num_rows > 0) {
        // Redireciona para os pedidos avisando que já existe
        header("Location: minhas_solicitacoes.php?notif=duplicado");
        exit();
    } else {
        
        // Faz o INSERT
        $sql_insert = "INSERT INTO solicitacoes_adocao (animal_id, adotante_id, status, data_solicitacao) 
                       VALUES ('$animal_id', '$adotante_id', '$status_inicial', '$data_atual')";

        if ($conexao->query($sql_insert)) {
            // Redireciona com sucesso
            header("Location: minhas_solicitacoes.php?notif=sucesso");
            exit();
        } else {
            header("Location: lista_animal.php?notif=erro_bd");
            exit();
        }
    }
} else {
    header("Location: lista_animal.php?notif=invalido");
    exit();
}
?>