<?php
session_start();
require 'db_connect.php';

// Armazena os dados JSON recebidos
// "php://input" é um stream que permite ler dados brutos do corpo da requisição
// json_decode converte o JSON em um objeto PHP para manipulação
$data = json_decode(file_get_contents("php://input"));

// Verifica se o usuário está logado (tem session user_id) e se o score foi enviado no JSON
if (isset($_SESSION['user_id']) && isset($data->score)) {
    // Obtém o ID do usuário da sessão
    $user_id = $_SESSION['user_id'];
    // Converte o score para inteiro para segurança (intval)
    $score = intval($data->score);
    
    // Insere partida no banco
    // Prepara a consulta SQL com placeholders (?) para evitar SQL Injection
    $stmt = mysqli_prepare($conn, "INSERT INTO matches (user_id, score) VALUES (?, ?)");
    
    // Vincula os parâmetros aos placeholders
    // Vincula dois parâmetros inteiros "ii" => (user_id e score)
    mysqli_stmt_bind_param($stmt, "ii", $user_id, $score);
    
    // Executa a query preparada com os parâmetros vinculados
    if(mysqli_stmt_execute($stmt)) {
         // Se a execução for bem-sucedida, retorna JSON de sucesso
        echo json_encode(["status" => "success"]);
    } else {
        // Se falhar, retorna JSON de erro
        echo json_encode(["status" => "error"]);
    }
    
    // Fecha o statement para liberar recurso
    mysqli_stmt_close($stmt);
}
?>
