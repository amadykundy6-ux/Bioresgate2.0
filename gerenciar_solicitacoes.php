<?php
session_start();
include("conexao.php");

// Compara o perfil sempre em letras minúsculas para evitar erros de digitação
if (!isset($_SESSION['usuario_id']) || (strtolower($_SESSION['usuario_perfil']) != 'ong' && strtolower($_SESSION['usuario_perfil']) != 'admin')) {
    echo "<script>
            alert('Acesso restrito! Esta página é exclusiva para ONGs e Administradores.');
            window.location.href='index.php';
          </script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Bioresgate - Gerenciar Solicitações</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>

<header>
    <h1>Painel de Gestão - Bioresgate</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="Lista_Animal.php">Ver Animais</a> 
        <a href="gerenciar_solicitacoes.php">Gerenciar Pedidos</a>
        <a href="logout.php">Sair</a>
    </nav>
</header>

<main class="conteudo-principal">
    <h2>Pedidos de Adoção Recebidos</h2>
    <p>Analise o perfil dos adotantes e atualize o estado das solicitações abaixo.</p>

    <div class="tabela-container container-gestao">
        <table>
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Animal / Espécie</th>
                    <th>Adotante</th>
                    <th>Contacto (E-mail)</th>
                    <th>Data do Pedido</th>
                    <th>Estado Atual</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // SQL Atualizado: Agora também busca a foto e a espécie do animal
                $sql = "SELECT s.id AS pedido_id, s.status, s.data_solicitacao, 
                               a.nome AS animal_nome, a.foto AS animal_foto, a.especie AS animal_especie,
                               u.nome AS adotante_nome, u.email 
                        FROM solicitacoes_adocao s
                        INNER JOIN animais a ON s.animal_id = a.id
                        INNER JOIN utilizadores u ON s.adotante_id = u.id
                        ORDER BY s.data_solicitacao DESC";
                
                $resultado = $conexao->query($sql);

                if ($resultado->num_rows > 0) {
                    while ($linha = $resultado->fetch_assoc()) {
                        ?>
                        <tr>
                            <!-- Nova Coluna com a Foto do Animal -->
                            <td>
                                <?php if (!empty($linha['animal_foto']) && file_exists("uploads/" . $linha['animal_foto'])): ?>
                                    <img src="uploads/<?php echo $linha['animal_foto']; ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 6px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                                <?php else: ?>
                                    <span style="font-size: 11px; color: #999; font-style: italic;">Sem foto</span>
                                <?php endif; ?>
                            </td>
                            
                            <!-- Nome e Detalhes do Animal -->
                            <td>
                                <strong><?php echo $linha['animal_nome']; ?></strong><br>
                                <span style="font-size: 12px; color: #777;"><?php echo $linha['animal_especie']; ?></span>
                            </td>
                            
                            <td><?php echo $linha['adotante_nome']; ?></td>
                            <td><a href="mailto:<?php echo $linha['email']; ?>" style="color: #2e7d32; text-decoration: none;"><?php echo $linha['email']; ?></a></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($linha['data_solicitacao'])); ?></td>
                            <td>
                                <span class="status-badge <?php echo strtolower($linha['status']); ?>">
                                    <?php echo $linha['status']; ?>
                                </span>
                            </td>
                            <td>
                                <?php if (strtolower($linha['status']) == 'pendente'): ?>
                                    <a href="atualizar_status_pedido.php?id=<?php echo $linha['pedido_id']; ?>&acao=Aprovado" class="btn-aprovar" style="background-color: #2e7d32; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-size: 13px; margin-right: 5px; font-weight: bold;">Aceitar</a>
                                    <a href="atualizar_status_pedido.php?id=<?php echo $linha['pedido_id']; ?>&acao=Rejeitado" class="btn-rejeitar" style="background-color: #d9534f; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-size: 13px; font-weight: bold;">Recusar</a>
                                <?php else: ?>
                                    <span style="color: #999; font-size: 13px; font-style: italic;">Concluído</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='7' style='text-align:center; padding: 20px;'>Nenhum pedido recebido até ao momento.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</main>

</body>
</html>