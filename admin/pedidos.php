<?php
// Lista de pedidos realizados, com os itens e o total de cada um
require_once __DIR__ . '/../includes/funcoes.php';
exigir_admin();

$pedidos = $pdo->query('SELECT pe.*, u.nome AS cliente, u.email
                        FROM pedidos pe
                        JOIN usuarios u ON u.id = pe.usuario_id
                        ORDER BY pe.id DESC')->fetchAll();

$buscaItens = $pdo->prepare('SELECT i.quantidade, i.preco_unitario, p.nome
                             FROM itens_pedido i
                             JOIN produtos p ON p.id = i.produto_id
                             WHERE i.pedido_id = ?');

$raiz = '../';
$titulo = 'Admin - Pedidos';
include __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Painel Admin — Pedidos</h1>
    <a href="index.php" class="btn btn-outline-dark">← Produtos</a>
</div>

<?php if (count($pedidos) === 0): ?>
    <div class="alert alert-info">Nenhum pedido realizado ainda.</div>
<?php endif; ?>

<?php foreach ($pedidos as $pe): ?>
    <?php
    $buscaItens->execute([$pe['id']]);
    $itens = $buscaItens->fetchAll();
    ?>
    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between flex-wrap">
            <span><strong>Pedido #<?= $pe['id'] ?></strong> — <?= e($pe['cliente']) ?> (<?= e($pe['email']) ?>)</span>
            <span><?= date('d/m/Y H:i', strtotime($pe['data_pedido'])) ?> · <?= e($pe['forma_pagamento']) ?> · <?= e($pe['status']) ?></span>
        </div>
        <ul class="list-group list-group-flush">
            <?php foreach ($itens as $i): ?>
                <li class="list-group-item d-flex justify-content-between">
                    <span><?= $i['quantidade'] ?>x <?= e($i['nome']) ?> (<?= preco($i['preco_unitario']) ?> cada)</span>
                    <span><?= preco($i['preco_unitario'] * $i['quantidade']) ?></span>
                </li>
            <?php endforeach; ?>
            <li class="list-group-item d-flex justify-content-between fw-bold">
                <span>Total do pedido</span><span class="preco"><?= preco($pe['total']) ?></span>
            </li>
        </ul>
    </div>
<?php endforeach; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
