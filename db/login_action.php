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
if ($_SERVER["REQUEST_METHOD"] == "POST") {   
    // Verifica campos vazios 
    if(empty($_POST['email']) || empty($_POST['password'])){
        header("Location: ../login.php?error=Preencha todos os campos");
        exit();
    }

    // Sanitiza os dados de entrada
    $emailInput = verifica_campo($_POST['email']);
    // Apenas remove espaços antes e depois da senha:
    // Senha está armarzenada como HASH e a remoção de caracteres especiais,
    // pode impedir a correta validação no que está guardado no banco
    $passwordInput = trim($_POST['password']);

    // Proteção SQL Injection para o email
    $email = mysqli_real_escape_string($conn, $emailInput);

    // Pesquisa usuário com e-mail e senha no banco
    $sql = "SELECT id, name, password FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    // Verifica se a consulta retornou alguma linha (se o usuário existe no banco)
    if (mysqli_num_rows($result) > 0) {
        // Obtém a linha do resultado
        $row = mysqli_fetch_assoc($result);
        
        // Verifica a senha
        if (password_verify($passwordInput, $row['password'])) {
            // Se a senha estiver correta, cria a sessão do usuário
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['name'];
            header("Location: ../index.php");
        } else {
            // Se a senha estiver incorreta, redireciona com mensagem de erro
            header("Location: ../login.php?error=E-mail ou Senha incorreta");
        }

        exit();
    } else {
        // Se não encontrar o usuário, redireciona com mensagem de erro
        header("Location: ../login.php?error=E-mail ou Senha incorreta");
    }

    exit();
}

mysqli_close($conn);
?>
