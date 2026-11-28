<?php
session_start();                 
require 'config/conexao.php';


if (isset($_SESSION['cliente'])) {
    header('Location: index.php');
    exit;
}

$email = '';
$erro  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    
    $stmt = $pdo->prepare('SELECT id, nome, senha, is_admin FROM clientes WHERE email = :email');
    $stmt->execute([':email' => $email]);
    $cliente = $stmt->fetch();   

    
    if ($cliente && password_verify($senha, $cliente['senha'])) {

        session_regenerate_id(true);   

        
        $_SESSION['cliente'] = [
            'id'       => $cliente['id'],
            'nome'     => $cliente['nome'],
            'is_admin' => (int) $cliente['is_admin'],
        ];

        header('Location: index.php');   
        exit;
    }

    $erro = 'E-mail ou senha incorretos.';
}
?>
<?php
$titulo = 'Entrar';
require 'includes/header.php';
?>
        <section class="caixa caixa-estreita">
            <h1>Entrar</h1>

            <?php if ($erro !== ''): ?>
                <div class="alerta alerta-erro"><p><?= htmlspecialchars($erro) ?></p></div>
            <?php endif; ?>

            <form method="post" class="formulario">
                <div class="campo">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" placeholder="seu e-mail"
                           value="<?= htmlspecialchars($email) ?>" required>
                </div>
                <div class="campo">
                    <label for="senha">Senha</label>
                    <input type="password" id="senha" name="senha" placeholder="sua senha"
                           autocomplete="current-password" required>
                </div>
                <button type="submit" class="botao-bloco">entrar</button>
            </form>

            <p class="texto-centro texto-suave">Ainda não tem conta? <a href="cadastro.php">Cadastre-se</a></p>
        </section>
<?php require 'includes/footer.php'; ?>
