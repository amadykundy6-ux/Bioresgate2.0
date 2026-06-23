<?php
session_start();
include("conexao.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $conexao->real_escape_string($_POST['email']);
    $senha = $_POST['senha'];
    
    // Força o perfil selecionado no formulário a ficar em minúsculas
    $perfil_form = strtolower(trim($conexao->real_escape_string($_POST['perfil']))); 

    // Procura o utilizador combinando Email E Perfil
    $sql = "SELECT * FROM utilizadores WHERE email = '$email' AND perfil = '$perfil_form'";
    $resultado = $conexao->query($sql);

    if ($resultado && $resultado->num_rows > 0) {
        $usuario = $resultado->fetch_assoc();

        // Verifica se a senha coincide (com hash criptográfico OU texto limpo)
        if (password_verify($senha, $usuario['senha']) || $senha === $usuario['senha']) {
            
            // Define as sessões corretamente
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome']; 
            $_SESSION['usuario_perfil'] = trim(strtolower($usuario['perfil']));

            // Captura o perfil limpo para o redirecionamento
            $perfil_usuario = $_SESSION['usuario_perfil'];

            if ($perfil_usuario == 'admin') {
                header("Location: painel_admin.php");
                exit();
            } 
            elseif ($perfil_usuario == 'ong') {
                header("Location: gerenciar_solicitacoes.php");
                exit();
            } 
            elseif ($perfil_usuario == 'autoridade') {
                header("Location: gerenciar_alertas.php");
                exit();
            } 
            else {
                header("Location: index.php");
                exit();
            }

        } else {
            echo "<script>alert('Senha incorreta!'); window.location.href='login.php';</script>";
            exit();
        }
    } else {
        echo "<script>alert('Utilizador não encontrado para este perfil!'); window.location.href='login.php';</script>";
        exit();
    }
}
?>