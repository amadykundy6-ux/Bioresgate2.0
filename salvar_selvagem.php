<?php
session_start();
include("conexao.php");

// 1. Proteção: Garante que apenas utilizadores logados podem registar um alerta
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 2. Captura os dados do formulário alinhados com as colunas da BD e limpa contra SQL Injection
    $especie = $conexao->real_escape_string($_POST['especie_selvagem']);
    $localizacao = $conexao->real_escape_string($_POST['localizacao']);
    $urgencia = $conexao->real_escape_string($_POST['urgencia']);
    $descricao = $conexao->real_escape_string($_POST['descricao_selvagem']);
    
    // Captura o ID do utilizador logado para preencher a coluna 'utilizador_id'
    $usuario_id = $_SESSION['usuario_id']; 

    // 3. Processamento do Upload da Foto do Animal Selvagem
    $foto_nome = "";
    if (isset($_FILES['foto_selvagem']) && $_FILES['foto_selvagem']['error'] == 0) {
        $extensao = pathinfo($_FILES['foto_selvagem']['name'], PATHINFO_EXTENSION);
        // Cria um nome único com prefixo para diferenciar os animais selvagens dos domésticos
        $novo_nome_foto = "selvagem_" . uniqid() . "." . $extensao;
        $diretorio_destino = "uploads/";

        // Cria a pasta uploads caso ela não exista no servidor
        if (!is_dir($diretorio_destino)) {
            mkdir($diretorio_destino, 0777, true);
        }

        // Move o ficheiro temporário para a pasta física
        if (move_uploaded_file($_FILES['foto_selvagem']['tmp_name'], $diretorio_destino . $novo_nome_foto)) {
            $foto_nome = $novo_nome_foto;
        } else {
            echo "<script>alert('Erro ao guardar o ficheiro da foto.'); window.history.back();</script>";
            exit();
        }
    } else {
        echo "<script>alert('A foto de evidência do animal selvagem é obrigatória.'); window.history.back();</script>";
        exit();
    }

    // 4. Query SQL baseada exatamente na tabela 'animais_selvagens' da imagem
    // A coluna 'data_registro' é preenchida automaticamente pelo MySQL (TIMESTAMP)
    $sql = "INSERT INTO animais_selvagens (especie, localizacao, urgencia, descricao, foto, utilizador_id) 
            VALUES ('$especie', '$localizacao', '$urgencia', '$descricao', '$foto_nome', '$usuario_id')";

    if ($conexao->query($sql)) {
        echo "<script>
                alert('Alerta de animal selvagem registado com sucesso!');
                window.location.href='index.php';
              </script>";
        exit();
    } else {
        echo "Erro ao inserir na tabela animais_selvagens: " . $conexao->error;
    }
} else {
    header("Location: registro_selvagem.php");
    exit();
}
?>