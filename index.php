<?php
// Vitrine: lista produtos do banco, com filtro por categoria e busca por nome
require_once __DIR__ . '/includes/funcoes.php';

$busca     = trim($_GET['busca'] ?? '');
$categoria = (int)($_GET['categoria'] ?? 0);

$categorias = $pdo->query('SELECT id, nome FROM categorias ORDER BY id')->fetchAll();

// Os valores digitados vão como "?" (prepared statement), nunca dentro do texto do SQL
$sql = 'SELECT p.*, c.nome AS categoria
        FROM produtos p
        JOIN categorias c ON c.id = p.categoria_id
        WHERE p.ativo = 1';
$params = [];

if ($busca !== '') {
    $sql .= ' AND (p.nome LIKE ? OR p.descricao LIKE ?)';
    $params[] = '%' . $busca . '%';
    $params[] = '%' . $busca . '%';
}
if ($categoria > 0) {
    $sql .= ' AND p.categoria_id = ?';
    $params[] = $categoria;
}
$sql .= ' ORDER BY c.id, p.nome';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$produtos = $stmt->fetchAll();

$titulo = 'Produtos';
include __DIR__ . '/includes/header.php';
?>

<div class="p-4 mb-4 bg-dark text-white rounded-3">
    <h1 class="h3">Sua loja de gamers! Do mais novo ao mais retrô.</h1>
    <p class="mb-0">Consoles novos, consoles antigos revisados e acessórios. Busque o que quiser!</p>
</div>

<form class="row g-2 mb-4" method="get" action="index.php">
    <div class="col-md-5">
        <input type="text" name="busca" class="form-control" placeholder="Buscar produto..." value="<?= e($busca) ?>">
    </div>
    <div class="col-md-4">
        <select name="categoria" class="form-select">
            <option value="0">Todas as categorias</option>
            <?php foreach ($categorias as $c): ?>
                <option value="<?= $c['id'] ?>" <?= $categoria == $c['id'] ? 'selected' : '' ?>><?= e($c['nome']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-3 d-flex gap-2">
        <button class="btn btn-primary flex-fill" type="submit">Filtrar</button>
        <a class="btn btn-outline-secondary" href="index.php">Limpar</a>
    </div>
</form>

<?php if (count($produtos) === 0): ?>
    <div class="alert alert-info">Nenhum produto encontrado.</div>
<?php endif; ?>

<div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
    <?php foreach ($produtos as $p): ?>
        <div class="col">
            <div class="card card-produto h-100">
                <img src="<?= e(imagem_url($p['imagem'])) ?>" class="card-img-top img-produto" alt="<?= e($p['nome']) ?>">
                <div class="card-body d-flex flex-column">
                    <span class="badge bg-secondary align-self-start mb-2"><?= e($p['categoria']) ?></span>
                    <h5 class="card-title h6"><?= e($p['nome']) ?></h5>
                    <p class="preco mt-auto mb-1"><?= preco($p['preco']) ?></p>
                    <?php if ($p['estoque'] > 0): ?>
                        <small class="text-success mb-2">Em estoque</small>
                    <?php else: ?>
                        <small class="text-danger mb-2">Esgotado</small>
                    <?php endif; ?>
                    <a href="produto.php?id=<?= $p['id'] ?>" class="btn btn-outline-primary btn-sm">Ver detalhes</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
