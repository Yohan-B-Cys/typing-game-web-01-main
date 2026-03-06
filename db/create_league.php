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
    
    // Verificação de campo vazio para a senha da liga
    if(empty($_POST['new_senha'])){
        // Redireciona com mensagem de erro se a senha não for informada
        header("Location: ../league.php?error=A senha da liga é obrigatória");
        exit();
    }

    // Verifica se a senha tem no mínimo 5 e no máximo 12 caracteres
    if(strlen($_POST['new_senha']) < 5 || strlen($_POST['new_senha']) > 12) { 
        header("Location: ../league.php?error=A senha deve ter entre 5 e 12 caracteres");
        exit();
    }

    // Sanitização e escape da senha:
    // Limpeza para remover caracteres perigosos
    $senhaInput = verifica_campo($_POST['new_senha']);
    // Escapa caracteres especiais para segurança no banco de dados
    $senha = mysqli_real_escape_string($conn, $senhaInput); 
    
    // Obtém o ID do dono da liga da sessão do usuário
    $owner_id = $_SESSION['user_id'];
    
    $codigo_unico = "";
    $existe = true;

    // Loop para gerar o codigo da liga com validação
    // Continua gerando até encontrar um código que não existe no banco
    do {
        // Gera string aleatoria de 6 caracteres
        $chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
        // str_shuffle embaralha, substr pega os 6 primeiros
        $codigo_unico = substr(str_shuffle($chars), 0, 6);
        // Consulta o banco para verificar se o código já existe
        $sqlCheck = "SELECT id FROM leagues WHERE codigo = '$codigo_unico'";
        $res = mysqli_query($conn, $sqlCheck);

        // Se encontrar registros, marca como existente e continua o loop
        if (mysqli_num_rows($res) > 0) {
            $existe = true;
        } else {
            $existe = false;
        }
    } while ($existe);

    // Insere a liga com segurança
    $sql = "INSERT INTO leagues (codigo, keyword, owner_id) VALUES ('$codigo_unico', '$senha', '$owner_id')";
    
    if (mysqli_query($conn, $sql)) {
        $league_id = mysqli_insert_id($conn);
        mysqli_query($conn, "INSERT INTO league_members (league_id, user_id) VALUES ('$league_id', '$owner_id')");
        // Redireciona com mensagem de sucesso mostrando o código da liga
        header("Location: ../league.php?success=Liga criada! Código: " . $codigo_unico);
    } else {
        // Redireciona com mensagem de erro se a inserção falhar
        header("Location: ../league.php?error=Erro ao criar liga");
    }
}
?>
