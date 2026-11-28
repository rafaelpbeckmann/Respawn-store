<?php
session_start();
require 'config/conexao.php';

$cliente = $_SESSION['cliente'] ?? null;


$produtos = $pdo->query(
    'SELECT p.id, p.nome, p.descricao, p.preco, p.estoque, p.imagem, c.nome AS categoria
     FROM produtos p
     JOIN categorias c ON c.id = p.categoria_id
     WHERE p.ativo = 1
     ORDER BY p.nome'
)->fetchAll();
?>
<?php
$titulo = 'Produtos';
require 'includes/header.php';
?>
        <section class="cabecalho-pagina">
            <h1>Produtos</h1>
            <p class="subtitulo">Smartphones, notebooks, games e acessórios para o seu setup.</p>
        </section>

        <?php if (empty($produtos)): ?>
            <div class="caixa vazio">
                <p>Nenhum produto cadastrado ainda.</p>
            </div>
        <?php endif; ?>

        <div class="vitrine">
            <?php foreach ($produtos as $p): ?>
                <article class="card">
                    <div class="card-imagem">
                        <?php if ($p['imagem']): ?>
                            <img src="<?= htmlspecialchars($p['imagem']) ?>" alt="<?= htmlspecialchars($p['nome']) ?>">
                        <?php else: ?>
                            <div class="sem-imagem">
                                <span class="sem-imagem-icone" aria-hidden="true"></span>
                                <span>sem imagem</span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="card-corpo">
                        <span class="categoria"><?= htmlspecialchars($p['categoria']) ?></span>
                        <h3><?= htmlspecialchars($p['nome']) ?></h3>

                        <?php if ($p['descricao']): ?>
                            <p class="descricao"><?= htmlspecialchars($p['descricao']) ?></p>
                        <?php endif; ?>

                        <p class="preco">R$ <?= number_format($p['preco'], 2, ',', '.') ?></p>

                        <?php if ($p['estoque'] > 0): ?>
                            <form method="post" action="carrinho.php">
                                <input type="hidden" name="acao" value="adicionar">
                                <input type="hidden" name="produto_id" value="<?= $p['id'] ?>">
                                <button type="submit" class="botao-bloco">Adicionar ao carrinho</button>
                            </form>
                        <?php else: ?>
                            <p class="esgotado">Esgotado</p>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
<?php require 'includes/footer.php'; ?>
