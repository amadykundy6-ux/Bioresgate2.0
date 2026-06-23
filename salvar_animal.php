<?php
session_start();
include("conexao.php");

// 1. Proteção: Garante que o utilizador está autenticado para cadastrar um animal
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 2. Captura os dados do formulário e limpa contra Injeção SQL
    $nome = $conexao->real_escape_string($_POST['name']); 
    $especie = $conexao->real_escape_string($_POST['especie']);
    $status = $conexao->real_escape_string($_POST['status']);
    $descricao = $conexao->real_escape_string($_POST['descricao']);
    
    // Captura o ID do utilizador logado na sessão
    $usuario_id = $_SESSION['usuario_id']; 

    // 3. Processamento do Upload da Foto do Animal
    $foto_nome = "";
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $extensao = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        // Gera um nome único para evitar conflitos de ficheiros com o mesmo nome
        $novo_nome_foto = uniqid() . "." . $extensao;
        $diretorio_destino = "uploads/";

        // Cria a pasta uploads caso ela não exista no teu servidor
        if (!is_dir($diretorio_destino)) {
            mkdir($diretorio_destino, 0777, true);
        }

        // Move o ficheiro temporário para a pasta definitiva do teu projeto
        if (move_uploaded_file($_FILES['foto']['tmp_name'], $diretorio_destino . $novo_nome_foto)) {
            $foto_nome = $novo_nome_foto;
        } else {
            echo "<script>alert('Erro ao salvar o ficheiro da foto no servidor.'); window.history.back();</script>";
            exit();
        }
    } else {
        echo "<script>alert('A foto do animal é obrigatória.'); window.history.back();</script>";
        exit();
    }

    // 4. Query SQL Ajustada: utilizando estritamente a coluna 'utilizador_id'
    $sql = "INSERT INTO animais (nome, especie, status, descricao, foto, utilizador_id) 
            VALUES ('$nome', '$especie', '$status', '$descricao', '$foto_nome', '$usuario_id')";

    if ($conexao->query($sql)) {
        echo "<script>
                alert('Animal cadastrado com sucesso!');
                window.location.href='lista_animal.php';
              </script>";
        exit();
    } else {
        echo "Erro ao cadastrar na base de dados: " . $conexao->error;
    }
} else {
    header("Location: cadastro_animal.php");
    exit();
}
?>