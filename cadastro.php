<?php
require_once __DIR__ . '/includes/funcoes.php';

if (logado()) {
    redirecionar('index.php');
}

$erros = [];
$nome = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome      = trim($_POST['nome'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $senha     = $_POST['senha'] ?? '';
    $confirmar = $_POST['confirmar'] ?? '';

    if ($nome === '') {
        $erros[] = 'Informe seu nome.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros[] = 'E-mail inválido.';
    }
    if (strlen($senha) < 6) {
        $erros[] = 'A senha precisa ter pelo menos 6 caracteres.';
    }
    if ($senha !== $confirmar) {
        $erros[] = 'As senhas não conferem.';
    }

    if (count($erros) === 0) {
        $stmt = $pdo->prepare('SELECT id FROM usuarios WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $erros[] = 'Este e-mail já está cadastrado.';
        }
    }

    if (count($erros) === 0) {
        // Nunca guardamos a senha pura: password_hash cria o hash
        $hash = password_hash($senha, PASSWORD_DEFAULT);

        // O perfil é sempre "cliente" (ninguém vira admin pelo cadastro)
        $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha, perfil) VALUES (?, ?, ?, 'cliente')");
        $stmt->execute([$nome, $email, $hash]);

        // Já deixa a pessoa logada
        session_regenerate_id(true);
        $_SESSION['usuario'] = ['id' => $pdo->lastInsertId(), 'nome' => $nome, 'perfil' => 'cliente'];
        mensagem('success', 'Cadastro realizado com sucesso!');

        $destino = $_SESSION['voltar'] ?? 'index.php';
        unset($_SESSION['voltar']);
        redirecionar($destino);
    }
}

$titulo = 'Cadastro';
include __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h1 class="h4 mb-3">Criar conta</h1>
                <?php foreach ($erros as $erro): ?>
                    <div class="alert alert-danger py-2"><?= e($erro) ?></div>
                <?php endforeach; ?>
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Nome</label>
                        <input type="text" name="nome" class="form-control" value="<?= e($nome) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">E-mail</label>
                        <input type="email" name="email" class="form-control" value="<?= e($email) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Senha (mín. 6 caracteres)</label>
                        <input type="password" name="senha" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirmar senha</label>
                        <input type="password" name="confirmar" class="form-control" required>
                    </div>
                    <button class="btn btn-success w-100" type="submit">Cadastrar</button>
                </form>
                <p class="mt-3 mb-0 text-center">Já tem conta? <a href="login.php">Entrar</a></p>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
