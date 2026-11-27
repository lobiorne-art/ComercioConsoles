<?php
// Painel administrativo: lista de produtos (só admin entra)
require_once __DIR__ . '/../includes/funcoes.php';
exigir_admin();

$produtos = $pdo->query('SELECT p.*, c.nome AS categoria
                         FROM produtos p
                         JOIN categorias c ON c.id = p.categoria_id
                         ORDER BY p.id')->fetchAll();

$raiz = '../';
$titulo = 'Admin - Produtos';
include __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Painel Admin — Produtos</h1>
    <div class="d-flex gap-2">
        <a href="pedidos.php" class="btn btn-outline-dark">Ver pedidos</a>
        <a href="produto_form.php" class="btn btn-success">+ Novo produto</a>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-hover align-middle bg-white">
        <thead class="table-dark">
            <tr><th>ID</th><th>Produto</th><th>Categoria</th><th>Preço</th><th>Estoque</th><th>Status</th><th>Ações</th></tr>
        </thead>
        <tbody>
        <?php foreach ($produtos as $p): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td><?= e($p['nome']) ?></td>
                <td><?= e($p['categoria']) ?></td>
                <td><?= preco($p['preco']) ?></td>
                <td><?= $p['estoque'] ?></td>
                <td>
                    <?php if ($p['ativo']): ?>
                        <span class="badge bg-success">Ativo</span>
                    <?php else: ?>
                        <span class="badge bg-secondary">Desativado</span>
                    <?php endif; ?>
                </td>
                <td class="d-flex gap-1">
                    <a href="produto_form.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-primary">Editar</a>
                    <form method="post" action="produto_excluir.php" data-confirm="Excluir este produto?">
                        <input type="hidden" name="id" value="<?= $p['id'] ?>">
                        <button class="btn btn-sm btn-danger" type="submit">Excluir</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
