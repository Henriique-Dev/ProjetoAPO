<?php
session_start();
require_once "../config/database.php";
require_once "../src/Models/Produto.php";

$database = new Database();
$db = $database->getConnection();
$produto = new Produto($db);

$stmt = $produto->listar();
$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (!isset($_SESSION['cesta'])) {
    $_SESSION['cesta'] = [];
}

$mensagem = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['produtos_selecionados']) && is_array($_POST['produtos_selecionados'])) {
        foreach ($_POST['produtos_selecionados'] as $prod_id) {
            if (!in_array($prod_id, $_SESSION['cesta'])) {
                $_SESSION['cesta'][] = $prod_id;
            }
        }
        $mensagem = "Produtos adicionados à cesta com sucesso!";
    } else {
        $mensagem = "Nenhum produto selecionado.";
    }
}

include "header.php";
?>

<div class="mb-4">
    <h2>Selecionar Produtos para Cesta</h2>
    <p class="text-muted">Selecione os produtos que deseja adicionar à sua cesta de compras.</p>
</div>

<?php if ($mensagem): ?>
    <div class="alert alert-info alert-dismissible fade show" role="alert">
        <?php echo $mensagem; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<form method="POST" id="formCesta">
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th width="50"><input type="checkbox" id="selecionarTodos"></th>
                            <th>Produto</th>
                            <th>Descrição</th>
                            <th>Preço</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($produtos) > 0): ?>
                            <?php foreach ($produtos as $p): ?>
                                <tr>
                                    <td>
                                        <input type="checkbox" name="produtos_selecionados[]" value="<?php echo $p['id']; ?>" class="item-checkbox">
                                    </td>
                                    <td><?php echo $p['nome']; ?></td>
                                    <td><?php echo $p['descricao']; ?></td>
                                    <td>R$ <?php echo number_format($p['preco'], 2, ',', '.'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center">Nenhum produto disponível.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white text-end">
            <button type="submit" class="btn btn-success" id="btnAdicionar" disabled>
                <i class="bi bi-cart-plus"></i> Adicionar à Cesta
            </button>
        </div>
    </div>
</form>

<script>
    const checkboxes = document.querySelectorAll('.item-checkbox');
    const btnAdicionar = document.getElementById('btnAdicionar');
    const selecionarTodos = document.getElementById('selecionarTodos');

    function atualizarBotao() {
        const algumSelecionado = Array.from(checkboxes).some(cb => cb.checked);
        btnAdicionar.disabled = !algumSelecionado;
    }

    checkboxes.forEach(cb => {
        cb.addEventListener('change', atualizarBotao);
    });

    selecionarTodos.addEventListener('change', function() {
        checkboxes.forEach(cb => {
            cb.checked = this.checked;
        });
        atualizarBotao();
    });
</script>

<?php include "footer.php"; ?>
