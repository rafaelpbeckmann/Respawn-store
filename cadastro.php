<?php
require 'config/conexao.php';


$estados = ['AC','AL','AP','AM','BA','CE','DF','ES','GO','MA','MT','MS','MG','PA',
            'PB','PR','PE','PI','RJ','RN','RS','RO','RR','SC','SP','SE','TO'];


$nome = $cpf = $email = $telefone = $cep = $logradouro = '';
$numero = $complemento = $bairro = $cidade = $uf = '';

$erros   = [];
$sucesso = false;


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    
    $nome        = trim($_POST['nome'] ?? '');
    $cpf         = preg_replace('/\D/', '', $_POST['cpf'] ?? '');   
    $email       = trim($_POST['email'] ?? '');
    $telefone    = trim($_POST['telefone'] ?? '');
    $senha       = $_POST['senha'] ?? '';                           
    $confirmar   = $_POST['confirmar_senha'] ?? '';
    $cep         = preg_replace('/\D/', '', $_POST['cep'] ?? '');   
    $logradouro  = trim($_POST['logradouro'] ?? '');
    $numero      = trim($_POST['numero'] ?? '');
    $complemento = trim($_POST['complemento'] ?? '');
    $bairro      = trim($_POST['bairro'] ?? '');
    $cidade      = trim($_POST['cidade'] ?? '');
    $uf          = strtoupper(trim($_POST['uf'] ?? ''));

    
    if ($nome === '') {
        $erros[] = 'Preencha o nome.';
    }
    if (strlen($cpf) !== 11) {
        $erros[] = 'O CPF precisa ter 11 números.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros[] = 'Informe um e-mail válido.';
    }
    if ($telefone === '') {
        $erros[] = 'Preencha o telefone.';
    }
    if (strlen($senha) < 8) {
        $erros[] = 'A senha precisa ter pelo menos 8 caracteres.';
    }
    if ($senha !== $confirmar) {
        $erros[] = 'As senhas não são iguais.';
    }
    if (strlen($cep) !== 8) {
        $erros[] = 'O CEP precisa ter 8 números.';
    }
    if ($logradouro === '' || $numero === '' || $bairro === '' || $cidade === '') {
        $erros[] = 'Preencha o endereço completo.';
    }
    if (!in_array($uf, $estados, true)) {
        $erros[] = 'Selecione um estado.';
    }

    
    if (empty($erros)) {
        $stmt = $pdo->prepare('SELECT email, cpf FROM clientes WHERE email = :email OR cpf = :cpf');
        $stmt->execute([':email' => $email, ':cpf' => $cpf]);

        foreach ($stmt->fetchAll() as $existente) {
            if (strcasecmp($existente['email'], $email) === 0) {
                $erros[] = 'Este e-mail já está cadastrado.';
            }
            if ($existente['cpf'] === $cpf) {
                $erros[] = 'Este CPF já está cadastrado.';
            }
        }
    }

    
    if (empty($erros)) {
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);   

        $sql = 'INSERT INTO clientes
                    (nome, cpf, email, telefone, senha, cep, logradouro, numero, complemento, bairro, cidade, uf)
                VALUES
                    (:nome, :cpf, :email, :telefone, :senha, :cep, :logradouro, :numero, :complemento, :bairro, :cidade, :uf)';

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nome'        => $nome,
            ':cpf'         => $cpf,
            ':email'       => $email,
            ':telefone'    => $telefone,
            ':senha'       => $senhaHash,
            ':cep'         => $cep,
            ':logradouro'  => $logradouro,
            ':numero'      => $numero,
            ':complemento' => $complemento !== '' ? $complemento : null,  
            ':bairro'      => $bairro,
            ':cidade'      => $cidade,
            ':uf'          => $uf,
        ]);

        $sucesso = true;

        
        $nome = $cpf = $email = $telefone = $cep = $logradouro = '';
        $numero = $complemento = $bairro = $cidade = $uf = '';
    }
}
?>
<?php
$titulo = 'Cadastro';
require 'includes/header.php';
?>
        <section class="caixa caixa-media">
            <h1>Cadastro</h1>

            <?php if ($sucesso): ?>
                <div class="alerta alerta-sucesso">
                    <p>Cadastro realizado com sucesso! <a href="login.php">Entrar agora</a></p>
                </div>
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

            <form method="post" class="formulario">
                <fieldset>
                    <legend>Dados pessoais</legend>
                    <div class="grade-campos">
                        <div class="campo">
                            <label for="nome">Nome completo</label>
                            <input type="text" id="nome" name="nome" placeholder="preencha o seu nome" maxlength="100"
                                   value="<?= htmlspecialchars($nome) ?>" required>
                        </div>
                        <div class="campo">
                            <label for="cpf">CPF</label>
                            <input type="text" id="cpf" name="cpf" placeholder="CPF (somente números)" inputmode="numeric"
                                   pattern="[0-9]{11}" maxlength="11" title="Digite os 11 números do CPF, sem pontos ou traço"
                                   value="<?= htmlspecialchars($cpf) ?>" required>
                        </div>
                    </div>
                </fieldset>

                <fieldset>
                    <legend>Contato</legend>
                    <div class="grade-campos">
                        <div class="campo">
                            <label for="email">E-mail</label>
                            <input type="email" id="email" name="email" placeholder="preencha seu email" maxlength="150"
                                   value="<?= htmlspecialchars($email) ?>" required>
                        </div>
                        <div class="campo">
                            <label for="telefone">Telefone</label>
                            <input type="tel" id="telefone" name="telefone" placeholder="Número de telefone" maxlength="20"
                                   value="<?= htmlspecialchars($telefone) ?>" required>
                        </div>
                    </div>
                </fieldset>

                <fieldset>
                    <legend>Acesso</legend>
                    <div class="grade-campos">
                        <div class="campo">
                            <label for="senha">Senha <span class="opcional">(mínimo 8 caracteres)</span></label>
                            <input type="password" id="senha" name="senha" placeholder="crie uma senha" minlength="8"
                                   autocomplete="new-password" required>
                        </div>
                        <div class="campo">
                            <label for="confirmar_senha">Confirmar senha</label>
                            <input type="password" id="confirmar_senha" name="confirmar_senha" placeholder="repita a senha" minlength="8"
                                   autocomplete="new-password" required>
                        </div>
                    </div>
                </fieldset>

                <fieldset>
                    <legend>Endereço</legend>
                    <div class="grade-campos">
                        <div class="campo">
                            <label for="cep">CEP</label>
                            <input type="text" id="cep" name="cep" placeholder="preencha seu CEP" maxlength="9"
                                   value="<?= htmlspecialchars($cep) ?>" required>
                            <span id="cep-status"></span>
                        </div>
                        <div class="campo">
                            <label for="uf">Estado (UF)</label>
                            <select id="uf" name="uf" required>
                                <option value="">estado (UF)</option>
                                <?php foreach ($estados as $sigla): ?>
                                    <option value="<?= $sigla ?>" <?= $uf === $sigla ? 'selected' : '' ?>><?= $sigla ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="campo campo-largo">
                            <label for="logradouro">Logradouro</label>
                            <input type="text" id="logradouro" name="logradouro" placeholder="rua, avenida, travessa..." maxlength="150"
                                   value="<?= htmlspecialchars($logradouro) ?>" required>
                        </div>
                        <div class="campo">
                            <label for="numero">Número</label>
                            <input type="text" id="numero" name="numero" placeholder="número" maxlength="10"
                                   value="<?= htmlspecialchars($numero) ?>" required>
                        </div>
                        <div class="campo">
                            <label for="complemento">Complemento <span class="opcional">(opcional)</span></label>
                            <input type="text" id="complemento" name="complemento" placeholder="complemento (opcional)" maxlength="60"
                                   value="<?= htmlspecialchars($complemento) ?>">
                        </div>
                        <div class="campo">
                            <label for="bairro">Bairro</label>
                            <input type="text" id="bairro" name="bairro" placeholder="bairro" maxlength="80"
                                   value="<?= htmlspecialchars($bairro) ?>" required>
                        </div>
                        <div class="campo">
                            <label for="cidade">Cidade</label>
                            <input type="text" id="cidade" name="cidade" placeholder="cidade" maxlength="80"
                                   value="<?= htmlspecialchars($cidade) ?>" required>
                        </div>
                    </div>
                </fieldset>

                <button type="submit" class="botao-bloco">cadastrar</button>
            </form>

            <p class="texto-centro texto-suave">Já tem conta? <a href="login.php">Entrar</a></p>
        </section>

        <script src="js/cep.js"></script>
<?php require 'includes/footer.php'; ?>
