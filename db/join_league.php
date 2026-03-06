<?php
session_start();
require 'db_connect.php';

// Função de validação
function verifica_campo($texto) {
    // Remove espaços em branco no início e fim do texto
    $texto = trim($texto);
    // Remove barras invertidas do texto
    $texto = stripslashes($texto);
    // Converte caracteres especiais em entidades HTML para segurança
    $texto = htmlspecialchars($texto);
    return $texto;
}

// Verifica se o formulário foi enviado por POST e se o usuário está logado
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['user_id'])) {
    
    // Verificação de campos vazios 
    if(empty($_POST['nome_liga']) || empty($_POST['senha_liga'])){
        header("Location: ../league.php?error=Preencha o código e a senha");
        exit();
    }

    // Sanitização
    $leagueInput = verifica_campo($_POST['nome_liga']);
    $senhaInput = verifica_campo($_POST['senha_liga']);

    // Escape para prevenir SQL Injection
    $league_code = mysqli_real_escape_string($conn, $leagueInput);
    $senha = mysqli_real_escape_string($conn, $senhaInput);
    
    // Obtém ID do jogador
    $user_id = $_SESSION['user_id'];

    // Consulta liga cadastrada
    $sql = "SELECT id FROM leagues WHERE codigo = '$league_code' AND keyword = '$senha'";
    $result = mysqli_query($conn, $sql);

    // Verifica se a consulta encontrou alguma liga com o código informado
    if (mysqli_num_rows($result) > 0) {
        // Obtém os dados da liga
        $row = mysqli_fetch_assoc($result);
        // Obtém o ID da liga
        $league_id = $row['id'];

        // Verifica se o usuário já é membro dessa liga
        $check = mysqli_query($conn, "SELECT id FROM league_members WHERE league_id = '$league_id' AND user_id = '$user_id'");
        
        // Se a consulta não retornar nenhum resultado
        if (mysqli_num_rows($check) == 0) {
            // Insere usuário na liga
            mysqli_query($conn, "INSERT INTO league_members (league_id, user_id) VALUES ('$league_id', '$user_id')");
            header("Location: ../league.php?success=Você entrou na liga!");
        // Se usuário já membro da liga
        } else {
            header("Location: ../league.php?error=Você já está nesta liga");
        }
    // Se não encontrou a liga
    } else {
        header("Location: ../league.php?error=Liga não encontrada ou senha incorreta");
    }
}
?>
