<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro | Fast Type</title>
    <!-- Carrega o Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Carrega CSS -->
    <link rel="stylesheet" href="estilo.css">
</head>
<!-- Aplica Bootstrap para centralizar o conteúdo vertical e horizontalmente -->
<body class="d-flex align-items-center justify-content-center">
    <!-- Card principal do formulário de registro -->
    <!-- Define layout do cartão, fundo escuro e cores das fontes -->
    <div class="card card-dark p-4" style="width: 100%; max-width: 400px;">
        <h1 class="text-center mb-4">Registre-se</h1>
        <!-- Exibe mensagem de erro vinda da URL pela variável superglobal, caso exista. -->
        <?php if(isset($_GET['error'])): ?>
            <!-- A função htmlspecialchars previne ataques XSS ao escapar caracteres especiais. -->
            <div class="alert alert-danger"><?php echo htmlspecialchars($_GET['error']); ?></div>
        <?php endif; ?>

        <!-- Envia dados para processamento do registro -->
        <form action="db/register_action.php" method="POST">
            <div class="mb-3">
                <label class="form-label text-yellow">Nome de usuário (Apelido):</label>              
                <!-- Campo obrigatório. O back-end verifica se o nome é único no banco de dados -->
                <input type="text" name="name" class="form-control" required>
                <small>*O nome de usuário deve ser único.</small>
            </div>
            <div class="mb-3">
                <label class="form-label text-yellow">E-mail:</label>
                <!-- Input do tipo email com validação do navegador -->
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label text-yellow">Senha:</label>
                <!-- Campo do tipo password para ocultar os caracteres digitados
                    Determina tamanho mínimo e máximo de caracteres para senha -->
                <input type="password" 
                    name="password" 
                    class="form-control" 
                    required 
                    minlength="6" 
                    maxlength="128"
                    placeholder="Senha (entre 6 e 128 caracteres)">
            </div>
            <div class="mb-3">
                <label class="form-label text-yellow">Confirmar Senha:</label>
                <!-- Segundo campo de senha para confirmação. O back-end compara se as duas senhas são iguais -->
                <input type="password" name="confirm_password" class="form-control" required>
            </div>
            <div class="d-grid gap-2">
                <!-- Botão que submete o formulário -->
                <button type="submit" class="btn btn-yellow">Criar Conta</button>
                <a href="login.php" class="btn btn-outline-light btn-sm mt-2">Voltar</a>
            </div>
        </form>
    </div>

</body>
</html>
