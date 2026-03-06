<?php
session_start();

// Se não tiver ID na sessão (usuário não logado), redireciona para o login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
