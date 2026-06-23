<?php
// Inicia a sessão para verificar se o utilizador está logado
session_start();
include("conexao.php");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bioresgate - Animais Disponíveis</title>
    <link rel="stylesheet" href="estilo.css">
    
</head>
<body>

<header>
    <header>
    <h1>🐾Bioresgate</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="lista_animal.php">Ver Animais</a>
        
        <?php if (isset($_SESSION['usuario_nome'])): ?>
            <!-- Abas exclusivas para quem já está logado -->
            <?php if (isset($_SESSION['usuario_perfil']) && (strtolower($_SESSION['usuario_perfil']) == 'ong' || strtolower($_SESSION['usuario_perfil']) == 'admin')): ?>
                <a href="gerenciar_solicitacoes.php">Gerenciar Pedidos</a>
            <?php else: ?>
                <a href="minhas_solicitacoes.php">Meus Pedidos</a>
            <?php endif; ?>
            
            <span style="color: #fff; font-weight: bold; margin-left: 20px;">Olá, <?php echo $_SESSION['usuario_nome']; ?>!</span>
            <a href="logout.php" style="background-color: #d32f2f; color: white; padding: 5px 10px; border-radius: 4px;">Sair</a>
        <?php else: ?>
            <!-- Opções visíveis apenas se NÃO estiver logado -->
            <a href="login.php">Entrar (Login)</a>
            <a href="cadastro.php" style="background-color: #2e7d32; color: white; padding: 5px 10px; border-radius: 4px;">Criar Conta</a>
        <?php endif; ?>
    </nav>
</header>
    </nav>
</header>

<main>
    <section class="indroducao">
        <div>
            <h2>Animais Cadastrados para Adoção ou Perdidos</h2>
            <p>Ajude um animal a encontrar um lar ou a voltar para a sua família.</p>
        </div>
    </section>

    <section class="serviço" style="display: flex; flex-wrap: wrap; gap: 20px; justify-content: center; padding: 20px;">
        
        <?php
        // SQL: Seleciona todos os animais ordenando pelo ID decrescente (o mais novo aparece primeiro)
        $sql = "SELECT * FROM animais ORDER BY id DESC";
        $resultado = $conexao->query($sql);

        if ($resultado && $resultado->num_rows > 0) {
            while ($linha = $resultado->fetch_assoc()) {
                // Define o caminho correto da imagem enviada pelo utilizador
                $fotoUrl = (!empty($linha['foto']) && file_exists("uploads/" . $linha['foto'])) ? "uploads/" . $linha['foto'] : "imagens/padrao.jpg";
                ?>
                
                <!-- Estrutura do Card de cada Animal idêntica à foto do teu projeto -->
                <div class="card-servico" style="background: white; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 45%; min-width: 300px; padding: 15px; text-align: left;">
                    
                    <img src="<?php echo $fotoUrl; ?>" alt="<?php echo $linha['nome']; ?>" style="width: 100%; height: 250px; object-fit: cover; border-radius: 6px; margin-bottom: 10px;">
                    
                    <h3 style="color: #2e7d32; text-transform: capitalize; margin: 5px 0;"><?php echo $linha['nome']; ?></h3>
                    <p style="margin: 4px 0;"><strong>Espécie:</strong> <?php echo $linha['especie']; ?></p>
                    
                    <!-- CORREÇÃO 1: Validação inteligente das etiquetas de estado do animal -->
                    <p style="margin: 4px 0;"><strong>Estado:</strong> 
                        <?php if (strtolower($linha['status']) == 'perdido'): ?>
                            <span class="status-badge perdido">Perdido</span>
                        <?php else: ?>
                            <span class="status-badge adocao">Para Adoção</span>
                        <?php endif; ?>
                    </p>
                    
                    <p style="color: #666; font-size: 14px; margin-bottom: 15px;"><?php echo $linha['descricao'] ?? 'Sem descrição adicional.'; ?></p>
                    
                    <!-- CORREÇÃO 2: Bloqueia o botão "Quero Adotar" se o animal estiver perdido -->
                    <?php if (strtolower($linha['status']) == 'perdido'): ?>
                        <a href="#" class="btn-link btn-desativado" onclick="alert('Este animal encontra-se perdido. Não é possível solicitar adoção.'); return false;" style="display: block; text-align: center; background-color: #777;">Animal Perdido</a>
                    <?php else: ?>
    <a href="solicitar_adocao.php?id=<?php echo $linha['id']; ?>" class="btn-link" style="display: block; text-align: center;">Quero Adotar</a>
<?php endif; ?>
                    
                </div>

                <?php
            }
        } else {
            echo "<p style='text-align: center; width: 100%; color: #888;'>Nenhum animal listado de momento.</p>";
        }
        ?>

    </section>
</main>

<footer>
    <p>&copy; 2026 - sistema de resgate e Adoção de Animais.</p>
</footer>

</body>
</html>