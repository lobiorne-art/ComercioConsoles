<?php
// Funções usadas em todo o site. Toda página inclui este arquivo primeiro.
session_start();
require_once __DIR__ . '/../config/conexao.php';

// Escapa texto para exibir no HTML com segurança (evita XSS)
function e($texto) {
    return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8');
}

// Formata dinheiro: 1234.5 -> R$ 1.234,50
function preco($valor) {
    return 'R$ ' . number_format((float)$valor, 2, ',', '.');
}

function redirecionar($url) {
    header('Location: ' . $url);
    exit;
}

// Guarda uma mensagem para aparecer na próxima página (tipo: success, danger, warning, info)
function mensagem($tipo, $texto) {
    $_SESSION['mensagem'] = ['tipo' => $tipo, 'texto' => $texto];
}

function logado() {
    return isset($_SESSION['usuario']);
}

function eh_admin() {
    return logado() && $_SESSION['usuario']['perfil'] === 'admin';
}

// Páginas que exigem login (ex.: checkout)
function exigir_login() {
    if (!logado()) {
        $_SESSION['voltar'] = basename($_SERVER['SCRIPT_NAME']); // volta para cá depois do login
        mensagem('warning', 'Faça login ou cadastre-se para continuar.');
        redirecionar('login.php');
    }
}

// Páginas do /admin: só entra quem tem perfil admin (validado no servidor)
function exigir_admin() {
    if (!logado()) {
        mensagem('warning', 'Faça login para acessar o painel.');
        redirecionar('../login.php');
    }
    if (!eh_admin()) {
        http_response_code(403);
        die('Acesso negado. Esta área é só para administradores.');
    }
}

// Se a imagem for um link (http...) usa direto; senão busca em assets/img/
function imagem_url($imagem, $raiz = '') {
    if (preg_match('#^https?://#', $imagem)) {
        return $imagem;
    }
    return $raiz . 'assets/img/' . $imagem;
}

// Monta a lista do carrinho com dados atuais do banco.
// Retorna [lista de itens, total geral].
function itens_do_carrinho($pdo) {
    $itens = [];
    $total = 0;

    foreach (($_SESSION['carrinho'] ?? []) as $id => $qtd) {
        $stmt = $pdo->prepare('SELECT * FROM produtos WHERE id = ? AND ativo = 1');
        $stmt->execute([$id]);
        $produto = $stmt->fetch();

        // produto sumiu, foi desativado ou acabou o estoque: tira do carrinho
        if (!$produto || $produto['estoque'] < 1) {
            unset($_SESSION['carrinho'][$id]);
            continue;
        }
        // nunca deixa a quantidade passar do estoque
        if ($qtd > $produto['estoque']) {
            $qtd = $produto['estoque'];
            $_SESSION['carrinho'][$id] = $qtd;
        }

        $subtotal = round($produto['preco'] * $qtd, 2);
        $total += $subtotal;
        $itens[] = ['produto' => $produto, 'quantidade' => $qtd, 'subtotal' => $subtotal];
    }
    return [$itens, round($total, 2)];
}
