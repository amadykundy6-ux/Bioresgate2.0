<?php
session_start();
include("conexao.php");

// 1. Proteção: Garante que apenas utilizadores com perfil 'admin' podem aceder
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_perfil'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// 2. Consultas para obter as Métricas / Estatísticas do Sistema
$sql_users = "SELECT COUNT(*) as total FROM utilizadores";
$res_users = $conexao->query($sql_users);
$total_users = ($res_users) ? $res_users->fetch_assoc()['total'] : 0;

$sql_domesticos = "SELECT COUNT(*) as total FROM animais_domesticos";
$res_domesticos = $conexao->query($sql_domesticos);
if (!$res_domesticos) { 
    $sql_domesticos = "SELECT COUNT(*) as total FROM animais";
    $res_domesticos = $conexao->query($sql_domesticos);
}
$total_domesticos = ($res_domesticos) ? $res_domesticos->fetch_assoc()['total'] : 0;

$sql_selvagens = "SELECT COUNT(*) as total FROM animais_selvagens";
$res_selvagens = $conexao->query($sql_selvagens);
$total_selvagens = ($res_selvagens) ? $res_selvagens->fetch_assoc()['total'] : 0;

// 3. Consultas de dados para a Listagem Geral de Controlo
$sql_lista_usuarios = "SELECT id, nome, email, perfil FROM utilizadores ORDER BY id DESC";
$resultado_usuarios = $conexao->query($sql_lista_usuarios);

// Busca Alertas Silvestres para Moderação do Admin
$sql_lista_selvagens = "SELECT id, especie, localizacao, urgencia, status FROM animais_selvagens ORDER BY id DESC";
$resultado_selvagens = $conexao->query($sql_lista_selvagens);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bioresgate - Painel do Administrador</title>
    <link rel="stylesheet" href="estilo.css">
    <style>
        .container-admin { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
        .grid-estatisticas { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 40px; }
        .card-metrica { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.05); text-align: center; border-left: 5px solid #4a90e2; }
        .card-metrica h3 { margin: 0; color: #666; font-size: 16px; text-transform: uppercase; }
        .card-metrica .numero { font-size: 36px; font-weight: bold; color: #333; margin: 10px 0 0 0; }
        .seccao-tabela { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.05); margin-bottom: 30px; }
        .tabela-admin { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .tabela-admin th, .tabela-admin td { text-align: left; padding: 12px 15px; border-bottom: 1px solid #eee; font-size: 14px; }
        .tabela-admin th { background-color: #f8f9fa; color: #555; font-weight: bold; }
        .tabela-admin tr:hover { background-color: #f9f9f9; }
        .badge-perfil { display: inline-block; padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: bold; text-transform: uppercase; }
        .perfil-admin { background-color: #d9534f; color: white; }
        .perfil-ong { background-color: #f0ad4e; color: white; }
        .perfil-autoridade { background-color: #0275d8; color: white; }
        .perfil-cidadao { background-color: #5cb85c; color: white; }
        .btn-acao { display: inline-block; padding: 5px 10px; border-radius: 4px; text-decoration: none; font-size: 12px; font-weight: bold; margin-right: 5px; color: white; }
        .btn-editar { background-color: #f0ad4e; }
        .btn-eliminar { background-color: #d9534f; }
    </style>
</head>
<body>

    <header>
        <h1>⚙️ Painel de Controle do Administrador</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="painel_admin.php">Painel Geral</a>
            <a href="logout.php" style="background-color: #d32f2f; color: white; padding: 5px 10px; border-radius: 4px;">Sair</a>
        </nav>
    </header>

    <main class="container-admin">
        <div style="margin-bottom: 25px;">
            <h2>Bem-vindo, <?php echo htmlspecialchars($_SESSION['usuario_nome']); ?>!</h2>
            <p>Gerenciamento geral da plataforma Bioresgate, monitorização e moderação ativa.</p>
        </div>

        <div class="grid-estatisticas">
            <div class="card-metrica" style="border-left-color: #5cb85c;">
                <h3>👤 Utilizadores</h3>
                <div class="numero"><?php echo $total_users; ?></div>
            </div>
            <div class="card-metrica" style="border-left-color: #f0ad4e;">
                <h3>🐶 Domésticos</h3>
                <div class="numero"><?php echo $total_domesticos; ?></div>
            </div>
            <div class="card-metrica" style="border-left-color: #d9534f;">
                <h3>🚨 Alertas Ativos</h3>
                <div class="numero"><?php echo $total_selvagens; ?></div>
            </div>
        </div>

        <div class="seccao-tabela">
            <h3>👥 Gestão de Contas de Utilizadores</h3>
            <table class="tabela-admin">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome / Entidade</th>
                        <th>E-mail</th>
                        <th>Perfil</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($resultado_usuarios && $resultado_usuarios->num_rows > 0): ?>
                        <?php while ($user = $resultado_usuarios->fetch_assoc()): 
                            $classe_badge = 'perfil-cidadao';
                            $p = strtolower($user['perfil']);
                            if ($p == 'admin') $classe_badge = 'perfil-admin';
                            if ($p == 'ong') $classe_badge = 'perfil-ong';
                            if ($p == 'autoridade') $classe_badge = 'perfil-autoridade';
                        ?>
                            <tr>
                                <td>#<?php echo $user['id']; ?></td>
                                <td><strong><?php echo htmlspecialchars($user['nome']); ?></strong></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td><span class="badge-perfil <?php echo $classe_badge; ?>"><?php echo $user['perfil']; ?></span></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="seccao-tabela">
            <h3>🛡️ Moderação Activa de Ocorrências (Fauna Silvestre)</h3>
            <p style="font-size:13px; color:#777;">Como Administrador, podes editar ou remover qualquer publicação que viole os termos da plataforma.</p>
            <table class="tabela-admin">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Espécie</th>
                        <th>Localização</th>
                        <th>Urgência</th>
                        <th>Estado</th>
                        <th>Ações Administrativas</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($resultado_selvagens && $resultado_selvagens->num_rows > 0): ?>
                        <?php while ($selvagem = $resultado_selvagens->fetch_assoc()): ?>
                            <tr>
                                <td>#<?php echo $selvagem['id']; ?></td>
                                <td><strong><?php echo htmlspecialchars($selvagem['especie']); ?></strong></td>
                                <td><?php echo htmlspecialchars($selvagem['localizacao']); ?></td>
                                <td><?php echo $selvagem['urgencia']; ?></td>
                                <td><em><?php echo $selvagem['status']; ?></em></td>
                                <td>
                                    <a href="editar_animal.php?id=<?php echo $selvagem['id']; ?>&tabela=animais_selvagens" class="btn-acao btn-editar">✏️ Editar</a>
                                    <a href="eliminar_publicacao.php?id=<?php echo $selvagem['id']; ?>&tabela=animais_selvagens" class="btn-acao btn-eliminar" onclick="return confirm('MODERAÇÃO: Tens a certeza que desejas eliminar definitivamente esta publicação?');">🗑️ Apagar</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align:center; color:#888;">Nenhum alerta silencioso registado para moderação.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

    <?php include("componente_modal.php"); ?>

</body>
</html>