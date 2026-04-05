<?php
session_start();
require_once "../config/database.php";
require_once "../src/Models/Produto.php";
require_once "../src/Models/Fornecedor.php";

$database = new Database();
$db = $database->getConnection();
$produto = new Produto($db);
$fornecedor = new Fornecedor($db);

$mensagem = "";
$tipo_mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['action'])) {
        if ($_POST['action'] == 'cadastrar') {
            $produto->nome = $_POST['nome'];
            $produto->descricao = $_POST['descricao'];
            $produto->preco = $_POST['preco'];
            $produto->fornecedor_id = $_POST['fornecedor_id'];
            if ($produto->cadastrar()) {
                $mensagem = "Produto cadastrado com sucesso!";
                $tipo_mensagem = "success";
            } else {
                $mensagem = "Erro ao cadastrar produto.";
                $tipo_mensagem = "danger";
            }
        } elseif ($_POST['action'] == 'atualizar') {
            $produto->id = $_POST['id'];
            $produto->nome = $_POST['nome'];
            $produto->descricao = $_POST['descricao'];
            $produto->preco = $_POST['preco'];
            $produto->fornecedor_id = $_POST['fornecedor_id'];
            if ($produto->atualizar()) {
                $mensagem = "Produto atualizado com sucesso!";
                $tipo_mensagem = "success";
            } else {
                $mensagem = "Erro ao atualizar produto.";
                $tipo_mensagem = "danger";
            }
        } elseif ($_POST['action'] == 'excluir') {
            $produto->id = $_POST['id'];
            if ($produto->excluir()) {
                $mensagem = "Produto excluído com sucesso!";
                $tipo_mensagem = "success";
            } else {
                $mensagem = "Erro ao excluir produto.";
                $tipo_mensagem = "danger";
            }
        }
    }
}

$stmt_produtos = $produto->listar();
$produtos = $stmt_produtos->fetchAll(PDO::FETCH_ASSOC);

$stmt_fornecedores = $fornecedor->listar();
$fornecedores = $stmt_fornecedores->fetchAll(PDO::FETCH_ASSOC);

include "header.php";
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Gestão de Produtos</h2>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalProduto" onclick="limparFormulario()">
        <i class="bi bi-plus-circle"></i> Novo Produto
    </button>
</div>

<?php if ($mensagem): ?>
    <div class="alert alert-<?php echo $tipo_mensagem; ?> alert-dismissible fade show" role="alert">
        <?php echo $mensagem; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Descrição</th>
                        <th>Preço</th>
                        <th>Fornecedor</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($produtos) > 0): ?>
                        <?php $cont = 1; // 1. Criamos o contador aqui ?>
                        <?php foreach ($produtos as $p): ?>
                            <tr>
                                <td><?php echo $cont++; // 2. Exibimos e somamos +1 ?></td> 
                                <td><?php echo $p['nome']; ?></td>
                                <td><?php echo $p['descricao']; ?></td>
                                <td>R$ <?php echo number_format($p['preco'], 2, ',', '.'); ?></td>
                                <td><?php echo $p['fornecedor_nome'] ?: 'Sem Fornecedor'; ?></td>
                                <td>
                                    <button class="btn btn-sm btn-warning" onclick='editarProduto(<?php echo json_encode($p); ?>)'>
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="action" value="excluir">
                                        <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Deseja realmente excluir?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">Nenhum produto cadastrado.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Produto -->
<div class="modal fade" id="modalProduto" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitulo">Novo Produto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" id="formAction" value="cadastrar">
                    <input type="hidden" name="id" id="formId">
                    <div class="mb-3">
                        <label class="form-label">Nome do Produto</label>
                        <input type="text" name="nome" id="formNome" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descrição</label>
                        <textarea name="descricao" id="formDescricao" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Preço (R$)</label>
                        <input type="number" name="preco" id="formPreco" class="form-control" step="0.01" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Fornecedor</label>
                        <select name="fornecedor_id" id="formFornecedor" class="form-select" required>
                            <option value="">Selecione um fornecedor</option>
                            <?php foreach ($fornecedores as $f): ?>
                                <option value="<?php echo $f['id']; ?>"><?php echo $f['nome']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function limparFormulario() {
        document.getElementById('modalTitulo').innerText = 'Novo Produto';
        document.getElementById('formAction').value = 'cadastrar';
        document.getElementById('formId').value = '';
        document.getElementById('formNome').value = '';
        document.getElementById('formDescricao').value = '';
        document.getElementById('formPreco').value = '';
        document.getElementById('formFornecedor').value = '';
    }

    function editarProduto(produto) {
        document.getElementById('modalTitulo').innerText = 'Editar Produto';
        document.getElementById('formAction').value = 'atualizar';
        document.getElementById('formId').value = produto.id;
        document.getElementById('formNome').value = produto.nome;
        document.getElementById('formDescricao').value = produto.descricao;
        document.getElementById('formPreco').value = produto.preco;
        document.getElementById('formFornecedor').value = produto.fornecedor_id;
        
        var myModal = new Bootstrap.Modal(document.getElementById('modalProduto'));
        myModal.show();
    }
</script>

<?php include "footer.php"; ?>
