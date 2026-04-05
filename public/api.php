<?php
session_start();
header("Content-Type: application/json");

if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(["error" => "Não autorizado"]);
    exit;
}

require_once "../config/database.php";
require_once "../src/Models/Produto.php";
require_once "../src/Models/Fornecedor.php";

$database = new Database();
$db = $database->getConnection();

$action = $_GET['action'] ?? '';

if ($action == 'listar_produtos') {
    $produto = new Produto($db);
    $stmt = $produto->listar();
    $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($produtos);
} elseif ($action == 'listar_fornecedores') {
    $fornecedor = new Fornecedor($db);
    $stmt = $fornecedor->listar();
    $fornecedores = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($fornecedores);
} else {
    echo json_encode(["error" => "Ação inválida"]);
}
?>
