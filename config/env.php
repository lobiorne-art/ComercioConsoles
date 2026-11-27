<?php
// Lê o arquivo .env (na raiz do projeto) e guarda as variáveis em $_ENV.
$arquivoEnv = __DIR__ . '/../.env';

if (!file_exists($arquivoEnv)) {
    die('Arquivo .env não encontrado. Copie o .env.example para .env.');
}

foreach (file($arquivoEnv, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $linha) {
    $linha = trim($linha);
    if ($linha === '' || $linha[0] === '#' || strpos($linha, '=') === false) {
        continue; // ignora comentários e linhas inválidas
    }
    [$chave, $valor] = explode('=', $linha, 2);
    $_ENV[trim($chave)] = trim($valor);
}
