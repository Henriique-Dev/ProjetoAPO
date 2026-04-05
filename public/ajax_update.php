<?php
session_start();
include "header.php";
?>

<div class="mb-4">
    <h2>Atualização de Dados via AJAX</h2>
    <p class="text-muted">Nesta área, os dados são carregados e atualizados sem recarregar a página.</p>
</div>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Produtos</h5>
                <button class="btn btn-sm btn-outline-primary" onclick="atualizarProdutos()">
                    <i class="bi bi-arrow-clockwise"></i> Atualizar
                </button>
            </div>
            <div class="card-body">
                <div id="loader-produtos" class="text-center d-none">
                    <div class="spinner-border text-primary" role="status"></div>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-hover" id="tabela-produtos">
                        <thead>
                            <tr>
                                <th>Nome</th>
                                <th>Preço</th>
                            </tr>
                        </thead>
                        <tbody id="corpo-produtos">
                            <tr>
                                <td colspan="2" class="text-center">Clique em atualizar para carregar.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Fornecedores</h5>
                <button class="btn btn-sm btn-outline-primary" onclick="atualizarFornecedores()">
                    <i class="bi bi-arrow-clockwise"></i> Atualizar
                </button>
            </div>
            <div class="card-body">
                <div id="loader-fornecedores" class="text-center d-none">
                    <div class="spinner-border text-primary" role="status"></div>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-hover" id="tabela-fornecedores">
                        <thead>
                            <tr>
                                <th>Nome</th>
                                <th>Contato</th>
                            </tr>
                        </thead>
                        <tbody id="corpo-fornecedores">
                            <tr>
                                <td colspan="2" class="text-center">Clique em atualizar para carregar.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    async function atualizarProdutos() {
        const loader = document.getElementById('loader-produtos');
        const corpo = document.getElementById('corpo-produtos');
        
        loader.classList.remove('d-none');
        corpo.innerHTML = '';

        try {
            const response = await fetch('api.php?action=listar_produtos');
            const data = await response.json();
            
            if (data.length > 0) {
                data.forEach(p => {
                    const row = `<tr>
                        <td>${p.nome}</td>
                        <td>R$ ${parseFloat(p.preco).toLocaleString('pt-BR', {minimumFractionDigits: 2})}</td>
                    </tr>`;
                    corpo.innerHTML += row;
                });
            } else {
                corpo.innerHTML = '<tr><td colspan="2" class="text-center">Nenhum produto encontrado.</td></tr>';
            }
        } catch (error) {
            corpo.innerHTML = '<tr><td colspan="2" class="text-center text-danger">Erro ao carregar dados.</td></tr>';
        } finally {
            loader.classList.add('d-none');
        }
    }

    async function atualizarFornecedores() {
        const loader = document.getElementById('loader-fornecedores');
        const corpo = document.getElementById('corpo-fornecedores');
        
        loader.classList.remove('d-none');
        corpo.innerHTML = '';

        try {
            const response = await fetch('api.php?action=listar_fornecedores');
            const data = await response.json();
            
            if (data.length > 0) {
                data.forEach(f => {
                    const row = `<tr>
                        <td>${f.nome}</td>
                        <td>${f.contato || '-'}</td>
                    </tr>`;
                    corpo.innerHTML += row;
                });
            } else {
                corpo.innerHTML = '<tr><td colspan="2" class="text-center">Nenhum fornecedor encontrado.</td></tr>';
            }
        } catch (error) {
            corpo.innerHTML = '<tr><td colspan="2" class="text-center text-danger">Erro ao carregar dados.</td></tr>';
        } finally {
            loader.classList.add('d-none');
        }
    }
</script>

<?php include "footer.php"; ?>
