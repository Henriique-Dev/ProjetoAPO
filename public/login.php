<?php
session_start();
require_once "../config/database.php";
require_once "../src/Models/Usuario.php";

$database = new Database();
$db = $database->getConnection();
$usuario = new Usuario($db);

$erro = "";
$sucesso = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['action']) && $_POST['action'] == 'login') {
        $usuario->email = $_POST['email'];
        $usuario->senha = $_POST['senha'];

        if ($usuario->login()) {
            $_SESSION['usuario_id'] = $usuario->id;
            $_SESSION['usuario_nome'] = $usuario->nome;
            header("Location: index.php");
            exit;
        } else {
            $erro = "E-mail ou senha incorretos.";
        }
    } elseif (isset($_POST['action']) && $_POST['action'] == 'cadastro') {
        $usuario->nome = $_POST['nome'];
        $usuario->email = $_POST['email'];
        $usuario->senha = $_POST['senha'];
        $confirmar_senha = $_POST['confirmar_senha'];

        if ($usuario->senha !== $confirmar_senha) {
            $erro = "As senhas não coincidem.";
        } elseif ($usuario->emailExiste()) {
            $erro = "E-mail já cadastrado.";
        } else {
            if ($usuario->cadastrar()) {
                $sucesso = "Usuário cadastrado com sucesso! Faça login.";
            } else {
                $erro = "Erro ao cadastrar usuário.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login e Cadastro - Gestão de Produtos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .auth-container { max-width: 400px; margin: 100px auto; }
        .card { border-radius: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <div class="container auth-container">
        <div class="text-center mb-4">
            <h2>Mini Gestão de Produtos</h2>
        </div>

        <?php if ($erro): ?>
            <div class="alert alert-danger"><?php echo $erro; ?></div>
        <?php endif; ?>

        <?php if ($sucesso): ?>
            <div class="alert alert-success"><?php echo $sucesso; ?></div>
        <?php endif; ?>

        <div class="card p-4" id="loginForm">
            <h4 class="mb-3">Login</h4>
            <form method="POST">
                <input type="hidden" name="action" value="login">
                <div class="mb-3">
                    <label class="form-label">E-mail</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Senha</label>
                    <input type="password" name="senha" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Entrar</button>
                <div class="mt-3 text-center">
                    <a href="#" onclick="toggleForm('cadastroForm', 'loginForm')">Criar nova conta</a>
                </div>
            </form>
        </div>

        <div class="card p-4 d-none" id="cadastroForm">
            <h4 class="mb-3">Cadastro</h4>
            <form method="POST">
                <input type="hidden" name="action" value="cadastro">
                <div class="mb-3">
                    <label class="form-label">Nome Completo</label>
                    <input type="text" name="nome" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">E-mail</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Senha</label>
                    <input type="password" name="senha" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Confirmar Senha</label>
                    <input type="password" name="confirmar_senha" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-success w-100">Cadastrar</button>
                <div class="mt-3 text-center">
                    <a href="#" onclick="toggleForm('loginForm', 'cadastroForm')">Já tem uma conta? Faça login</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleForm(showId, hideId) {
            document.getElementById(showId).classList.remove('d-none');
            document.getElementById(hideId).classList.add('d-none');
        }
    </script>
</body>
</html>
