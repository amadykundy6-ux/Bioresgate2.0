<?php
session_start();
include("conexao.php");

if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_perfil'] !== 'autoridade') {
    header("Location: login.php");
    exit();
}

$sql = "SELECT id, especie, localizacao, urgencia, descricao, foto, data_registro, status 
        FROM animais_selvagens 
        WHERE status = 'Pendente' OR status = 'Em Resgate'
        ORDER BY FIELD(status, 'Pendente', 'Em Resgate'), FIELD(urgencia, 'Alta', 'Média', 'Baixa'), id DESC";

$resultado = $conexao->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel da Autoridade Ambiental</title>
    <link rel="stylesheet" href="estilo.css">
    <style>
        .badge-urgencia {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
            color: white;
            margin-top: 5px;
            text-transform: uppercase;
        }
        .urgencia-Alta { background-color: #d9534f; }
        .urgencia-Média { background-color: #f0ad4e; }
        .urgencia-Baixa { background-color: #5cb85c; }
        
        .container-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
            padding: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .status-acionado {
            background-color: #0275d8;
            color: white;
            text-align: center;
            display: block;
            padding: 10px;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 14px;
            text-decoration: none;
            border-bottom-left-radius: 8px;
            border-bottom-right-radius: 8px;
        }

        /* ==================== ESTILOS DA MODAL PERSONALIZADA (ESTILO CENSO 2024) ==================== */
        .modal-fundo {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }
        .modal-conteudo {
            background-color: white;
            padding: 35px;
            border-radius: 8px;
            max-width: 450px;
            width: 90%;
            text-align: center;
            box-shadow: 0px 4px 15px rgba(0,0,0,0.2);
            animation: surgir 0.3s ease-out;
        }
        .modal-icone {
            width: 70px;
            height: 70px;
            border: 4px solid #4caf50;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 20px auto;
            color: #4caf50;
            font-size: 40px;
            font-weight: bold;
        }
        .modal-conteudo h2 {
            color: #333;
            font-size: 24px;
            margin-bottom: 15px;
            font-family: sans-serif;
        }
        .modal-conteudo p {
            color: #666;
            font-size: 15px;
            line-height: 1.5;
            margin-bottom: 25px;
        }
        .btn-modal-ok {
            background-color: #4a90e2;
            color: white;
            border: none;
            padding: 10px 40px;
            font-size: 16px;
            font-weight: bold;
            border-radius: 4px;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-modal-ok:hover {
            background-color: #357abd;
        }
        @keyframes surgir {
            from { transform: scale(0.7); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }
    </style>
</head>
<body>

    <header>
        <h1>🐾 Painel da Autoridade Ambiental</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="gerenciar_alertas.php">Alertas Silvestres</a>
            <a href="logout.php" style="background-color: #d32f2f; color: white; padding: 5px 10px; border-radius: 4px;">Sair</a>
        </nav>
    </header>

    <main>
        <div style="text-align: center; margin-top: 20px;">
            <h2>🚨 Central de Monitoramento de Fauna Silvestre</h2>
            <p>Gerencie ocorrências e acompanhe os resgates em andamento nas comunidades.</p>
        </div>

        <div class="container-cards">
            <?php if ($resultado && $resultado->num_rows > 0): ?>
                <?php while ($alerta = $resultado->fetch_assoc()): ?>
                    
                    <div class="card-animal" style="<?php echo ($alerta['status'] == 'Em Resgate') ? 'opacity: 0.85; border: 2px solid #0275d8;' : ''; ?>">
                        <img src="uploads/<?php echo $alerta['foto']; ?>" alt="Foto do Alerta" style="width:100%; height:200px; object-fit:cover;">
                        
                        <div class="card-conteudo" style="padding: 15px;">
                            <h3>🐾 <?php echo $alerta['especie']; ?></h3>
                            <p><strong>📍 Localização:</strong> <?php echo $alerta['localizacao']; ?></p>
                            <p><strong>📅 Data:</strong> <?php echo date('d/m/Y H:i', strtotime($alerta['data_registro'])); ?></p>
                            <p><strong>⚠️ Risco:</strong> 
                                <span class="badge-urgencia urgencia-<?php echo $alerta['urgencia']; ?>">
                                    <?php echo $alerta['urgencia']; ?>
                                </span>
                            </p>
                            <p style="margin-top: 10px; font-size: 14px; color: #555;">
                                <strong>Descrição:</strong> <?php echo nl2br($alerta['descricao']); ?>
                            </p>
                        </div>

                        <?php if ($alerta['status'] == 'Pendente'): ?>
                            <a href="atender_alerta.php?id=<?php echo $alerta['id']; ?>" 
                               class="btn-adotar" 
                               style="background-color: #d9534f; text-align: center; display: block;"
                               onclick="return confirm('Deseja acionar a equipa para resgatar este animal?');">
                               Acionar Resgate
                            </a>
                        <?php else: ?>
                            <div class="status-acionado">
                                ✅ Resgate em Andamento
                            </div>
                        <?php endif; ?>
                    </div>

                <?php endwhile; ?>
            <?php else: ?>
                <p style="grid-column: 1 / -1; text-align: center; color: #777; font-style: italic;">
                    Nenhum alerta registado no sistema.
                </p>
            <?php endif; ?>
        </div>
    </main>

    <!-- ==================== LÓGICA PHP PARA EXIBIR A MODAL ESTILIZADA ===
    <?php if (isset($_SESSION['resgate_sucesso'])): ?>
        <div class="modal-fundo" id="janelaModal">
            <div class="modal-conteudo">
                <div class="modal-icone">✓</div>
                <h2>Equipa acionada com sucesso!</h2>
                <p>Os técnicos operacionais e a brigada de resgate de fauna já foram notificados. Acompanhe o estado atualizado no painel de monitoramento.</p>
                <button class="btn-modal-ok" onclick="fecharModal()">OK</button>
            </div>
        </div>
        <?php 
        // Limpa a variável para a modal não reaparecer ao atualizar a página
        unset($_SESSION['resgate_sucesso']); 
        ?>
    <?php endif; ?>

    <script>
        function fecharModal() {
            var modal = document.getElementById('janelaModal');
            if(modal) {
                modal.style.display = 'none';
            }
        }
    </script>

</body>
</html>