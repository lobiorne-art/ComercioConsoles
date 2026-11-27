<?php
// Finalizar compra: só para quem está logado
require_once __DIR__ . '/includes/funcoes.php';
exigir_login();

[$itens, $total] = itens_do_carrinho($pdo);

if (count($itens) === 0) {
    mensagem('warning', 'Seu carrinho está vazio.');
    redirecionar('carrinho.php');
}

$metodos = ['PIX', 'Boleto', 'Cartao']; // formas de pagamento aceitas

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pagamento = $_POST['pagamento'] ?? '';

    if (!in_array($pagamento, $metodos, true)) {
        mensagem('danger', 'Escolha uma forma de pagamento.');
        redirecionar('checkout.php');
    }

    // Transação: ou grava TUDO (pedido + itens + baixa de estoque) ou NADA
    try {
        $pdo->beginTransaction();

        // 1) Confere preço e estoque de cada item direto no banco (FOR UPDATE trava a linha)
        $linhas = [];
        $totalReal = 0;
        foreach ($_SESSION['carrinho'] as $idProduto => $qtd) {
            $stmt = $pdo->prepare('SELECT id, nome, preco, estoque FROM produtos WHERE id = ? AND ativo = 1 FOR UPDATE');
            $stmt->execute([$idProduto]);
            $p = $stmt->fetch();

            if (!$p || $p['estoque'] < $qtd) {
                throw new Exception('Estoque insuficiente para: ' . ($p['nome'] ?? 'produto indisponível'));
            }
            $linhas[] = ['id' => $p['id'], 'qtd' => $qtd, 'preco' => $p['preco']];
            $totalReal += $p['preco'] * $qtd;
        }
        $totalReal = round($totalReal, 2);

        // 2) Cria o pedido
        $stmt = $pdo->prepare('INSERT INTO pedidos (usuario_id, forma_pagamento, total) VALUES (?, ?, ?)');
        $stmt->execute([$_SESSION['usuario']['id'], $pagamento, $totalReal]);
        $pedidoId = $pdo->lastInsertId();

        // 3) Registra cada item (com o preço da hora) e dá baixa no estoque
        $inserirItem = $pdo->prepare('INSERT INTO itens_pedido (pedido_id, produto_id, quantidade, preco_unitario) VALUES (?, ?, ?, ?)');
        $baixarEstoque = $pdo->prepare('UPDATE produtos SET estoque = estoque - ? WHERE id = ?');
        foreach ($linhas as $l) {
            $inserirItem->execute([$pedidoId, $l['id'], $l['qtd'], $l['preco']]);
            $baixarEstoque->execute([$l['qtd'], $l['id']]);
        }

        $pdo->commit();

        // 4) Limpa o carrinho
        $_SESSION['carrinho'] = [];
        redirecionar('pedido_ok.php?id=' . $pedidoId);

    } catch (Exception $erro) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        mensagem('danger', 'Não foi possível concluir: ' . $erro->getMessage());
        redirecionar('carrinho.php');
    }
}

$titulo = 'Finalizar compra';
include __DIR__ . '/includes/header.php';
?>

<h1 class="h3 mb-4">Finalizar compra</h1>

<div class="row g-4">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header">Resumo do pedido</div>
            <ul class="list-group list-group-flush">
                <?php foreach ($itens as $item): ?>
                    <li class="list-group-item d-flex justify-content-between">
                        <span><?= $item['quantidade'] ?>x <?= e($item['produto']['nome']) ?></span>
                        <span><?= preco($item['subtotal']) ?></span>
                    </li>
                <?php endforeach; ?>
                <li class="list-group-item d-flex justify-content-between fw-bold">
                    <span>Total</span><span class="preco"><?= preco($total) ?></span>
                </li>
            </ul>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card">
            <div class="card-header">Forma de pagamento (simulação)</div>
            <div class="card-body">
                <form method="post">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="pagamento" id="pix" value="PIX" checked>
                        <label class="form-check-label" for="pix">PIX</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="pagamento" id="boleto" value="Boleto">
                        <label class="form-check-label" for="boleto">Boleto</label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="radio" name="pagamento" id="cartao" value="Cartao">
                        <label class="form-check-label" for="cartao">Cartão de crédito</label>
                    </div>
                    <div id="dica-pagamento" class="alert alert-secondary small">
                        Você receberá um QR Code PIX. (Simulação: o pagamento é confirmado na hora.)
                    </div>
                    <button class="btn btn-success w-100" type="submit">Confirmar pagamento</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
