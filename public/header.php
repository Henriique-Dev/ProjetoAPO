<?php
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão de Produtos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .navbar-brand { font-weight: bold; }
        .nav-link.active { font-weight: bold; border-bottom: 2px solid #fff; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand" href="index.php">Projeto de Gestão</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="produtos.php">Produtos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="fornecedores.php">Fornecedores</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="ajax_update.php">Atualização</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="selecao_cesta.php">Compras</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="cesta.php">Minha Cesta</a>
                    </li>
                </ul>
                <div class="navbar-nav">
                    <span class="nav-item nav-link text-light me-3">Olá, <?php echo $_SESSION['usuario_nome']; ?></span>
                    <a class="nav-link btn btn-outline-light btn-sm" href="logout.php">Sair</a>
                </div>
            </div>
        </div>
    </nav>
    <div class="container">
