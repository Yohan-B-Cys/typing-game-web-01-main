<?php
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
    // Verifica se campos obrigatórios estão vazios 
    if(empty($_POST['name']) || empty($_POST['email']) || empty($_POST['password']) || empty($_POST['confirm_password'])){
        header("Location: ../register.php?error=Preencha todos os campos");
        exit();
    }

    // Valida o formato do E-mail (usa REGEX)
    // REGEX: Verifica se o campo segue o padrão de uma string de e-mail
    if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        header("Location: ../register.php?error=Formato de e-mail inválido");
        exit();
    }

    // Aplica a validação nos dados recebidos (sanitização)
    $nameInput = verifica_campo($_POST['name']);
    $emailInput = verifica_campo($_POST['email']);

    // - Não é recomendado usar "htmlspecialchars" e "stripslashes" na senha, pois será 
    // inserida na forma de HASH e isso pode alterar caracteres especiais da string.
    // - Usar apenas o "trim" para remover os espaços antes e depois da string digitada
    $passwordInput = trim($_POST['password']);
    $confirmInput = trim($_POST['confirm_password']);

    // Verifica se a senha tem no mínimo 6 e no máximo 128 caracteres
    if(strlen($passwordInput) < 6 || strlen($passwordInput) > 128) { 
        header("Location: ../register.php?error=A senha deve ter entre 6 e 128 caracteres");
        exit();
    }

    // Verifica se as senhas são iguais
    if ($passwordInput !== $confirmInput) {
        header("Location: ../register.php?error=Senhas não conferem");
        exit();
    }

    // Proteção contra SQL Injection
    $name = mysqli_real_escape_string($conn, $nameInput);
    $email = mysqli_real_escape_string($conn, $emailInput);

    // Pesquisa se nome de usuário (apelido) ou e-mail estão no banco
    $check_user = "SELECT name, email FROM users WHERE name = '$name' OR email = '$email'";
    $result_check = mysqli_query($conn, $check_user);

    // Verifica se nome de usuário (apelido) ou e-mail já existem 
    if (mysqli_num_rows($result_check) > 0) {
        $row = mysqli_fetch_assoc($result_check);
        // Se e-mail foi encontrado no banco
        if($row['email'] === $emailInput){
            // Avisa que e-mail já está cadastrado
            header("Location: ../register.php?error=Este email já está cadastrado");
        // Se e-mail não foi encontrado no banco, apenas o nome de usuário está cadastrado 
        } else {
            // Avisa que nome de usuário já está cadastrado
            header("Location: ../register.php?error=Este nome de usuário já está em uso");
        }

        exit();
    }

    // Cria conta com senha criptografada
    // O HASH gera uma string segura que não contém caracteres perigosos 
    // para o banco de dados
    $hashed_password = password_hash($passwordInput, PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$hashed_password')";

    if (mysqli_query($conn, $sql)) {
        header("Location: ../login.php?success=Conta criada com sucesso");
    } else {
        header("Location: ../register.php?error=Erro ao criar conta");
    }

    exit();
}

mysqli_close($conn);
?>
