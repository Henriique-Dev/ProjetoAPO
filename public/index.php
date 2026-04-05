<?php
session_start();
require_once "../config/database.php";
require_once "../src/Models/Produto.php";
require_once "../src/Models/Fornecedor.php";

$database = new Database();
$db = $database->getConnection();

$produto = new Produto($db);
$fornecedor = new Fornecedor($db);

$total_produtos = $produto->listar()->rowCount();
$total_fornecedores = $fornecedor->listar()->rowCount();
$total_cesta = count($_SESSION['cesta'] ?? []);

include "header.php";
?>

<div class="mb-4">
    <h2>Bem-vindo, <?php echo $_SESSION['usuario_nome']; ?>!</h2>
    <p class="text-muted">Este é o seu Sistema de Gestão de Produtos. Use o menu acima para navegar.</p>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card bg-primary text-white shadow-sm h-100">
            <div class="card-body text-center">
                <i class="bi bi-box-seam display-4"></i>
                <h3 class="card-title mt-2"><?php echo $total_produtos; ?></h3>
                <p class="card-text">Produtos Cadastrados</p>
                <a href="produtos.php" class="btn btn-light btn-sm">Gerenciar Produtos</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card bg-success text-white shadow-sm h-100">
            <div class="card-body text-center">
                <i class="bi bi-truck display-4"></i>
                <h3 class="card-title mt-2"><?php echo $total_fornecedores; ?></h3>
                <p class="card-text">Fornecedores Cadastrados</p>
                <a href="fornecedores.php" class="btn btn-light btn-sm">Gerenciar Fornecedores</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card bg-info text-white shadow-sm h-100">
            <div class="card-body text-center">
                <i class="bi bi-cart4 display-4"></i>
                <h3 class="card-title mt-2"><?php echo $total_cesta; ?></h3>
                <p class="card-text">Itens na Cesta</p>
                <a href="cesta.php" class="btn btn-light btn-sm">Ver Cesta</a>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Acesso Rápido</h5>
            </div>
            <div class="card-body">
                <div class="list-group">
                    <a href="selecao_cesta.php" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-plus-circle-fill text-success me-2"></i> Selecionar produtos para a cesta</span>
                        <i class="bi bi-chevron-right"></i>
                    </a>
                    <a href="ajax_update.php" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-arrow-repeat text-primary me-2"></i> Atualização de dados via AJAX</span>
                        <i class="bi bi-chevron-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>
