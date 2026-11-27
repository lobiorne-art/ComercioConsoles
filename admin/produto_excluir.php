<?php
// Exclui o produto. Se ele já foi vendido, apenas DESATIVA (para não perder o histórico dos pedidos).
require_once __DIR__ . '/../includes/funcoes.php';
exigir_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirecionar('index.php');
}

$id = (int)($_POST['id'] ?? 0);

$stmt = $pdo->prepare('SELECT COUNT(*) FROM itens_pedido WHERE produto_id = ?');
$stmt->execute([$id]);
$jaVendido = $stmt->fetchColumn() > 0;

if ($jaVendido) {
    $stmt = $pdo->prepare('UPDATE produtos SET ativo = 0 WHERE id = ?');
    $stmt->execute([$id]);
    mensagem('warning', 'Esse produto já tem vendas, então foi apenas desativado.');
} else {
    $stmt = $pdo->prepare('DELETE FROM produtos WHERE id = ?');
    $stmt->execute([$id]);
    mensagem('success', 'Produto excluído.');
}
redirecionar('index.php');
