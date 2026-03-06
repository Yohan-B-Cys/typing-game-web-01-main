<?php
require 'db/auth_check.php';
require 'db/db_connect.php';

$user_id = $_SESSION['user_id'];

// Pesquisa as Ligas que o jogador faz parte (Lista)
$sqlLigas = "SELECT l.id, l.codigo, l.keyword FROM leagues l 
             JOIN league_members lm ON l.id = lm.league_id 
             WHERE lm.user_id = $user_id
             ORDER BY lm.joined_at DESC";
$resLigas = mysqli_query($conn, $sqlLigas);
// JOIN conecta tabelas leagues e league_members usando league_id
// WHERE filtra apenas ligas onde user_id corresponde ao usuário logado
// ORDER BY ordena pela data de entrada (mais recente primeiro)

// Busca histórico de partidas do usuário
$sqlHistorico = "SELECT score, played_at FROM matches 
                 WHERE user_id = $user_id 
                 ORDER BY played_at DESC";
$resHistorico = mysqli_query($conn, $sqlHistorico);
// SELECT apenas score e data da partida
// ORDER BY ordena da partida mais recente para a mais antiga

// Ranking Global Geral - Todos os tempos
$sqlGlobalGeral = "SELECT u.name, SUM(m.score) as total 
                   FROM matches m 
                   JOIN users u ON m.user_id = u.id 
                   GROUP BY u.id 
                   ORDER BY total DESC LIMIT 50";
$resGlobalGeral = mysqli_query($conn, $sqlGlobalGeral);
// SUM() soma todos os scores de cada usuário
// GROUP BY agrupa resultados por usuário (u.id)
// JOIN conecta matches com users para pegar o nome
// LIMIT 50 mostra apenas os 50 primeiros

// Ranking Global - Semanal
$sqlGlobalSemanal = "SELECT u.name, SUM(m.score) as total 
                     FROM matches m 
                     JOIN users u ON m.user_id = u.id 
                     WHERE m.played_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
                     GROUP BY u.id 
                     ORDER BY total DESC LIMIT 50";
$resGlobalSemanal = mysqli_query($conn, $sqlGlobalSemanal);
// DATE_SUB(NOW(), INTERVAL 7 DAY) calcula data de 7 dias atrás
// WHERE filtra apenas partidas dos últimos 7 dias

// Variáveis de controle para exibição
$selectedLeagueCode = "Selecione uma liga"; // Texto padrão
$showLeagueRank = false; // Flag para mostrar/esconder ranking

$resLigaGeral = null;
$resLigaSemanal = null;

// Verifica se usuário selecionou uma liga via parâmetro GET
if (isset($_GET['liga_id'])) {
    $liga_id = intval($_GET['liga_id']); // Converte para inteiro (para segurança)
    
    // Verifica se o usuário logado realmente participa dessa liga
    $checkMember = "SELECT id FROM league_members WHERE league_id = '$liga_id' AND user_id = '$user_id'";
    $resCheck = mysqli_query($conn, $checkMember);

    // Só carrega os dados se o usuário for membro (resultado > 0)
    if (mysqli_num_rows($resCheck) > 0) {
        
        // Busca código da liga para exibir no título
        $resNome = mysqli_query($conn, "SELECT codigo FROM leagues WHERE id = $liga_id");
        
        // Se usuário é membro, busca dados da liga
        if($r = mysqli_fetch_assoc($resNome)) {
            $selectedLeagueCode = "Liga: " . $r['codigo']; // Atualiza título
            $showLeagueRank = true; // Exibe ranking
        }

        // Ranking Geral da Liga
        $sqlLigaGeral = "SELECT u.name, SUM(m.score) as total 
                        FROM league_members lm
                        JOIN users u ON lm.user_id = u.id
                        LEFT JOIN matches m ON u.id = m.user_id
                        WHERE lm.league_id = $liga_id
                        GROUP BY u.id 
                        ORDER BY total DESC";
        $resLigaGeral = mysqli_query($conn, $sqlLigaGeral);
        // LEFT JOIN permite incluir usuários mesmo sem partidas (total = NULL)
        // Filtra apenas membros da liga específica

        // Ranking Semanal da Liga
        // LEFT JOIN inclui filtro de data no próprio JOIN
        $sqlLigaSemanal = "SELECT u.name, SUM(m.score) as total 
                        FROM league_members lm
                        JOIN users u ON lm.user_id = u.id
                        LEFT JOIN matches m ON u.id = m.user_id AND m.played_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
                        WHERE lm.league_id = $liga_id
                        GROUP BY u.id 
                        ORDER BY total DESC";
        $resLigaSemanal = mysqli_query($conn, $sqlLigaSemanal);
    
    } else {
        // Caso o usuário tente acessar um ID de liga que ele não é membro
        $selectedLeagueCode = "Acesso Negado (Você não é membro)";
        $showLeagueRank = false;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ligas | Fast Type</title>
    <!-- Importa Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="estilo.css">
</head>
<body>

    <!--NAVBAR (BARRA DE NAVEGAÇÃO) -->
    <!-- shrink-0: impede que o elemento encolha no layout -->
    <nav class="navbar navbar-dark bg-transparent px-4 py-3 shrink-0">
        <div class="d-flex w-100 justify-content-between align-items-center">
            <h2 class="m-0">Painel do Jogador</h2>
            
            <div class="d-flex gap-2">
                <span class="navbar-text me-3">Olá, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                <a href="index.php" class="btn btn-outline-warning">Voltar ao Jogo</a>
                <a href="db/logout.php" class="btn btn-outline-danger">Sair</a>
            </div>
        </div>

        <!-- ALERTAS -->
        <!-- alert-danger: fundo vermelho para mensagens de erro -->
        <?php if(isset($_GET['error'])): ?>
            <div class="alert alert-danger w-100 mt-2 p-1 text-center"><?php echo htmlspecialchars($_GET['error']); ?></div>
        <?php endif; ?>
        <?php if(isset($_GET['success'])): ?>
            <div class="alert alert-success w-100 mt-2 p-1 text-center"><?php echo htmlspecialchars($_GET['success']); ?></div>
        <?php endif; ?>
    </nav>

    <!-- LAYOUT PRINCIPAL (DASHBOARD) -->
    <div class="dashboard-wrapper">
        
        <div class="col-left">
            <div class="panel-box" style="flex-shrink: 0;">
            <!-- PAINEL DE AÇÕES (CRIAR/ENTRAR EM LIGAS) -->
                <span class="header-pill text-center w-100">Ações</span>
                <form action="db/join_league.php" method="POST" class="mb-3 border-bottom border-secondary pb-3">
                    <small class="fw-bold">Entrar (Código):</small>
                    <div class="input-group input-group-sm mt-1">
                        <!-- text-transform:uppercase: força texto para maiúsculas -->
                        <!-- min/maxlength: validação de 6 caracteres para código -->
                        <input type="text" 
                            name="nome_liga" 
                            class="form-control" 
                            placeholder="Cód" 
                            style="text-transform:uppercase;"
                            minlength="6" 
                            maxlength="6" 
                            oninvalid="this.setCustomValidity('Campo com 6 caracteres')"
                            oninput="this.setCustomValidity('')"
                            required>
                        <input type="password" name="senha_liga" class="form-control" placeholder="Senha" required>
                        <button class="btn btn-dark btn-sm">Entrar</button>
                    </div>
                </form>
                <form action="db/create_league.php" method="POST">
                    <small class="fw-bold">Criar Liga:</small>
                    <div class="input-group input-group-sm mt-1">
                        <!-- min/maxlength: validação de 5 a 12 caracteres para senha -->
                        <input type="password" 
                            name="new_senha"
                            class="form-control"
                            required 
                            minlength="5" 
                            maxlength="12"
                            placeholder="Senha (5 a 12 caracteres)">
                        <button class="btn btn-dark btn-sm">Gerar</button>
                    </div>
                </form>
            </div>

            <div class="panel-box" style="flex: 1; min-height: 0;">
                <!-- LISTA DE LIGAS DO USUÁRIO -->
                <span class="header-pill text-center w-100">Minhas Ligas</span>
                <!-- Classe para área com scroll vertical -->
                <div class="scroll-content mt-2">
                    <div class="list-group">
                        <?php while($liga = mysqli_fetch_assoc($resLigas)): ?>
                            <!-- list-group-item: estilo de item de lista do Bootstrap -->
                            <a href="league.php?liga_id=<?php echo $liga['id']; ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center bg-transparent border-secondary py-2">
                                <span class="fw-bold text-dark"><?php echo htmlspecialchars($liga['codigo']); ?></span>
                                <!-- blur-secret: classe CSS que aplica desfoque -->
                                <span class="fw-bold text-dark blur-secret"><?php echo htmlspecialchars($liga['keyword']); ?></span>
                                <span class="badge bg-dark">Ver</span>
                            </a>
                        <?php endwhile; ?>
                        <?php if(mysqli_num_rows($resLigas) == 0): ?>
                            <div class="text-center text-muted small mt-3">Você não está em nenhuma liga.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div> 

        <div class="col-right">
            
            <div class="panel-box" style="height: 50%;">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="header-pill"><?php echo htmlspecialchars($selectedLeagueCode); ?></span>
                </div>
                <!-- SISTEMA DE ABAS (TABS) -->           
                <?php if($showLeagueRank): ?>
                    <!-- nav-tabs: estilo de abas do Bootstrap -->
                    <!-- role="tablist": acessibilidade (lista de abas) -->
                    <ul class="nav nav-tabs" id="ligaTabs" role="tablist">     
                        <!-- nav-link active: aba ativa por padrão -->
                        <!-- data-bs-toggle="tab": ativa funcionalidade JavaScript de tabs -->
                        <!-- data-bs-target="#liga-geral": vincula ao conteúdo com ID correspondente -->
                        <li class="nav-item" role="presentation"><button class="nav-link active" id="liga-geral-tab" data-bs-toggle="tab" data-bs-target="#liga-geral" type="button" role="tab">Geral</button></li>
       
                        <li class="nav-item" role="presentation"><button class="nav-link" id="liga-semanal-tab" data-bs-toggle="tab" data-bs-target="#liga-semanal" type="button" role="tab">Semanal</button></li>
                    </ul>
                    
                    <!-- tab-pane: conteúdo de uma aba -->
                    <!-- fade: efeito de transição | show active: visível e ativa -->
                    <div class="tab-content scroll-content" id="ligaTabContent">
                        <div class="tab-pane fade show active" id="liga-geral" role="tabpanel">
                            <!-- TABELAS DE RANKING -->
                            <table class="table-custom">
                                <thead><tr><th>#</th><th>Jogador</th><th>Total Geral</th></tr></thead>
                                <tbody>
                                <!-- Loop PHP para gerar linhas da tabela -->
                                <!-- {$pos}: número da posição no ranking -->
                                <!-- ($r['total'] ?? 0): operador null coalescing - mostra 0 se total for NULL -->
                                    <?php 
                                    $pos = 1;
                                    if(mysqli_num_rows($resLigaGeral) > 0) {
                                        while($r = mysqli_fetch_assoc($resLigaGeral)) {
                                            echo "<tr><td>{$pos}</td><td>".htmlspecialchars($r['name'])."</td><td>".($r['total'] ?? 0)."</td></tr>";
                                            $pos++;
                                        }
                                    } else { echo "<tr><td colspan='3'>Sem dados.</td></tr>"; }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="tab-pane fade" id="liga-semanal" role="tabpanel">
                            <table class="table-custom">
                                <thead><tr><th>#</th><th>Jogador</th><th>Total (7 dias)</th></tr></thead>
                                <tbody>
                                    <?php 
                                    $pos = 1;
                                    if(mysqli_num_rows($resLigaSemanal) > 0) {
                                        while($r = mysqli_fetch_assoc($resLigaSemanal)) {
                                            echo "<tr><td>{$pos}</td><td>".htmlspecialchars($r['name'])."</td><td>".($r['total'] ?? 0)."</td></tr>";
                                            $pos++;
                                        }
                                    } else { echo "<tr><td colspan='3'>Nenhum ponto marcado esta semana.</td></tr>"; }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="d-flex align-items-center justify-content-center h-100 text-muted">
                        <?php 
                        echo ($selectedLeagueCode == "Acesso Negado (Você não é membro)") 
                            ? "Você não tem permissão para ver esta liga." 
                            : "Selecione uma liga na esquerda para ver o ranking."; 
                        ?>
                    </div>
                <?php endif; ?>
            </div>
            <!-- LAYOUT DE DUAS COLUNAS INTERNAS -->
            <!-- height: 50%: ocupa metade da altura do col-right -->
            <div class="d-flex gap-3" style="height: 50%;">
                <!-- Histórico (40% largura) -->
                <div class="panel-box" style="width: 40%;">
                    <span class="header-pill text-center">Meu Histórico</span>
                    <div class="scroll-content">
                        <table class="table-custom">
                            <thead><tr><th>Data</th><th>Pontos</th></tr></thead>
                            <tbody>
                                <?php while($h = mysqli_fetch_assoc($resHistorico)): ?>
                                <tr>
                                    <td><?php echo date('d/m H:i', strtotime($h['played_at'])); ?></td>
                                    <td class="fw-bold"><?php echo $h['score']; ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- Ranking Global (60% largura) -->
                <div class="panel-box" style="width: 60%;">
                    <span class="header-pill text-center">Ranking Global (Top 50)</span>
                    <ul class="nav nav-tabs" id="globalTabs" role="tablist">
                        <li class="nav-item"><button class="nav-link active" id="global-geral-tab" data-bs-toggle="tab" data-bs-target="#global-geral" type="button">Geral</button></li>
                        <li class="nav-item"><button class="nav-link" id="global-semanal-tab" data-bs-toggle="tab" data-bs-target="#global-semanal" type="button">Semanal</button></li>
                    </ul>

                    <div class="tab-content scroll-content">
                        <div class="tab-pane fade show active" id="global-geral">
                            <table class="table-custom">
                                <thead><tr><th>#</th><th>Jogador</th><th>Total</th></tr></thead>
                                <tbody>
                                    <?php $pos = 1; while($g = mysqli_fetch_assoc($resGlobalGeral)): ?>
                                        <tr><td><?php echo $pos++; ?></td><td><?php echo htmlspecialchars($g['name']); ?></td><td><?php echo $g['total']; ?></td></tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="tab-pane fade" id="global-semanal">
                            <table class="table-custom">
                                <thead><tr><th>#</th><th>Jogador</th><th>Total (7 dias)</th></tr></thead>
                                <tbody>
                                    <?php $pos = 1; while($gs = mysqli_fetch_assoc($resGlobalSemanal)): ?>
                                        <tr><td><?php echo $pos++; ?></td><td><?php echo htmlspecialchars($gs['name']); ?></td><td><?php echo $gs['total']; ?></td></tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div> 
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
