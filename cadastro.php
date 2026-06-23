<?php
session_start();
include("conexao.php");

$mensagem = "";
$tipo_mensagem = "";

// Verifica se o formulário foi enviado via POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // 1. Captura de campos comuns
    $nome   = $conexao->real_escape_string($_POST['nome']);
    $email  = $conexao->real_escape_string($_POST['email']);
    $senha  = $_POST['senha']; 
    $perfil = $conexao->real_escape_string($_POST['perfil']);

    // Criptografia da senha
    $senha_final = password_hash($senha, PASSWORD_DEFAULT);

    // 2. Captura de campos específicos (Garante NULL se estiver vazio)
    $registro_ong   = (!empty($_POST['registro_ong']))   ? "'" . $conexao->real_escape_string($_POST['registro_ong']) . "'"   : "NULL";
    $telefone_ong   = (!empty($_POST['telefone_ong']))   ? "'" . $conexao->real_escape_string($_POST['telefone_ong']) . "'"   : "NULL";
    $endereco_ong   = (!empty($_POST['endereco_ong']))   ? "'" . $conexao->real_escape_string($_POST['endereco_ong']) . "'"   : "NULL";
    $id_fiscal      = (!empty($_POST['id_fiscal']))      ? "'" . $conexao->real_escape_string($_POST['id_fiscal']) . "'"      : "NULL";
    $departamento   = (!empty($_POST['departamento']))   ? "'" . $conexao->real_escape_string($_POST['departamento']) . "'"   : "NULL";

    // 3. Verifica se o e-mail já existe na tabela 'utilizadores'
    $verificar = $conexao->query("SELECT id FROM utilizadores WHERE email = '$email'");

    if ($verificar && $verificar->num_rows > 0) {
        $mensagem = "Este e-mail já está registado no sistema!";
        $tipo_mensagem = "erro";
    } else {
        
        // 4. Query SQL linear e segura
        $sql = "INSERT INTO utilizadores (nome, email, senha, perfil, registro_ong, telefone_institucional, endereco_sede, id_fiscal, departamento_fiscal) 
                VALUES ('$nome', '$email', '$senha_final', '$perfil', $registro_ong, $telefone_ong, $endereco_ong, $id_fiscal, $departamento)";

        if ($conexao->query($sql)) {
            // Cadastro concluído com sucesso! Redireciona para o login
            header("Location: index.php?cadastro=sucesso");
            exit();
        } else {
            $mensagem = "Erro ao criar conta: " . $conexao->error;
            $tipo_mensagem = "erro";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Conta - Bioresgate</title>
    <link rel="stylesheet" href="estilo.css">
    <style>
        body {
            background-color: #f4f6f9;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .auth-container { 
            max-width: 500px; 
            margin: 50px auto; 
            padding: 40px; 
            background: white; 
            border-radius: 12px; 
            box-shadow: 0 4px 20px rgba(0,0,0,0.08); 
            border-top: 5px solid #2e7d32; 
        }
        
        .auth-container h2 { 
            text-align: center; 
            margin-bottom: 25px; 
            color: #2e7d32; 
            font-size: 28px;
            font-weight: bold;
        }
        
        .form-group { 
            margin-bottom: 20px; 
        }
        
        .form-group label { 
            display: block; 
            margin-bottom: 8px; 
            font-weight: bold; 
            color: #2e7d32; 
            font-size: 14px;
        }
        
        .form-group input, .form-group select { 
            width: 100%; 
            padding: 12px; 
            border: 1px solid #ccc; 
            border-radius: 6px; 
            box-sizing: border-box; 
            font-size: 15px;
            background-color: #f9f9f9;
            transition: border-color 0.2s, background-color 0.2s;
        }

        .form-group input:focus, .form-group select:focus {
            border-color: #2e7d32;
            background-color: #fff;
            outline: none;
        }
        
        .btn-auth { 
            width: 100%; 
            background-color: #2e7d32; 
            color: white; 
            padding: 14px; 
            border: none; 
            border-radius: 6px; 
            font-size: 16px; 
            font-weight: bold; 
            cursor: pointer; 
            transition: background-color 0.2s;
            margin-top: 10px;
        }
        
        .btn-auth:hover { 
            background-color: #1b5e20; 
        }
        
        .alert { 
            padding: 12px; 
            border-radius: 6px; 
            margin-bottom: 20px; 
            text-align: center; 
            font-weight: bold; 
        }
        .alert.erro { background-color: #ffebee; color: #c62828; border: 1px solid #c62828; }
        
        .auth-footer {
            text-align: center; 
            margin-top: 25px;
            font-size: 14px;
            color: #555;
        }

        .auth-footer a {
            color: #2e7d32;
            text-decoration: none;
            font-weight: bold;
        }

        .auth-footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="auth-container">
    <h2>Criar Conta</h2>
    
    <?php if (!empty($mensagem)): ?>
        <div class="alert <?php echo $tipo_mensagem; ?>"><?php echo $mensagem; ?></div>
    <?php endif; ?>

    <form action="cadastro.php" method="POST" id="formCadastro">
        
        <div class="form-group">
            <label for="nome">Nome Completo / Instituição</label>
            <input type="text" id="nome" name="nome" required placeholder="Ex: Amady Kundy ou ONG Patas">
        </div>

        <div class="form-group">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" required placeholder="seuemail@gmail.com">
        </div>

        <div class="form-group">
            <label for="senha">Palavra-passe (Senha)</label>
            <input type="password" id="senha" name="senha" required placeholder="No mínimo 6 caracteres">
        </div>

        <div class="form-group">
    <label for="perfil">Tipo de Perfil</label>
    <select id="perfil" name="perfil" required onchange="ajustarFormulario()">
        <option value="comum">Cidadão (comum)</option> <option value="ong">ONG / Protetor (Requisitos Específicos)</option>
        <option value="autoridade">Autoridade Ambiental (Fiscalização)</option>
    </select>
</div>
        </div>

        <div id="campos_ong" style="display: none; background: #e8f5e9; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #2e7d32;">
            <h4 style="color: #1b5e20; margin-top: 0; margin-bottom: 10px;">📋 Requisitos de ONG</h4>
            <div class="form-group">
                <label for="registro_ong" style="color: #1b5e20;">Nº de Registro / Alvará da ONG</label>
                <input type="text" id="registro_ong" name="registro_ong" placeholder="Ex: Reg. No 123/INAC">
            </div>
            <div class="form-group">
                <label for="telefone_ong" style="color: #1b5e20;">Telefone Institucional</label>
                <input type="text" id="telefone_ong" name="telefone_ong" placeholder="Ex: 9XXXXXXXX">
            </div>
            <div class="form-group">
                <label for="endereco_ong" style="color: #1b5e20;">Endereço da Sede</label>
                <input type="text" id="endereco_ong" name="endereco_ong" placeholder="Província, Município, Bairro">
            </div>
        </div>

        <div id="campos_autoridade" style="display: none; background: #e3f2fd; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #1565c0;">
            <h4 style="color: #0d47a1; margin-top: 0; margin-bottom: 10px;">🛡️ Credenciais de Fiscalização</h4>
            <div class="form-group">
                <label for="id_fiscal" style="color: #0d47a1;">Número do ID Fiscal / Carteira Funcional</label>
                <input type="text" id="id_fiscal" name="id_fiscal" placeholder="Ex: MINAMB-2026-XXXX">
            </div>
            <div class="form-group">
                <label for="departamento" style="color: #0d47a1;">Departamento / Ministério</label>
                <input type="text" id="departamento" name="departamento" placeholder="Ex: Direção Nacional do Ambiente">
            </div>
        </div>

        <button type="submit" class="btn-auth">Registar Conta</button>
    </form>

    <div class="auth-footer">
        Já tem uma conta? <a href="login.php">Faça Login</a>
    </div>
</div>

<script>
function ajustarFormulario() {
    const perfil = document.getElementById('perfil').value;
    const blocoOng = document.getElementById('campos_ong');
    const blocoAutoridade = document.getElementById('campos_autoridade');

    const inputsOng = blocoOng.querySelectorAll('input');
    const inputsAutoridade = blocoAutoridade.querySelectorAll('input');

    if (perfil === 'ong') {
        blocoOng.style.display = 'block';
        blocoAutoridade.style.display = 'none';
        inputsOng.forEach(input => input.required = true);
        inputsAutoridade.forEach(input => input.required = false);
    } 
    else if (perfil === 'autoridade') {
        blocoOng.style.display = 'none';
        blocoAutoridade.style.display = 'block';
        inputsOng.forEach(input => input.required = false);
        inputsAutoridade.forEach(input => input.required = true);
    } 
    else {
        blocoOng.style.display = 'none';
        blocoAutoridade.style.display = 'none';
        inputsOng.forEach(input => input.required = false);
        inputsAutoridade.forEach(input => input.required = false);
    }
}
</script>

</body>
</html>