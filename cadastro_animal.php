<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resgate de Animais - Cadastrar Animal</title>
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
            <div class="card-login" style="max-width: 600px;"> <h2>Cadastrar Animal Doméstico</h2>
                <p>Insira as informações do animal para criar um anúncio de adoção ou relato de perda.</p>

                <form action="salvar_animal.php" method="POST" enctype="multipart/form-data">

    <div class="campo-grupo">
        <label>Nome do Animal:</label>
        <input type="text" name="name" placeholder="Ex: Bob, Pipoca..." required>
    </div>

    <div class="campo-grupo">
        <label>Espécie:</label>
        <select name="especie" required>
            <option value="" disabled selected>-- Selecione --</option>
            <option value="Cão">Cão</option>
            <option value="Gato">Gato</option>
            <option value="outros">outros</option>
        </select>
    </div>

    <div class="campo-grupo">
        <label>Estado/Status:</label>
        <select name="status" required>
            <option value="" disabled selected>-- Selecione --</option>
            <option value="Perdido">Perdido</option>
            <option value="Para Adoção">Para Adoção</option>
            <option value="Resgatado">Resgatado</option>
        </select>
    </div>

    <div class="campo-grupo">
        <label>Descrição / Detalhes:</label>
        <textarea name="descricao" rows="4" placeholder="Fale sobre o estado do animal, temperamento, local onde foi visto..." required></textarea>
    </div>

    <div class="campo-grupo">
        <label>Foto do Animal:</label>
        <input type="file" name="foto" accept="image/*" required>
    </div>

    <button type="submit" class="btn-entrar">Cadastrar Animal</button>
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
