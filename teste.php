<?php
// Aumenta o tempo limite de execução do script para 5 minutos, pois a geração de dados pode ser demorada
set_time_limit(300); 
// Inclui o arquivo de conexão com o banco de dados
require 'db/db_connect.php';

// === LIMPEZA DAS TABELAS ===
// Desativa a verificação de chaves estrangeiras para permitir esvaziar as tabelas sem erros de integridade
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0");
// Lista das tabelas que serão esvaziadas, na ordem correta para evitar problemas com relações
$tables = ['matches', 'league_members', 'leagues', 'users'];
foreach ($tables as $table) {
    // Remove todos os dados de cada tabela, mas mantém a estrutura
    mysqli_query($conn, "TRUNCATE TABLE $table");
}

// Reativa a verificação de chaves estrangeiras após a limpeza
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1");

// === CRIAR USUÁRIOS ===
// Lista de nomes de usuário que serão criados para teste
$nomes = [
    "jsilva", "bsouza", "clima", "drocha", "ealves", "fdias", "gpires", "hcosta", 
    "imartins", "jmendes", "knunes", "lcarvalho", "mviana", "nlopes", "oramos", 
    "pgomes", "qreis", "raraujo", "scastro", "tmoura", "usmith", "vfarias", 
    "wluz", "xbrito", "ysales"
];

// Cria um hash da senha padrão "123456" para todos os usuários de teste
$senhaPadrao = password_hash("123456", PASSWORD_DEFAULT);
// Array que armazena os IDs dos usuários recém-criadosr
$userIds = [];

foreach ($nomes as $nome) {
    // Gera um email baseado no nome do usuário
    $email = $nome . "@teste.com";
    
    // Insere o usuário no banco de dados
    $sql = "INSERT INTO users (name, email, password) VALUES ('$nome', '$email', '$senhaPadrao')";
    mysqli_query($conn, $sql);
    // Armazena o ID do último usuário inserido
    $userIds[] = mysqli_insert_id($conn);
}

// Conta o total de usuários criados
$usersCount = count($userIds);

// === CRIAR LIGAS ===
$ligasIds = [];
// Cria 5 ligas de teste
for ($i = 1; $i <= 5; $i++) {
    // Escolhe um usuário aleatório para ser o dono da liga
    $owner = $userIds[array_rand($userIds)];
    // Gera um código e senha padrão para a liga
    $codigo = "LIGA0" . $i;
    $senha = "senha" . $i;
    
    // Insere a liga no banco de dados
    mysqli_query($conn, "INSERT INTO leagues (codigo, keyword, owner_id) VALUES ('$codigo', '$senha', '$owner')");
    $ligasIds[] = mysqli_insert_id($conn);
    
    // Insere o dono como membro da liga que ele criou
    $lastId = mysqli_insert_id($conn);
    mysqli_query($conn, "INSERT INTO league_members (league_id, user_id) VALUES ($lastId, $owner)");
}

$leaguesCount = 5;

// === DISTRIBUIR MEMBROS NAS LIGAS ===
$membersCount = 0;

// Para cada usuário, tenta inscrevê-lo em cada liga com 40% de chance
foreach ($userIds as $uid) {
    foreach ($ligasIds as $lid) {
        // Gera um número aleatório entre 0 e 100 para decidir se o usuário entra na liga
        if (rand(0, 100) < 40) {
            // Verifica se o usuário já é membro da liga para evitar duplicação
            $check = mysqli_query($conn, "SELECT id FROM league_members WHERE league_id = $lid AND user_id = $uid");
            if (mysqli_num_rows($check) == 0) {
                // Insere o usuário como membro da liga
                mysqli_query($conn, "INSERT INTO league_members (league_id, user_id) VALUES ($lid, $uid)");
                $membersCount++;
            }
        }
    }
}

// === GERAR PARTIDAS FICTÍCIAS ===
$matchesCount = 200;
$weeklyCount = 0;
$oldCount = 0;

// Cria 200 partidas com dados aleatórios
for ($i = 0; $i < $matchesCount; $i++) {
    // Escolhe um usuário aleatório para ser o jogador da partida
    $uid = $userIds[array_rand($userIds)];
    // Gera uma pontuação aleatória entre 10 e 350
    $score = rand(10, 350);
    
    // Decide aleatoriamente se a partida é recente (últimos 7 dias) ou antiga (8-60 dias atrás)
    if (rand(0, 100) < 40) {
        // Partida recente: aparece no ranking semanal
        $daysAgo = rand(0, 6);
        $weeklyCount++;
    } else {
        // Partida antiga: aparece apenas no ranking geral
        $daysAgo = rand(8, 60);
        $oldCount++;
    }
    
    // Calcula a data da partida subtraindo dias da data atual
    $date = date('Y-m-d H:i:s', strtotime("-$daysAgo days"));
    // Insere a partida no banco de dados
    mysqli_query($conn, "INSERT INTO matches (user_id, score, played_at) VALUES ($uid, $score, '$date')");
}

// Fecha a conexão com o banco de dados
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dados de teste | Fast Type</title>
</head>
    <body>

    <h1>Gerador de dados para teste</h1>
    <p><?php echo $usersCount; ?> usuários criados.</p>
    <p>Senha padrão: '123456'.</p>
    <p><?php echo $leaguesCount; ?> Ligas criadas (LIGA01 a LIGA05).</p>
    <p><?php echo $membersCount; ?> inscrições em ligas realizadas.</p>
    <p>Partidas geradas: <?php echo $matchesCount; ?></p>
    <p>=> <?php echo $weeklyCount; ?> partidas nos últimos 7 dias (Devem aparecer no ranking semanal).</p>
    <p>=> <?php echo $oldCount; ?> partidas antigas (Devem aparecer APENAS no ranking geral).</p>

    <h2>Dados para Login de Teste</h2>
    <p>Email: jsilva@teste.com (ou bsouza, hcosta...)</p>
    <p>Senha: 123456</p>
    <button onclick="window.location.href='login.php'">Ir para Login</button>
</body>
</html>
