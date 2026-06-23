<!DOCTYPE html>
<html lang="pt-br">
    <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>resgante Animal-Login</title>
    <link rel="stylesheet" href="estilo.css">
    
    </head>
<body>
<header>
    <h1>Resgante e Adoção</h1>
    <nav>
<a href="index.php">home</a>
<a href="lista_animal.php">ver animais</a>
<a href="login.php">login</a>
 </nav>
</header>

<main>
    <section class="conteudo-login">
        <div class="card-login">
            <h2>aceder ao sistema</h2>
            <p>Selecione o seu perfil e insira as suas credencias de accesso.</p>
             
            <form action="validar_login.php" method="POST">

    <div class="campo-grupo">
        <label>tipo de utilizador:</label>
        <select name="perfil" required>
    <option value="" disabled selected>--escolha o seu perfil--</option>
    <option value="comum">Cidadão(comum)</option> <option value="ong">ONG / Protetor</option>
    <option value="autoridade">Autoridade Ambiental</option>
    <option value="admin">Administrador</option>
</select>

    </div>

    <div class="campo-grupo">
        <label>E-mail ou credencial:</label>
        <input type="email" name="email" placeholder="teste@email.com" required>
    </div>

    <div class="campo-grupo">
        <label>Senha de Acesso:</label>
        <input type="password" name="senha" placeholder="Insira a sua senha" required>
    </div>

    <button type="submit" class="btn-entrar">Entrar</button>
</form>
            <div class="links-ajuda">
            <p>não tem uma conta? <a href="cadastro.php" style="color: #2e7d32; font-weight: bold;">registe-se aqui.</a>
                <p><a href="index.php">voltar para a pagina principal</a></p>

            </div>

        </div>

    </section>
</main>
<footer>
    <p>&copy; 2026 - sistema de resgate e adoção de animais</p>
</footer>
</body>
</html>