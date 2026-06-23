<?php
session_start();
include("conexao.php");

// 1. Proteção: Garante que apenas utilizadores logados podem registar
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 2. Captura os dados mapeados EXATAMENTE com o teu HTML (Código 1)
    $especie = $conexao->real_escape_string($_POST['tipo_animal']);
    $localizacao = $conexao->real_escape_string($_POST['localizacao']);
    $urgencia = $conexao->real_escape_string($_POST['urgencia']);
    $descricao = $conexao->real_escape_string($_POST['detalhes']);
    $usuario_id = $_SESSION['usuario_id']; 

    // 3. Processamento do Upload da Foto (campo 'foto' do HTML)
    $foto_nome = "";
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $extensao = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $novo_nome_foto = "selvagem_" . uniqid() . "." . $extensao;
        $diretorio_destino = "uploads/";

        if (!is_dir($diretorio_destino)) {
            mkdir($diretorio_destino, 0777, true);
        }

        if (move_uploaded_file($_FILES['foto']['tmp_name'], $diretorio_destino . $novo_nome_foto)) {
            $foto_nome = $novo_nome_foto;
        } else {
            echo "<script>alert('Erro ao guardar o ficheiro da foto.'); window.history.back();</script>";
            exit();
        }
    } else {
        echo "<script>alert('A foto de evidência é obrigatória.'); window.history.back();</script>";
        exit();
    }

    // 4. Query SQL exata para a tabela 'animais_selvagens'
    $sql = "INSERT INTO animais_selvagens (especie, localizacao, urgencia, descricao, foto, utilizador_id) 
            VALUES ('$especie', '$localizacao', '$urgencia', '$descricao', '$foto_nome', '$usuario_id')";

    if ($conexao->query($sql)) {
        echo "<script>
                alert('Alerta de fauna silvestre enviado com sucesso!');
                window.location.href='index.php';
              </script>";
        exit();
    } else {
        echo "Erro ao inserir na tabela animais_selvagens: " . $conexao->error;
    }
} else {
    header("Location: Registro_selvagem.php");
    exit();
}
?>