<?php
session_start();
require '../config/conexao.php';

if (empty($_SESSION['cliente']) || $_SESSION['cliente']['is_admin'] !== 1) {
    header('Location: ../login.php');
    exit;
}

$categorias = $pdo->query('SELECT id, nome FROM categorias ORDER BY nome')->fetchAll();

$nome = $descricao = $preco = $estoque = '';
$categoria_id = '';
$erros   = [];
$sucesso = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome         = trim($_POST['nome'] ?? '');
    $categoria_id = (int) ($_POST['categoria_id'] ?? 0);
    $descricao    = trim($_POST['descricao'] ?? '');
    $preco        = str_replace(',', '.', trim($_POST['preco'] ?? ''));
    $estoque      = trim($_POST['estoque'] ?? '');

    if ($nome === '') {
        $erros[] = 'Preencha o nome do produto.';
    }
    if (!in_array($categoria_id, array_column($categorias, 'id'))) {
        $erros[] = 'Selecione uma categoria.';
    }
    if (!is_numeric($preco) || $preco <= 0) {
        $erros[] = 'Informe um preço válido.';
    }
    if (!ctype_digit($estoque)) {
        $erros[] = 'O estoque precisa ser um número inteiro (0 ou mais).';
    }

    $caminhoImagem = null;
    $arquivo = $_FILES['imagem'] ?? null;

    if ($arquivo && $arquivo['error'] !== UPLOAD_ERR_NO_FILE) {
        $extensoes = ['jpg', 'jpeg', 'png', 'webp'];
        $extensao  = strtolower(pathinfo($arquivo['name'], PATHINFO_EXTENSION));

        if ($arquivo['error'] !== UPLOAD_ERR_OK) {
            $erros[] = 'Erro ao enviar a imagem.';
        } elseif (!in_array($extensao, $extensoes, true) || !getimagesize($arquivo['tmp_name'])) {
            $erros[] = 'A imagem precisa ser JPG, PNG ou WEBP.';
        } elseif ($arquivo['size'] > 2 * 1024 * 1024) {
            $erros[] = 'A imagem pode ter no máximo 2 MB.';
        } elseif (empty($erros)) {
            $nomeArquivo = uniqid('produto_') . '.' . $extensao;
            $pasta = __DIR__ . '/../img/produtos/';

            if (!is_dir($pasta)) {
                mkdir($pasta, 0777, true);
            }

            move_uploaded_file($arquivo['tmp_name'], $pasta . $nomeArquivo);
            $caminhoImagem = 'img/produtos/' . $nomeArquivo;
        }
    }

    if (empty($erros)) {
        $stmt = $pdo->prepare(
            'INSERT INTO produtos (categoria_id, nome, descricao, preco, estoque, imagem)
             VALUES (:categoria_id, :nome, :descricao, :preco, :estoque, :imagem)'
        );
        $stmt->execute([
            ':categoria_id' => $categoria_id,
            ':nome'         => $nome,
            ':descricao'    => $descricao !== '' ? $descricao : null,
            ':preco'        => $preco,
            ':estoque'      => (int) $estoque,
            ':imagem'       => $caminhoImagem,
        ]);

        $sucesso = true;
        $nome = $descricao = $preco = $estoque = '';
        $categoria_id = '';
    }
}

$produtos = $pdo->query(
    'SELECT p.id, p.nome, p.preco, p.estoque, p.imagem, c.nome AS categoria
     FROM produtos p
     JOIN categorias c ON c.id = p.categoria_id
     ORDER BY p.id DESC'
)->fetchAll();
?>
<?php
$base   = '../';
$titulo = 'Admin - Produtos';
require '../includes/header.php';
?>
        <a class="voltar" href="../index.php">← Voltar para a loja</a>
        <h1>Cadastro de produtos</h1>

        <?php if ($sucesso): ?>
            <div class="alerta alerta-sucesso"><p>Produto cadastrado com sucesso!</p></div>
        <?php endif; ?>

        <?php if (!empty($erros)): ?>
            <div class="alerta alerta-erro">
                <ul>
                    <?php foreach ($erros as $erro): ?>
                        <li><?= htmlspecialchars($erro) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="layout-admin">
            <section class="caixa">
                <h2>Novo produto</h2>
                <form method="post" enctype="multipart/form-data" class="formulario">
                    <div class="campo">
                        <label for="nome">Nome</label>
                        <input type="text" id="nome" name="nome" placeholder="nome do produto" maxlength="120"
                               value="<?= htmlspecialchars($nome) ?>" required>
                    </div>

                    <div class="campo">
                        <label for="categoria_id">Categoria</label>
                        <select id="categoria_id" name="categoria_id" required>
                            <option value="">categoria</option>
                            <?php foreach ($categorias as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= (int) $categoria_id === (int) $cat['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['nome']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="campo">
                        <label for="descricao">Descrição <span class="opcional">(opcional)</span></label>
                        <textarea id="descricao" name="descricao" placeholder="descrição (opcional)"><?= htmlspecialchars($descricao) ?></textarea>
                    </div>

                    <div class="grade-campos">
                        <div class="campo">
                            <label for="preco">Preço (R$)</label>
                            <input type="number" id="preco" name="preco" placeholder="preço" step="0.01" min="0.01"
                                   value="<?= htmlspecialchars($preco) ?>" required>
                        </div>
                        <div class="campo">
                            <label for="estoque">Estoque</label>
                            <input type="number" id="estoque" name="estoque" placeholder="estoque" min="0"
                                   value="<?= htmlspecialchars($estoque) ?>" required>
                        </div>
                    </div>

                    <div class="campo">
                        <label for="imagem">Imagem <span class="opcional">(JPG, PNG ou WEBP, até 2 MB)</span></label>
                        <input type="file" id="imagem" name="imagem" accept=".jpg,.jpeg,.png,.webp">
                    </div>

                    <button type="submit" class="botao-bloco">cadastrar produto</button>
                </form>
            </section>

            <section>
                <h2>Produtos cadastrados</h2>
                <div class="tabela-wrap">
                    <table class="tabela">
                        <tr>
                            <th>ID</th><th>Imagem</th><th>Nome</th><th>Categoria</th><th class="num">Preço</th><th class="num">Estoque</th>
                        </tr>
                        <?php foreach ($produtos as $p): ?>
                            <tr>
                                <td><?= $p['id'] ?></td>
                                <td>
                                    <?php if ($p['imagem']): ?>
                                        <img class="miniatura" src="../<?= htmlspecialchars($p['imagem']) ?>" alt="">
                                    <?php else: ?>
                                        <div class="sem-imagem mini" title="sem imagem"><span class="sem-imagem-icone" aria-hidden="true"></span></div>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($p['nome']) ?></td>
                                <td><?= htmlspecialchars($p['categoria']) ?></td>
                                <td class="num">R$ <?= number_format($p['preco'], 2, ',', '.') ?></td>
                                <td class="num"><?= $p['estoque'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
            </section>
        </div>
<?php require '../includes/footer.php'; ?>
