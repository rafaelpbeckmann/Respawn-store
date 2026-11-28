RESPAWN STORE - LOJA VIRTUAL DE ELETRÔNICOS
============================================

Loja virtual feita em PHP puro + MySQL, para rodar no XAMPP (Windows).


AUTOR
-----
Rafael Beckmann
Aluno do 2º semestre de Ciência da Computação - UNAMA


REQUISITOS
----------
- XAMPP com Apache e MySQL (o PHP e o phpMyAdmin já vêm com ele).
- Internet, para a busca de endereço pelo CEP (ViaCEP).


COMO INSTALAR
-------------
1. Copie a pasta "loja" para C:\xampp\htdocs\
   O caminho final deve ficar: C:\xampp\htdocs\loja

2. Abra o XAMPP Control Panel e clique em "Start" no Apache e no MySQL.

3. Acesse http://localhost/phpmyadmin, abra a aba "SQL", cole todo o
   conteúdo do arquivo sql/banco.sql e clique em "Executar".
   (Ou use a aba "Importar" e escolha o arquivo sql/banco.sql.)

   O script cria o banco "loja" do zero, com as 5 tabelas, as categorias,
   8 produtos de exemplo e o usuário administrador.
   ATENÇÃO: se já existir um banco chamado "loja", ele será apagado e
   criado de novo.

4. Abra no navegador: http://localhost/loja

A conexão com o banco está em config/conexao.php e usa a configuração
padrão do XAMPP (usuário "root", sem senha). Se o seu MySQL tiver senha,
altere esse arquivo.


LOGIN DO ADMINISTRADOR
----------------------
E-mail: admin@loja.com
Senha:  admin123

Depois de entrar, o link "Admin" aparece no menu. Nele é possível
cadastrar produtos (com imagem opcional) e ver a lista de produtos.

Clientes comuns podem criar conta em "Cadastrar".


REGRA DE FRETE
--------------
A loja fica no Pará (PA). O frete é calculado pelo estado (UF) do
endereço de entrega:

  Mesmo estado da loja (PA) ...... R$ 15,00
  Demais estados da Região Norte . R$ 25,00  (AC, AM, AP, RO, RR, TO)
  Região Nordeste ................ R$ 35,00  (AL, BA, CE, MA, PB, PE, PI, RN, SE)
  Região Centro-Oeste ............ R$ 40,00  (DF, GO, MS, MT)
  Região Sudeste ................. R$ 45,00  (ES, MG, RJ, SP)
  Região Sul ..................... R$ 50,00  (PR, RS, SC)

  Compras a partir de R$ 500,00 (subtotal) têm FRETE GRÁTIS.

O valor aparece na tela assim que o estado é escolhido (ou preenchido
pelo CEP), mas o valor cobrado é sempre calculado de novo no servidor,
na hora de confirmar a compra.


ESTRUTURA DE PASTAS
-------------------
  index.php           vitrine de produtos
  cadastro.php        cadastro de clientes (com busca de CEP)
  login.php           entrar
  logout.php          sair
  carrinho.php        carrinho de compras
  finalizar.php       endereço, frete e confirmação da compra
  admin/produtos.php  área do administrador (cadastro de produtos)
  config/conexao.php  conexão com o banco
  includes/           cabeçalho e rodapé usados em todas as páginas
  css/style.css       visual da loja
  js/cep.js           busca de CEP (ViaCEP) e cálculo do frete na tela
  img/produtos/       imagens enviadas pelo admin
  sql/banco.sql       script do banco de dados
