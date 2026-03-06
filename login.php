<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Fast Type</title>
    <!-- Carrega o Bootstrap  -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Carrega CSS-->
    <link rel="stylesheet" href="estilo.css">
</head>
<!-- Centraliza verticalmente e horizontalmente o conteúdo na página. -->
<body class="d-flex align-items-center justify-content-center">
    <!-- Define layout do cartão, fundo escuro e cores das fontes -->
    <div class="card card-dark p-4" style="width: 100%; max-width: 400px;">
        <h1 class="text-center mb-4">Login</h1>
        
        <!-- Exibe mensagens de erro vindas da URL e 
            impede que caracteres HTML sejam interpretados como código -->
        <?php if(isset($_GET['error'])): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($_GET['error']); ?></div>
        <?php endif; ?>
        <!-- Exibe mensagens de sucesso vindas da URL e
            impede que caracteres HTML sejam interpretados como código -->
        <?php if(isset($_GET['success'])): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($_GET['success']); ?></div>
        <?php endif; ?>

        <!-- Envia os dados para o arquivo 'login_action.php' -->
        <form action="db/login_action.php" method="POST">
            <div class="mb-3">
                <label class="form-label text-yellow">E-mail:</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label text-yellow">Senha:</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <!-- Transforma a div em Grid Layout e adiciona espaçamento entre os itens. -->
            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-yellow">Entrar</button>
            </div>
        </form>
        <div class="mt-3 text-center">
            <a href="register.php" class="text-decoration-none" style="color: #bbb;">Não tem conta? <span class="text-yellow">Registre-se</span></a>
        </div>
    </div>

</body>
</html>
