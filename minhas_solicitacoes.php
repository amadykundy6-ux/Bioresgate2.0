<?php
session_start();
include("conexao.php");

// Garante que o utilizador está logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

$utilizador_id = $_SESSION['usuario_id'];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Bioresgate - Minhas Solicitações</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <?php if (isset($_GET['notif'])): ?>
    <?php if ($_GET['notif'] == 'sucesso'): ?>
        <div class="toast-notificacao">
            <span>✓</span> Solicitação de adoção enviada com sucesso!
        </div>
    <?php elseif ($_GET['notif'] == 'duplicado'): ?>
        <div class="toast-notificacao aviso">
            <span>!</span> Já enviaste uma solicitação para este animal.
        </div>
    <?php endif; ?>

    <script>
        setTimeout(() => {
            const notif = document.querySelector('.toast-notificacao');
            if(notif) {
                notif.style.transition = "opacity 0.5s ease";
                notif.style.opacity = "0";
                setTimeout(() => notif.remove(), 500);
            }
        }, 4000);
    </script>
<?php endif; ?>

<header >
    <h1>Bioresgate</h1>
    <nav class="minhas">
        <a href="index.php">Home</a>
        <a href="Lista_Animal.php">Ver Animais</a> 
        <a href="cadastro_animal.php">Cadastrar Doméstico</a>
        <a href="registro_selvagem.php">Alerta Silvestre</a>
        <a href="minhas_solicitacoes.php">Meus Pedidos</a>
        <a href="logout.php">Sair</a>
    </nav>
</header>

<main class="conteudo-principal">
    <h2>Acompanhar Meus Pedidos de Adoção</h2>
    <p>Veja abaixo o estado das solicitações de adoção que enviou às ONGs.</p>

    <div class="tabela-container" style="margin-top: 20px; overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
            <thead>
                <tr style="background-color: #2e7d32; color: white; text-align: left;">
                    <th style="padding: 12px;">Foto</th>
                    <th style="padding: 12px;">Animal</th>
                    <th style="padding: 12px;">Data do Pedido</th>
                    <th style="padding: 12px;">Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // INNER JOIN para buscar os detalhes do animal associado à solicitação
                $sql = "SELECT s.status, s.data_solicitacao, a.nome, a.foto 
                        FROM solicitacoes_adocao s
                        INNER JOIN animais a ON s.animal_id = a.id
                        WHERE s.adotante_id = '$utilizador_id'
                        ORDER BY s.data_solicitacao DESC";
                
                $resultado = $conexao->query($sql);

                if ($resultado->num_rows > 0) {
                    while ($pedido = $resultado->fetch_assoc()) {
                        ?>
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 12px;">
                                <?php if (!empty($pedido['foto'])): ?>
                                    <img src="uploads/<?php echo $pedido['foto']; ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 6px;">
                                <?php else: ?>
                                    <span style="font-size: 12px; color: #777;">Sem foto</span>
                                <?php endif; ?>
                            </td>
                            <td style="padding: 12px; font-weight: bold; color: #333;"><?php echo $pedido['nome']; ?></td>
                            <td style="padding: 12px; color: #666;"><?php echo date('d/m/Y H:i', strtotime($pedido['data_solicitacao'])); ?></td>
                            <td style="padding: 12px;">
                                <span class="status-badge <?php echo strtolower($pedido['status']); ?>">
                                    <?php echo $pedido['status']; ?>
                                </span>
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    ?>
                    <tr>
                        <td colspan="4" style="padding: 20px; text-align: center; color: #777;">Ainda não realizou nenhuma solicitação de adoção.</td>
                    </tr>
                     <?php
                }
                ?>
            </tbody>
        </table>
    </div>
</main>

</body>
</html>