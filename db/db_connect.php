<?php
// Desativa os relatórios de erro automáticos do MySQLi
// Evita que erros gerados na primeira execução parem o processamento do banco
mysqli_report(MYSQLI_REPORT_OFF);

// Credenciais do banco de dados
$servername = "localhost";
$username = "root";
$password = ""; 
$dbname = "typinggame";

// Cria a conexão (mas ainda não seleciona o banco)
$conn = mysqli_connect($servername, $username, $password);

// Verifica conexão
if (!$conn) {
    die("Falha na conexão: " . mysqli_connect_error());
}

// Tenta selecionar o banco de dados:
// Recebe true se existir ou false senão existir
$db_selected = mysqli_select_db($conn, $dbname);

// Se banco de dados não foi encontrado e o arquivo acessado na página não é o setup (criação do banco) exibe mensagem
if (!$db_selected && basename($_SERVER['PHP_SELF']) != 'create_db_tables.php') {
    die("O banco de dados '$dbname' não existe.<br>
        Execute o arquivo <a href='create_db_tables.php'>create_db_tables.php</a> para criar banco.");
}

// Permite caracteres com acentos funcionem corretamente
mysqli_set_charset($conn, "utf8mb4");
?>
