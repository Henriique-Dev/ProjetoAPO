<?php
session_start();
require_once "../config/database.php";
require_once "../src/Models/Fornecedor.php";

$database = new Database();
$db = $database->getConnection();
$fornecedor = new Fornecedor($db);

$mensagem = "";
$tipo_mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['action'])) {
        if ($_POST['action'] == 'cadastrar') {
            $fornecedor->nome = $_POST['nome'];
            $fornecedor->contato = $_POST['contato'];
            $fornecedor->telefone = $_POST['telefone'];
            if ($fornecedor->cadastrar()) {
                $mensagem = "Fornecedor cadastrado com sucesso!";
                $tipo_mensagem = "success";
            } else {
                $mensagem = "Erro ao cadastrar fornecedor.";
                $tipo_mensagem = "danger";
            }
        } elseif ($_POST['action'] == 'atualizar') {
            $fornecedor->id = $_POST['id'];
            $fornecedor->nome = $_POST['nome'];
            $fornecedor->contato = $_POST['contato'];
            $fornecedor->telefone = $_POST['telefone'];
            if ($fornecedor->atualizar()) {
                $mensagem = "Fornecedor atualizado com sucesso!";
                $tipo_mensagem = "success";
            } else {
                $mensagem = "Erro ao atualizar fornecedor.";
                $tipo_mensagem = "danger";
            }
        } elseif ($_POST['action'] == 'excluir') {
            $fornecedor->id = $_POST['id'];
            if ($fornecedor->excluir()) {
                $mensagem = "Fornecedor excluído com sucesso!";
                $tipo_mensagem = "success";
            } else {
                $mensagem = "Erro ao excluir fornecedor.";
                $tipo_mensagem = "danger";
            }
        }
    }
}

$stmt = $fornecedor->listar();
$fornecedores = $stmt->fetchAll(PDO::FETCH_ASSOC);

include "header.php";
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Gestão de Fornecedores</h2>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalFornecedor" onclick="limparFormulario()">
        <i class="bi bi-plus-circle"></i> Novo Fornecedor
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
                        <th>Contato</th>
                        <th>Telefone</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($fornecedores) > 0): ?>.
                        <?php $cont = 1; ?>
                        <?php foreach ($fornecedores as $f): ?>
                            <tr>
                                <td><?php echo $cont++; ?></td>
                                <td><?php echo $f['nome']; ?></td>
                                <td><?php echo $f['contato']; ?></td>
                                <td><?php echo $f['telefone']; ?></td>
                                <td>
                                    <button class="btn btn-sm btn-warning" onclick='editarFornecedor(<?php echo json_encode($f); ?>)'>
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="action" value="excluir">
                                        <input type="hidden" name="id" value="<?php echo $f['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Deseja realmente excluir?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">Nenhum fornecedor cadastrado.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Fornecedor -->
<div class="modal fade" id="modalFornecedor" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitulo">Novo Fornecedor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" id="formAction" value="cadastrar">
                    <input type="hidden" name="id" id="formId">
                    <div class="mb-3">
                        <label class="form-label">Nome do Fornecedor</label>
                        <input type="text" name="nome" id="formNome" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contato</label>
                        <input type="text" name="contato" id="formContato" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Telefone</label>
                        <input type="text" name="telefone" id="formTelefone" class="form-control">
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
        document.getElementById('modalTitulo').innerText = 'Novo Fornecedor';
        document.getElementById('formAction').value = 'cadastrar';
        document.getElementById('formId').value = '';
        document.getElementById('formNome').value = '';
        document.getElementById('formContato').value = '';
        document.getElementById('formTelefone').value = '';
    }

    function editarFornecedor(fornecedor) {
        document.getElementById('modalTitulo').innerText = 'Editar Fornecedor';
        document.getElementById('formAction').value = 'atualizar';
        document.getElementById('formId').value = fornecedor.id;
        document.getElementById('formNome').value = fornecedor.nome;
        document.getElementById('formContato').value = fornecedor.contato;
        document.getElementById('formTelefone').value = fornecedor.telefone;
        
        var myModal = new Bootstrap.Modal(document.getElementById('modalFornecedor'));
        myModal.show();
    }
</script>

<?php include "footer.php"; ?>
