<?php
// Carrinho de compras guardado na sessão: $_SESSION['carrinho'][id_do_produto] = quantidade
require_once __DIR__ . '/includes/funcoes.php';

if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

// ----- Ações (adicionar, atualizar, remover) -----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao       = $_POST['acao'] ?? '';
    $id         = (int)($_POST['id'] ?? 0);
    $quantidade = (int)($_POST['quantidade'] ?? 1);

    $stmt = $pdo->prepare('SELECT id, nome, estoque FROM produtos WHERE id = ? AND ativo = 1');
    $stmt->execute([$id]);
    $produto = $stmt->fetch();

    if ($acao === 'remover') {
        unset($_SESSION['carrinho'][$id]);
        mensagem('info', 'Item removido do carrinho.');

    } elseif (!$produto || $produto['estoque'] < 1) {
        mensagem('danger', 'Produto indisponível.');

    } elseif ($acao === 'adicionar') {
        $nova = ($_SESSION['carrinho'][$id] ?? 0) + max(1, $quantidade);
        if ($nova > $produto['estoque']) {
            $nova = $produto['estoque'];
            mensagem('warning', 'Quantidade ajustada ao estoque disponível (' . $produto['estoque'] . ').');
        } else {
            mensagem('success', 'Produto adicionado ao carrinho!');
        }
        $_SESSION['carrinho'][$id] = $nova;

    } elseif ($acao === 'atualizar') {
        if ($quantidade < 1) {
            unset($_SESSION['carrinho'][$id]);
        } elseif ($quantidade > $produto['estoque']) {
            $_SESSION['carrinho'][$id] = $produto['estoque'];
            mensagem('warning', 'Só temos ' . $produto['estoque'] . ' unidade(s) de "' . $produto['nome'] . '" em estoque.');
        } else {
            $_SESSION['carrinho'][$id] = $quantidade;
            mensagem('success', 'Quantidade atualizada.');
        }
    }
    redirecionar('carrinho.php'); // evita reenviar o formulário ao atualizar a página
}

[$itens, $total] = itens_do_carrinho($pdo);

$titulo = 'Carrinho';
include __DIR__ . '/includes/header.php';
?>

<h1 class="h3 mb-4">🛒 Meu carrinho</h1>

<?php if (count($itens) === 0): ?>
    <div class="alert alert-info">Seu carrinho está vazio.</div>
    <a href="index.php" class="btn btn-primary">Ver produtos</a>
<?php else: ?>
    <div class="table-responsive">
        <table class="table align-middle bg-white">
            <thead class="table-dark">
                <tr><th>Produto</th><th>Preço</th><th style="width:170px">Quantidade</th><th>Subtotal</th><th></th></tr>
            </thead>
            <tbody>
            <?php foreach ($itens as $item): $p = $item['produto']; ?>
                <tr>
                    <td>
                        <img src="<?= e(imagem_url($p['imagem'])) ?>" class="img-mini me-2" alt="">
                        <a href="produto.php?id=<?= $p['id'] ?>"><?= e($p['nome']) ?></a>
                    </td>
                    <td><?= preco($p['preco']) ?></td>
                    <td>
                        <form method="post" class="d-flex gap-1">
                            <input type="hidden" name="acao" value="atualizar">
                            <input type="hidden" name="id" value="<?= $p['id'] ?>">
                            <input type="number" name="quantidade" class="form-control form-control-sm"
                                   value="<?= $item['quantidade'] ?>" min="1" max="<?= $p['estoque'] ?>">
                            <button class="btn btn-sm btn-outline-primary" type="submit">OK</button>
                        </form>
                    </td>
                    <td><?= preco($item['subtotal']) ?></td>
                    <td>
                        <form method="post">
                            <input type="hidden" name="acao" value="remover">
                            <input type="hidden" name="id" value="<?= $p['id'] ?>">
                            <button class="btn btn-sm btn-outline-danger" type="submit">Remover</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr class="table-light">
                    <th colspan="3" class="text-end">Total geral:</th>
                    <th colspan="2" class="preco"><?= preco($total) ?></th>
                </tr>
            </tfoot>
        </table>
    </div>
    <div class="d-flex justify-content-between">
        <a href="index.php" class="btn btn-outline-secondary">Continuar comprando</a>
        <a href="checkout.php" class="btn btn-success">Finalizar compra</a>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
