<?php
// Cadastrar um produto novo ou editar um existente (?id=...)
require_once __DIR__ . '/../includes/funcoes.php';
exigir_admin();

$id = (int)($_GET['id'] ?? 0);
$erros = [];

// valores iniciais do formulário (produto novo)
$p = ['categoria_id' => '', 'nome' => '', 'descricao' => '', 'preco' => '', 'estoque' => 0,
      'imagem' => 'console-novo.svg', 'ativo' => 1];

// se for edição, carrega o produto do banco
if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM produtos WHERE id = ?');
    $stmt->execute([$id]);
    $existente = $stmt->fetch();
    if (!$existente) {
        mensagem('danger', 'Produto não encontrado.');
        redirecionar('index.php');
    }
    $p = $existente;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $p['categoria_id'] = (int)($_POST['categoria_id'] ?? 0);
    $p['nome']         = trim($_POST['nome'] ?? '');
    $p['descricao']    = trim($_POST['descricao'] ?? '');
    $p['preco']        = str_replace(',', '.', trim($_POST['preco'] ?? ''));
    $p['estoque']      = $_POST['estoque'] ?? '';
    $p['imagem']       = trim($_POST['imagem'] ?? '');
    $p['ativo']        = isset($_POST['ativo']) ? 1 : 0;

    if ($p['nome'] === '')                                  $erros[] = 'Informe o nome.';
    if ($p['categoria_id'] < 1)                             $erros[] = 'Escolha a categoria.';
    if (!is_numeric($p['preco']) || $p['preco'] < 0)        $erros[] = 'Preço inválido.';
    if (!ctype_digit((string)$p['estoque']))                $erros[] = 'Estoque deve ser um número inteiro (0 ou mais).';
    if ($p['imagem'] === '')                                $p['imagem'] = 'console-novo.svg';

    if (count($erros) === 0) {
        if ($id > 0) {
            $stmt = $pdo->prepare('UPDATE produtos
                                   SET categoria_id = ?, nome = ?, descricao = ?, preco = ?, estoque = ?, imagem = ?, ativo = ?
                                   WHERE id = ?');
            $stmt->execute([$p['categoria_id'], $p['nome'], $p['descricao'], $p['preco'], $p['estoque'], $p['imagem'], $p['ativo'], $id]);
            mensagem('success', 'Produto atualizado!');
        } else {
            $stmt = $pdo->prepare('INSERT INTO produtos (categoria_id, nome, descricao, preco, estoque, imagem, ativo)
                                   VALUES (?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([$p['categoria_id'], $p['nome'], $p['descricao'], $p['preco'], $p['estoque'], $p['imagem'], $p['ativo']]);
            mensagem('success', 'Produto cadastrado!');
        }
        redirecionar('index.php');
    }
}

$categorias = $pdo->query('SELECT id, nome FROM categorias ORDER BY id')->fetchAll();

$raiz = '../';
$titulo = $id > 0 ? 'Editar produto' : 'Novo produto';
include __DIR__ . '/../includes/header.php';
?>

<h1 class="h3 mb-4"><?= e($titulo) ?></h1>

<?php foreach ($erros as $erro): ?>
    <div class="alert alert-danger py-2"><?= e($erro) ?></div>
<?php endforeach; ?>

<form method="post" class="row g-3" style="max-width: 720px;">
    <div class="col-md-8">
        <label class="form-label">Nome</label>
        <input type="text" name="nome" class="form-control" value="<?= e($p['nome']) ?>" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Categoria</label>
        <select name="categoria_id" class="form-select" required>
            <option value="">Escolha...</option>
            <?php foreach ($categorias as $c): ?>
                <option value="<?= $c['id'] ?>" <?= $p['categoria_id'] == $c['id'] ? 'selected' : '' ?>><?= e($c['nome']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-12">
        <label class="form-label">Descrição</label>
        <textarea name="descricao" class="form-control" rows="3"><?= e($p['descricao']) ?></textarea>
    </div>
    <div class="col-md-4">
        <label class="form-label">Preço (R$)</label>
        <input type="text" name="preco" class="form-control" value="<?= e($p['preco']) ?>" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Estoque</label>
        <input type="number" name="estoque" class="form-control" min="0" value="<?= e($p['estoque']) ?>" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Imagem (arquivo ou link)</label>
        <input type="text" name="imagem" class="form-control" value="<?= e($p['imagem']) ?>">
        <div class="form-text">Ex.: console-retro.svg ou https://...</div>
    </div>
    <div class="col-12">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="ativo" id="ativo" <?= $p['ativo'] ? 'checked' : '' ?>>
            <label class="form-check-label" for="ativo">Produto ativo (aparece na loja)</label>
        </div>
    </div>
    <div class="col-12 d-flex gap-2">
        <button class="btn btn-success" type="submit">Salvar</button>
        <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
    </div>
</form>

<?php include __DIR__ . '/../includes/footer.php'; ?>
