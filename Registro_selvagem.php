<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resgate de Animais - Alerta Silvestre</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>

    <header>
        <h1>🐾 Resgate e Adoção</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="lista_animal.php">Ver Animais</a>
            <a href="cadastro_animal.php">cadastrar_domestico</a>
            <a href="Registro_selvagem.php">alerta_silvestre</a>
            <a href="login.php">login / minha conta</a>
        </nav>
    </header>

    <main>
        <section class="conteudo-login">
            <div class="card-login" style="max-width: 600px; border-top: 5px solid #ff9800;"> 
                <h2>🚨 Alerta de Fauna Silvestre</h2>
                <p>Avistou um animal selvagem ferido, fora do seu habitat ou em situação de risco? Notifique as autoridades aqui.</p>
<form action="salvar_alerta.php" method="POST" enctype="multipart/form-data">

    <div class="campo-grupo">
        <label>Tipo de Animal Visto:</label>
        <input type="text" name="tipo_animal" placeholder="Ex: Serpente, Macaco, Jacaré..." required>
    </div>

    <div class="campo-grupo">
        <label>Localização / Ponto de Referência:</label>
        <input type="text" name="localizacao" placeholder="Ex: Bairro Benfica, próximo à escola..." required>
    </div>

    <div class="campo-grupo">
        <label>Nível de Urgência:</label>
        <select name="urgencia" required>
            <option value="Baixa">Baixa (Animal ferido/pequeno)</option>
            <option value="Média">Média (Animal em via pública)</option>
            <option value="Alta">Alta (Animal perigoso/oferece risco)</option>
        </select>
    </div>

    <div class="campo-grupo">
        <label>Detalhes Adicionais:</label>
        <textarea name="detalhes" rows="3" placeholder="Ex: O animal está agressivo, está escondido sob uma árvore..."></textarea>
    </div>

    <div class="campo-grupo">
        <label>Fotografia do Animal (Se for seguro fotografar):</label>
        <input type="file" name="foto" accept="image/*" required>
    </div>

    <button type="submit" class="btn-entrar" style="background-color: #d9534f;">Enviar Alerta Urgente</button>
</form>

                <div class="links-ajuda">
                    <p><a href="index.php">← Cancelar e Voltar</a></p>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 - Sistema de Resgate e Adoção de Animais</p>
    </footer>

</body>
</html>
