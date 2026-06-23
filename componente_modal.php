<?php
// Garante que a sessão está ativa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Se existir uma mensagem de sucesso na sessão, exibe a modal
if (isset($_SESSION['sucesso_titulo']) && isset($_SESSION['sucesso_texto'])): 
?>
    <style>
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
            margin-top: 0;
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

    <div class="modal-fundo" id="janelaModalUniversal">
        <div class="modal-conteudo">
            <div class="modal-icone">✓</div>
            <h2><?php echo $_SESSION['sucesso_titulo']; ?></h2>
            <p><?php echo $_SESSION['sucesso_texto']; ?></p>
            <button class="btn-modal-ok" onclick="fecharModalUniversal()">OK</button>
        </div>
    </div>

    <script>
        function fecharModalUniversal() {
            var modal = document.getElementById('janelaModalUniversal');
            if(modal) {
                modal.style.display = 'none';
            }
        }
    </script>

<?php 
    // Limpa as variáveis para a modal não reaparecer ao atualizar a página
    unset($_SESSION['sucesso_titulo']);
    unset($_SESSION['sucesso_texto']);
endif; 
?>