<?php
session_start();
require_once "../config/database.php";
require_once "../src/Models/Produto.php";

$database = new Database();
$db = $database->getConnection();
$produto_model = new Produto($db);

if (!isset($_SESSION['cesta'])) {
    $_SESSION['cesta'] = [];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['action']) && $_POST['action'] == 'remover') {
        $id_remover = $_POST['id'];
        if (($key = array_search($id_remover, $_SESSION['cesta'])) !== false) {
            unset($_SESSION['cesta'][$key]);
        }
    } elseif (isset($_POST['action']) && $_POST['action'] == 'limpar') {
        $_SESSION['cesta'] = [];
    }
}

$produtos_na_cesta = [];
$valor_total = 0;

if (!empty($_SESSION['cesta'])) {
    foreach ($_SESSION['cesta'] as $id) {
        $p = $produto_model->buscarPorId($id);
        if ($p) {
            $produtos_na_cesta[] = $p;
            $valor_total += $p['preco'];
        }
    }
}

include "header.php";
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Minha Cesta de Compras</h2>
    <?php if (!empty($produtos_na_cesta)): ?>
        <form method="POST">
            <input type="hidden" name="action" value="limpar">
            <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Deseja limpar toda a cesta?')">
                <i class="bi bi-trash"></i> Limpar Cesta
            </button>
        </form>
    <?php endif; ?>
</div>

<div class="row">
    <div class="col-md-8 mb-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Produto</th>
                                <th>Preço</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($produtos_na_cesta)): ?>
                                <?php foreach ($produtos_na_cesta as $p): ?>
                                    <tr>
                                        <td><?php echo $p['nome']; ?></td>
                                        <td>R$ <?php echo number_format($p['preco'], 2, ',', '.'); ?></td>
                                        <td>
                                            <form method="POST" style="display:inline;">
                                                <input type="hidden" name="action" value="remover">
                                                <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="bi bi-x-circle"></i> Remover
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="text-center">Sua cesta está vazia.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-primary">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Resumo do Pedido</h5>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-3">
                    <span>Quantidade de Itens:</span>
                    <span class="fw-bold"><?php echo count($produtos_na_cesta); ?></span>
                </div>
                <hr>
                <div class="d-flex justify-content-between mb-3">
                    <span class="h5">Valor Total:</span>
                    <span class="h5 text-primary fw-bold">R$ <?php echo number_format($valor_total, 2, ',', '.'); ?></span>
                </div>
                <button class="btn btn-primary w-100" <?php echo empty($produtos_na_cesta) ? 'disabled' : ''; ?>>
                    Finalizar Compra
                </button>
                <a href="selecao_cesta.php" class="btn btn-outline-secondary w-100 mt-2">
                    Continuar Selecionando
                </a>
            </div>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>
