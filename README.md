# 🎮 Retro & Next Games — E-commerce de Consoles (novos e antigos)

Projeto do Challenge do 4º Bimestre. Feito com **HTML5, CSS3, Bootstrap, JavaScript, PHP (PDO) e MySQL/MariaDB**.

## Como rodar no XAMPP (passo a passo)

1. Copie a pasta `loja-consoles` inteira para `C:\xampp\htdocs\`.
2. Abra o **XAMPP Control Panel** e clique em **Start** em **Apache** e em **MySQL**.
3. No navegador, abra `http://localhost/phpmyadmin`.
4. Clique na aba **Importar** → **Escolher arquivo** → selecione `database/schema.sql` → **Importar**.
   (O próprio arquivo cria o banco `loja_consoles`, as tabelas e os dados de teste.)
5. O arquivo `.env` já vem pronto para o XAMPP (usuário `root`, sem senha). Se o seu MySQL tiver senha, edite o `.env`.
   - Se o `.env` não existir, copie o `.env.example` e renomeie para `.env`.
6. Acesse: **http://localhost/loja-consoles/**

## Logins de teste

| Perfil | E-mail | Senha |
|---|---|---|
| Administrador | admin@loja.com | admin123 |
| Cliente | cliente@teste.com | cliente123 |

O painel administrativo fica em `/admin` (só abre para quem tem perfil admin).

## Estrutura

```
loja-consoles/
├── .env.example        modelo das variáveis (vai para o Git)
├── .env                dados reais do banco (NÃO vai para o Git)
├── .gitignore
├── index.php           vitrine com busca e filtro por categoria
├── produto.php         página do produto
├── carrinho.php        carrinho (sessão)
├── login.php / cadastro.php / logout.php
├── checkout.php        pagamento simulado + pedido + baixa de estoque
├── pedido_ok.php       confirmação do pedido
├── admin/              painel (produtos e pedidos)
├── config/             env.php (lê o .env) e conexao.php (PDO)
├── includes/           funcoes.php, header.php, footer.php
├── database/schema.sql tabelas + carga inicial de teste
└── assets/             css, js e imagens
```

## Requisitos do enunciado → onde estão

- **.env fora do código:** `config/env.php` e `config/conexao.php`; `.env` está no `.gitignore`; modelo em `.env.example`.
- **Prepared statements:** todas as consultas usam `?` e `execute([...])`.
- **Senhas:** `password_hash()` em `cadastro.php` e `password_verify()` em `login.php`.
- **Controle de acesso:** `exigir_login()` e `exigir_admin()` em `includes/funcoes.php`, validados no servidor.
- **Carrinho em `$_SESSION`:** `carrinho.php` (adicionar, alterar com limite de estoque, remover, total).
- **Checkout:** só logado; PIX/Boleto/Cartão simulados; cria pedido + itens + baixa de estoque (com transação) + limpa o carrinho.
- **Admin:** CRUD de produtos (se já foi vendido, só desativa) e lista de pedidos com itens e total.
- **Banco:** `usuarios`, `categorias`, `produtos`, `pedidos`, `itens_pedido` (preço congelado), com PK/FK e `DECIMAL`.

## Entrega no Git (obrigatório: link do GitHub/GitLab, sem .zip, vários commits)

Crie um repositório vazio no GitHub e, dentro da pasta do projeto, faça commits **separados**, por exemplo:

```bash
git init
git add .gitignore .env.example README.md
git commit -m "Estrutura inicial, .gitignore e .env.example"

git add database/
git commit -m "Modelagem do banco e schema.sql com carga de teste"

git add config/ includes/
git commit -m "Conexão PDO com .env e funções comuns"

git add index.php produto.php assets/
git commit -m "Vitrine com busca/filtro e página do produto"

git add carrinho.php
git commit -m "Carrinho de compras na sessão"

git add login.php cadastro.php logout.php
git commit -m "Login e cadastro com password_hash"

git add checkout.php pedido_ok.php
git commit -m "Checkout com pagamento simulado e baixa de estoque"

git add admin/
git commit -m "Painel administrativo: produtos e pedidos"

git branch -M main
git remote add origin https://github.com/SEU-USUARIO/SEU-REPO.git
git push -u origin main
```

> Dica: se for em equipe, cada integrante faz seus commits com o próprio usuário. Confira com `git status` que o `.env` **não** aparece.

## Problemas comuns

- **"Erro ao conectar no banco":** MySQL não está ligado no XAMPP, o `schema.sql` não foi importado ou o `.env` está errado.
- **Página abre em branco ou mostra o código PHP:** abra pelo endereço `http://localhost/...`, nunca clicando duas vezes no arquivo.
- **Porta 80 ocupada:** no XAMPP, altere a porta do Apache (Config → httpd.conf) ou feche o programa que a usa (Skype/IIS).
- **MySQL em outra porta:** ajuste `DB_PORT` no `.env`.
