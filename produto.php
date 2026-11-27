<?php
// Página individual do produto
require_once __DIR__ . '/includes/funcoes.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare('SELECT p.*, c.nome AS categoria
                       FROM produtos p
                       JOIN categorias c ON c.id = p.categoria_id
                       WHERE p.id = ? AND p.ativo = 1');
$stmt->execute([$id]);
$p = $stmt->fetch();

if (!$p) {
    mensagem('danger', 'Produto não encontrado.');
    redirecionar('index.php');
}

$titulo = $p['nome'];
include __DIR__ . '/includes/header.php';
?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Produtos</a></li>
        <li class="breadcrumb-item"><a href="index.php?categoria=<?= $p['categoria_id'] ?>"><?= e($p['categoria']) ?></a></li>
        <li class="breadcrumb-item active"><?= e($p['nome']) ?></li>
    </ol>
</nav>

<div class="row g-4">
    <div class="col-md-6">
        <img src="<?= e(imagem_url($p['imagem'])) ?>" class="img-detalhe rounded" alt="<?= e($p['nome']) ?>">
    </div>
    <div class="col-md-6">
        <span class="badge bg-secondary"><?= e($p['categoria']) ?></span>
        <h1 class="h3 mt-2"><?= e($p['nome']) ?></h1>
        <p class="text-muted">Código do produto: #<?= $p['id'] ?></p>
        <p class="preco display-6"><?= preco($p['preco']) ?></p>
        <p><?= nl2br(e($p['descricao'])) ?></p>

        <?php if ($p['estoque'] > 5): ?>
            <p class="text-success fw-bold">✔ Em estoque (<?= $p['estoque'] ?> unidades)</p>
        <?php elseif ($p['estoque'] > 0): ?>
            <p class="text-warning fw-bold">⚠ Últimas <?= $p['estoque'] ?> unidade(s)!</p>
        <?php else: ?>
            <p class="text-danger fw-bold">✖ Esgotado</p>
        <?php endif; ?>

        <?php if ($p['estoque'] > 0): ?>
            <form method="post" action="carrinho.php" class="d-flex gap-2" style="max-width: 320px;">
                <input type="hidden" name="acao" value="adicionar">
                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                <input type="number" name="quantidade" class="form-control" value="1" min="1" max="<?= $p['estoque'] ?>">
                <button class="btn btn-success flex-shrink-0" type="submit">Adicionar ao carrinho</button>
            </form>
        <?php else: ?>
            <button class="btn btn-secondary" disabled>Indisponível</button>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
