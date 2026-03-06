<?php
require 'db_connect.php';

// Reset do banco
$sqlDrop = "DROP DATABASE IF EXISTS $dbname";
mysqli_query($conn, $sqlDrop);

$sqlCreate = "CREATE DATABASE $dbname";
if (mysqli_query($conn, $sqlCreate)) {
    echo "<p>Banco de dados recriado com sucesso!</p>";
} else {
    die("Erro ao criar banco: " . mysqli_error($conn));
}

mysqli_select_db($conn, $dbname);

// Tabela de usuarios
// - UNSIGNED: Não pode armazenar valores negativos
// - CURRENT_TIMESTAMP: Captura data e hora atual do servidor como padrão (DEFAULT)
// - TIMESTAMP: Fornece data e hora atual com base no fuso horário
$sqlUsers = "CREATE TABLE users (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE, 
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

// Tabela de partidas
// - DATETIME: Fornece data e hora atual sem se basear no fuso horário,
// necessário para manter data e hora como foram registradas
$sqlMatches = "CREATE TABLE matches (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT(6) UNSIGNED NOT NULL,
    score INT NOT NULL,
    played_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
)";

// Tabela de ligas
$sqlLeagues = "CREATE TABLE leagues (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(6) NOT NULL UNIQUE,
    keyword VARCHAR(100) NOT NULL,
    owner_id INT(6) UNSIGNED NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
)";

// Tabela de Membros
$sqlMembers = "CREATE TABLE league_members (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    league_id INT(6) UNSIGNED NOT NULL,
    user_id INT(6) UNSIGNED NOT NULL,
    joined_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (league_id) REFERENCES leagues(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
)";

// Executa criação
mysqli_query($conn, $sqlUsers);
mysqli_query($conn, $sqlMatches);
mysqli_query($conn, $sqlLeagues);
mysqli_query($conn, $sqlMembers);

echo "<p>Tabelas atualizadas criadas com sucesso.</p>";
echo '<button onclick="window.location.href=\'../teste.php\'">Gerar dados de teste</button>';
mysqli_close($conn);
?>
