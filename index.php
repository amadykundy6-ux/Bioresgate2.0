<?php
// Inicia a sessão para ter acesso aos dados de quem fez login
session_start();
include("conexao.php");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>resgante - sistema de proteção e Adoção Animal Bioresgate</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>

<header>
    <h1>🐾Bioresgate</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="lista_animal.php">Ver Animais</a>
        
        <?php 
        // Se for ONG mostra Gerenciar, se for Cidadão mostra Meus Pedidos
        if (isset($_SESSION['usuario_perfil']) && (strtolower($_SESSION['usuario_perfil']) == 'ong' || strtolower($_SESSION['usuario_perfil']) == 'admin')): 
        ?>
            <a href="gerenciar_solicitacoes.php">Gerenciar Pedidos</a>
        <?php else: ?>
            <a href="minhas_solicitacoes.php">Meus Pedidos</a>
        <?php endif; ?>

        <a href="cadastro_animal.php">cadastrar_domestico</a>
        <a href="Registro_selvagem.php">alerta_silvestre</a>
        
        <?php if (isset($_SESSION['usuario_nome'])): ?>
            <span style="color: #fff; font-weight: bold; margin-left: 30px;">Olá, <?php echo $_SESSION['usuario_nome']; ?>!</span>
            <a href="logout.php" style="background-color: #d32f2f; color: white; padding: 8px 15px; border-radius: 4px;">Sair</a>
        <?php else: ?>
            <a href="login.php">login / minha conta</a>
        <?php endif; ?>
    </nav>
</header>

<main>
    <section class="indroducao">
        <div>
            <h2>Como podemos ajudar hoje?</h2>
            <p>Conectando quem perdeu, quem quer adotar e as autoridades ambientais.</p>
        </div>
    </section>

    <section class="serviço">
        <div class="card-servico">
            <h3>Encontrou ou perdeu um animal?</h3>
            <p>Cães, Gatos e Outros Animais Domesticos</p>
            <a href="cadastro_animal.php" class="btn-link">Criar Anucios</a>
        </div>

        <hr>

        <div class="card-serviço" style="background-color: #ffe5b4; padding:10px; border-radius: 5px;">
            <h3>Registro de animais selvagens</h3>
            <p>Avistou um animal selvagem em area urbana ou em risco? Notifique as autoridades competentes imediatamente.</p>
            <a href="registro_selvagem.php" class="btn-link">Alerta Selvagem </a>
        </div>
        
        <hr>
        
        <div class="card-servico">
            <h3>Quer dar um novo lar para um novo amigo?</h3>
            <p>Conheça os animais que estão sob a tutela de ONGS e protetores aguardando adoçaõ</p>
            <a href="Lista_animal.php" class="btn-link">Ver animais para Adoção</a>
        </div>
    </section>
</main>

<footer>
    <p>&copy; 2026 - sistema de resgate e Adoção de Animais.</p>
</footer>

</body>
</html>