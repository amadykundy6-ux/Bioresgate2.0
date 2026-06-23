<?php
session_start();
include("conexao.php");

// Proteção básica de acesso
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id']) || !isset($_GET['tabela'])) {
    header("Location: index.php");
    exit();
}

$id = intval($_GET['id']);
$tabela = $conexao->real_escape_string($_GET['tabela']);

// Procura os dados atuais do registo
$sql = "SELECT * FROM $tabela WHERE id = $id";
$resultado = $conexao->query($sql);

if (!$resultado || $resultado->num_rows == 0) {
    die("Registo não encontrado!");
}

$animal = $resultado->fetch_assoc();

// Segurança: Só o Admin ou o próprio criador do anúncio podem editar
if ($_SESSION['usuario_perfil'] !== 'admin' && $animal['utilizador_id'] != $_SESSION['usuario_id']) {
    die("Não tens permissão para editar esta publicação.");
}

// Processa o formulário quando o utilizador clica em Gravar
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $especie = $conexao->real_escape_string($_POST['especie']);
    $descricao = $conexao->real_escape_string($_POST['descricao']);
    
    // Se a tabela tiver coluna 'localizacao', atualiza também
    $localizacao_sql = "";
    if (isset($animal['localizacao']) && isset($_POST['localizacao'])) {
        $localizacao = $conexao->real_escape_string($_POST['localizacao']);
        $localizacao_sql = ", localizacao = '$localizacao'";
    }

    $sql_update = "UPDATE $tabela SET especie = '$especie', descricao = '$descricao' $localizacao_sql WHERE id = $id";
    
    if ($conexao->query($sql_update)) {
        $_SESSION['sucesso_titulo'] = "Atualizado!";
        $_SESSION['sucesso_texto'] = "As informações foram alteradas com sucesso no sistema.";
        
        // Se for admin, volta para o painel dele, senão volta para a Home
        if ($_SESSION['usuario_perfil'] === 'admin') {
            header("Location: painel_admin.php");
        } else {
            header("Location: index.php");
        }
        exit();
    } else {
        echo "Erro ao atualizar: " . $conexao->error;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bioresgate - Editar Publicação</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body style="background-color: #f4f7f6; font-family: sans-serif;">

    <main style="max-width: 550px; margin: 60px auto; background: white; padding: 35px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
        <h2 style="color: #333; margin-top:0;">✏️ Editar Dados do Registo</h2>
        <p style="color: #666; font-size: 14px; margin-bottom: 25px;">Modifica as informações ou adiciona novos detalhes relevantes sobre o animal.</p>
        
        <form action="" method="POST">
            <div style="margin-bottom: 15px;">
                <label style="display:block; margin-bottom: 5px; font-weight:bold; color:#555;">Espécie / Nome:</label>
                <input type="text" name="especie" value="<?php echo htmlspecialchars($animal['especie']); ?>" required style="width:100%; padding: 10px; border: 1px solid #ccc; border-radius:4px; box-sizing: border-box;">
            </div>

            <?php if (isset($animal['localizacao'])): ?>
            <div style="margin-bottom: 15px;">
                <label style="display:block; margin-bottom: 5px; font-weight:bold; color:#555;">📍 Localização:</label>
                <input type="text" name="localizacao" value="<?php echo htmlspecialchars($animal['localizacao']); ?>" required style="width:100%; padding: 10px; border: 1px solid #ccc; border-radius:4px; box-sizing: border-box;">
            </div>
            <?php endif; ?>
            
            <div style="margin-bottom: 25px;">
                <label style="display:block; margin-bottom: 5px; font-weight:bold; color:#555;">📝 Descrição / Detalhes:</label>
                <textarea name="descricao" rows="5" required style="width:100%; padding: 10px; border: 1px solid #ccc; border-radius:4px; box-sizing: border-box; resize: vertical;"><?php echo htmlspecialchars($animal['descricao']); ?></textarea>
            </div>
            
            <button type="submit" style="background-color: #5cb85c; color:white; border:none; padding:12px; border-radius:4px; cursor:pointer; width:100%; font-size:16px; font-weight:bold;">Guardar Alterações</button>
            <a href="javascript:history.back()" style="display:block; text-align:center; margin-top:15px; color:#777; text-decoration:none; font-size:14px;">Voltar Atrás</a>
        </form>
    </main>

</body>
</html>