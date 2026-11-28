<?php
session_start();

require 'config/conexao.php';


if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao       = $_POST['acao'] ?? '';
    $produto_id = (int) ($_POST['produto_id'] ?? 0);

    // Busca o estoque do produto para não deixar passar do limite
    $stmt = $pdo->prepare('SELECT estoque FROM produtos WHERE id = :id AND ativo = 1');
    $stmt->execute([':id' => $produto_id]);
    $estoque = $stmt->fetchColumn();   

    if ($acao === 'adicionar' && $estoque !== false) {
        $atual = $_SESSION['carrinho'][$produto_id] ?? 0;
        // Soma 1, mas nunca passa do estoque
        $_SESSION['carrinho'][$produto_id] = min($atual + 1, (int) $estoque);
    }

    if ($acao === 'atualizar' && $estoque !== false) {
        $quantidade = (int) ($_POST['quantidade'] ?? 1);
        $quantidade = max(1, min($quantidade, (int) $estoque));   
        $_SESSION['carrinho'][$produto_id] = $quantidade;
    }

    if ($acao === 'remover') {
        unset($_SESSION['carrinho'][$produto_id]);
    }

    if ($acao === 'limpar') {
        $_SESSION['carrinho'] = [];
    }

    // Remove itens que ficaram com 0 (produto esgotado)
    $_SESSION['carrinho'] = array_filter($_SESSION['carrinho']);

    
    header('Location: carrinho.php');
    exit;
}


$itens    = [];
$subtotal = 0;

if (!empty($_SESSION['carrinho'])) {
    // Cria um "?" para cada produto: IN (?, ?, ?)
    $ids = array_keys($_SESSION['carrinho']);
    $marcadores = implode(',', array_fill(0, count($ids), '?'));

    $stmt = $pdo->prepare("SELECT id, nome, preco, estoque, imagem FROM produtos WHERE id IN ($marcadores)");
    $stmt->execute($ids);

    foreach ($stmt->fetchAll() as $produto) {
        $quantidade = $_SESSION['carrinho'][$produto['id']];
        $total_item = $produto['preco'] * $quantidade;

        $produto['quantidade'] = $quantidade;
        $produto['total_item'] = $total_item;

        $itens[]   = $produto;
        $subtotal += $total_item;
    }
}


function reais($valor) {
    return 'R$ ' . number_format($valor, 2, ',', '.');
}
?>
<?php
$titulo = 'Carrinho';
require 'includes/header.php';
?>
        <a class="voltar" href="index.php">← Continuar comprando</a>
        <h1>Carrinho</h1>

        <?php if (empty($itens)): ?>
            <div class="caixa vazio">
                <p>Seu carrinho está vazio.</p>
                <a class="botao" href="index.php">Ver produtos</a>
            </div>
        <?php else: ?>
            <div class="tabela-wrap">
                <table class="tabela">
                    <tr>
                        <th>Produto</th><th class="num">Preço</th><th>Quantidade</th><th class="num">Total</th><th></th>
                    </tr>

                    <?php foreach ($itens as $item): ?>
                        <tr>
                            <td>
                                <div class="produto-celula">
                                    <?php if ($item['imagem']): ?>
                                        <img class="miniatura" src="<?= htmlspecialchars($item['imagem']) ?>" alt="">
                                    <?php else: ?>
                                        <div class="sem-imagem mini"><span class="sem-imagem-icone" aria-hidden="true"></span></div>
                                    <?php endif; ?>
                                    <?= htmlspecialchars($item['nome']) ?>
                                </div>
                            </td>
                            <td class="num"><?= reais($item['preco']) ?></td>
                            <td>
                                <form method="post" class="form-quantidade">
                                    <input type="hidden" name="acao" value="atualizar">
                                    <input type="hidden" name="produto_id" value="<?= $item['id'] ?>">
                                    <input type="number" name="quantidade" value="<?= $item['quantidade'] ?>"
                                           min="1" max="<?= $item['estoque'] ?>" aria-label="Quantidade">
                                    <button type="submit" class="botao-secundario">atualizar</button>
                                </form>
                            </td>
                            <td class="num"><strong><?= reais($item['total_item']) ?></strong></td>
                            <td>
                                <form method="post">
                                    <input type="hidden" name="acao" value="remover">
                                    <input type="hidden" name="produto_id" value="<?= $item['id'] ?>">
                                    <button type="submit" class="botao-perigo">remover</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </div>

            <div class="caixa resumo">
                <p class="linha-total total"><span>Subtotal</span> <strong><?= reais($subtotal) ?></strong></p>
                <p class="observacao">O frete é calculado na próxima etapa, pelo CEP.</p>

                <div class="acoes">
                    <form method="post">
                        <input type="hidden" name="acao" value="limpar">
                        <button type="submit" class="botao-secundario">esvaziar carrinho</button>
                    </form>
                    <a class="botao botao-destaque" href="finalizar.php">Finalizar compra →</a>
                </div>
            </div>
        <?php endif; ?>
<?php require 'includes/footer.php'; ?>
