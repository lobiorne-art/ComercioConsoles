<?php
// Antes de incluir, a página define $titulo e (se estiver em /admin) $raiz = '../'
$raiz   = $raiz ?? '';
$titulo = $titulo ?? 'Loja de Consoles';
$qtdCarrinho = array_sum($_SESSION['carrinho'] ?? []);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?> | Retro &amp; Next Games</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= $raiz ?>assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= $raiz ?>index.php">🎮 Retro &amp; Next Games</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item"><a class="nav-link" href="<?= $raiz ?>index.php">Produtos</a></li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $raiz ?>carrinho.php">
                        🛒 Carrinho <span class="badge bg-warning text-dark"><?= $qtdCarrinho ?></span>
                    </a>
                </li>
                <?php if (eh_admin()): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= $raiz ?>admin/index.php">Painel Admin</a></li>
                <?php endif; ?>
                <?php if (logado()): ?>
                    <li class="nav-item"><span class="nav-link text-info">Olá, <?= e($_SESSION['usuario']['nome']) ?></span></li>
                    <li class="nav-item"><a class="nav-link" href="<?= $raiz ?>logout.php">Sair</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?= $raiz ?>login.php">Entrar</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= $raiz ?>cadastro.php">Cadastrar</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main class="container my-4">
<?php if (isset($_SESSION['mensagem'])): ?>
    <div class="alert alert-<?= e($_SESSION['mensagem']['tipo']) ?> alert-dismissible fade show">
        <?= e($_SESSION['mensagem']['texto']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['mensagem']); ?>
<?php endif; ?>
