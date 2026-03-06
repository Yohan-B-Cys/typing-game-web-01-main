<?php
    session_start();
    session_unset();   // Limpa todas as variáveis de sessão
    session_destroy(); // Remove a sessão do servidor
    header("Location: ../login.php");
    exit();
?>
