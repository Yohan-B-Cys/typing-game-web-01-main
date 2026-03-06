<?php
// Inclui o arquivo que verifica se o usuário está autenticado
// Se não estiver logado, redireciona para a página de login
require 'db/auth_check.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Partida | Fast Type</title>
    <!-- Carrega Bootstrap  -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Carrega CSS -->
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <!-- Menu de navegação -->
    <!-- bg-transparent deixa o fundo invisível, apenas os elementos ficam visíveis  -->
    <nav class="navbar navbar-dark bg-transparent px-4 py-3 shrink-0">
        <div class="d-flex w-100 justify-content-end align-items-center">
            <!-- Container alinhado a direita com espaçamento entre elementos -->
            <div class="d-flex gap-2 align-items-center">
                <!-- Exibe o nome do usuário (protegido contra XSS) -->
                <span class="navbar-text me-3">Olá, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                <a href="league.php" class="btn btn-outline-warning">Ir ao Painel</a>
                <!-- Encerra a sessão do usuário -->
                <a href="db/logout.php" class="btn btn-outline-danger">Sair</a>
            </div>
        </div>
    </nav>

    <!-- Container principal do jogo -->
    <div id="game-container" class="text-center">
        <h1 class="mb-5">Fast Type</h1>

        <!-- Painel de tempo e pontuação -->
        <!-- text-yellow é uma classe para cor amarela -->
        <div class="d-flex justify-content-center gap-5 mb-4 text-yellow h4">
            <div>Tempo: <span id="timer">30</span>s</div>
            <div>Pontos: <span id="score">0</span></div>
        </div>

        <!-- Área onde as palavras são exibidas para digitação -->
        <!-- tabindex="0": área do texto recebe foco do teclado -->
        <div id="words-display" class="mb-4 text-start p-3 border rounded border-secondary" tabindex="0">
        </div>
        
        <!-- Campo invisível para receber digitação -->
        <!-- Posicionado fora da tela para não atrapalhar visualmente -->
        <input type="text" id="typing-input" style="opacity: 0; position: absolute; z-index: -1;">
        
        <h5 id="focus-message" class="text-muted mt-2 text-yellow">Clique na caixa ou comece a digitar...</h5>

        <!-- Tela de fim de jogo, inicialmente oculta (d-none) -->
        <!-- position-fixed: cobre toda a tela, sobrepondo o conteúdo -->
        <div id="end-screen" class="d-none position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" style="z-index: 999;">
            <div class="card bg-dark border border-warning p-5 text-center">
                <h2 class="mb-3">Fim de Jogo!</h2>
                <p class="h4 mb-4 text-yellow">Sua pontuação final: <span id="final-score" class="text-yellow">0</span></p>
                <div class="d-grid gap-3">
                    <!-- Para reiniciar o jogo sem recarregar a página -->
                    <button id="btn-restart" class="btn btn-yellow btn-lg">Jogar Novamente</button>
                    <a href="league.php" class="btn btn-outline-light">Ver Ligas / Ranking</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Script que gerencia a lógica do jogo -->
    <script src="script.js"></script>
</body>
</html>
