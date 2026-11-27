<?php
// Confirmação do pedido (só o dono do pedido consegue ver)
require_once __DIR__ . '/includes/funcoes.php';
exigir_login();

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM pedidos WHERE id = ? AND usuario_id = ?');
$stmt->execute([$id, $_SESSION['usuario']['id']]);
$pedido = $stmt->fetch();

if (!$pedido) {
    mensagem('danger', 'Pedido não encontrado.');
    redirecionar('index.php');
}

$stmt = $pdo->prepare('SELECT i.quantidade, i.preco_unitario, p.nome
                       FROM itens_pedido i
                       JOIN produtos p ON p.id = i.produto_id
                       WHERE i.pedido_id = ?');
$stmt->execute([$id]);
$itens = $stmt->fetchAll();

$titulo = 'Pedido confirmado';
include __DIR__ . '/includes/header.php';
?>

<div class="alert alert-success">
    <h1 class="h4">✅ Pagamento confirmado!</h1>
    Pedido <strong>#<?= $pedido['id'] ?></strong> realizado em <?= date('d/m/Y H:i', strtotime($pedido['data_pedido'])) ?>
    via <strong><?= e($pedido['forma_pagamento']) ?></strong>.
</div>

<table class="table bg-white">
    <thead class="table-dark"><tr><th>Produto</th><th>Qtd</th><th>Preço un.</th><th>Subtotal</th></tr></thead>
    <tbody>
    <?php foreach ($itens as $i): ?>
        <tr>
            <td><?= e($i['nome']) ?></td>
            <td><?= $i['quantidade'] ?></td>
            <td><?= preco($i['preco_unitario']) ?></td>
            <td><?= preco($i['preco_unitario'] * $i['quantidade']) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
    <tfoot><tr><th colspan="3" class="text-end">Total:</th><th><?= preco($pedido['total']) ?></th></tr></tfoot>
</table>

<a href="index.php" class="btn btn-primary">Voltar à loja</a>

<?php include __DIR__ . '/includes/footer.php'; ?>
