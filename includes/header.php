<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$base          = $base ?? '';
$titulo        = $titulo ?? '';
$clienteLogado = $_SESSION['cliente'] ?? null;
$qtdCarrinho   = array_sum($_SESSION['carrinho'] ?? []);
$paginaAtual   = basename($_SERVER['SCRIPT_NAME']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titulo !== '' ? htmlspecialchars($titulo) . ' | ' : '' ?>Respawn store</title>
    <link rel="stylesheet" href="<?= $base ?>css/style.css">
</head>
<body>
    <header class="topo">
        <div class="container topo-conteudo">
            <a class="logo" href="<?= $base ?>index.php">
                <span class="logo-icone" aria-hidden="true"></span>
                <span class="logo-texto">Respawn <span>store</span></span>
            </a>

            <nav class="menu">
                <a href="<?= $base ?>index.php" class="<?= $paginaAtual === 'index.php' ? 'ativo' : '' ?>">Produtos</a>
                <a href="<?= $base ?>carrinho.php" class="link-carrinho <?= $paginaAtual === 'carrinho.php' ? 'ativo' : '' ?>">
                    Carrinho <span class="contador"><?= $qtdCarrinho ?></span>
                </a>

                <?php if ($clienteLogado): ?>
                    <span class="saudacao">Olá, <?= htmlspecialchars($clienteLogado['nome']) ?></span>
                    <?php if ($clienteLogado['is_admin'] === 1): ?>
                        <a href="<?= $base ?>admin/produtos.php" class="<?= $paginaAtual === 'produtos.php' ? 'ativo' : '' ?>">Admin</a>
                    <?php endif; ?>
                    <a href="<?= $base ?>logout.php">Sair</a>
                <?php else: ?>
                    <a href="<?= $base ?>login.php" class="<?= $paginaAtual === 'login.php' ? 'ativo' : '' ?>">Entrar</a>
                    <a href="<?= $base ?>cadastro.php" class="botao botao-pequeno">Cadastrar</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main class="container conteudo">
