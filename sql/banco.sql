DROP DATABASE IF EXISTS loja;

CREATE DATABASE loja
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE loja;



CREATE TABLE clientes (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  nome        VARCHAR(100) NOT NULL,
  email       VARCHAR(150) NOT NULL UNIQUE,
  senha       VARCHAR(255) NOT NULL,
  cpf         CHAR(11)     NOT NULL UNIQUE,
  telefone    VARCHAR(20),
  cep         CHAR(8),
  logradouro  VARCHAR(150),
  numero      VARCHAR(10),
  complemento VARCHAR(60),
  bairro      VARCHAR(80),
  cidade      VARCHAR(80),
  uf          CHAR(2),
  is_admin    TINYINT(1)   NOT NULL DEFAULT 0,
  criado_em   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;




CREATE TABLE categorias (
  id   INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(60) NOT NULL UNIQUE
) ENGINE=InnoDB;




CREATE TABLE produtos (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  categoria_id INT           NOT NULL,
  nome         VARCHAR(120)  NOT NULL,
  descricao    TEXT,
  preco        DECIMAL(10,2) NOT NULL,
  estoque      INT           NOT NULL DEFAULT 0,
  imagem       VARCHAR(255),
  ativo        TINYINT(1)    NOT NULL DEFAULT 1,
  criado_em    DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (categoria_id) REFERENCES categorias(id)
    ON DELETE RESTRICT
) ENGINE=InnoDB;



CREATE TABLE compras (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  cliente_id  INT           NOT NULL,
  data_compra DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  cep         CHAR(8)       NOT NULL,
  logradouro  VARCHAR(150)  NOT NULL,
  numero      VARCHAR(10)   NOT NULL,
  complemento VARCHAR(60),
  bairro      VARCHAR(80)   NOT NULL,
  cidade      VARCHAR(80)   NOT NULL,
  uf          CHAR(2)       NOT NULL,
  subtotal    DECIMAL(10,2) NOT NULL,
  frete       DECIMAL(10,2) NOT NULL,
  total       DECIMAL(10,2) NOT NULL,
  status      VARCHAR(20)   NOT NULL DEFAULT 'Pendente',
  FOREIGN KEY (cliente_id) REFERENCES clientes(id)
    ON DELETE RESTRICT
) ENGINE=InnoDB;




CREATE TABLE itens_compra (
  id             INT AUTO_INCREMENT PRIMARY KEY,
  compra_id      INT           NOT NULL,
  produto_id     INT           NOT NULL,
  quantidade     INT           NOT NULL,
  preco_unitario DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (compra_id) REFERENCES compras(id)
    ON DELETE CASCADE,
  FOREIGN KEY (produto_id) REFERENCES produtos(id)
    ON DELETE RESTRICT
) ENGINE=InnoDB;


INSERT INTO categorias (id, nome) VALUES
  (1, 'Smartphones'),
  (2, 'Notebooks'),
  (3, 'Fones de Ouvido'),
  (4, 'Periféricos'),
  (5, 'Games'),
  (6, 'Acessórios');



INSERT INTO produtos (categoria_id, nome, descricao, preco, estoque, imagem, ativo) VALUES
  (1, 'Smartphone Nova X12 128 GB', 'Tela AMOLED de 6,5", câmera tripla de 50 MP e bateria de 5000 mAh.', 1899.90, 12, NULL, 1),
  (1, 'Smartphone Lite S5 64 GB', 'Tela de 6,1", 4 GB de RAM e carregamento rápido de 18 W.', 999.00, 0, NULL, 1),
  (2, 'Notebook Pro 15 Core i7 16 GB', 'SSD de 512 GB, tela Full HD de 15,6" e teclado retroiluminado.', 5499.00, 4, NULL, 1),
  (2, 'Notebook Essencial 14 Ryzen 5 8 GB', 'SSD de 256 GB, tela de 14" e apenas 1,4 kg.', 3199.90, 7, NULL, 1),
  (3, 'Fone Bluetooth Pulse ANC', 'Cancelamento de ruído ativo e até 30 horas de bateria.', 449.90, 20, NULL, 1),
  (4, 'Teclado Mecânico RGB TKL', 'Switches azuis, layout ABNT2 e iluminação RGB por tecla.', 289.90, 15, NULL, 1),
  (5, 'Controle Sem Fio Gamer Pad', 'Compatível com PC e consoles, com vibração e bateria recarregável.', 329.00, 9, NULL, 1),
  (6, 'Carregador USB-C 65 W GaN', 'Duas portas USB-C e uma USB-A, compacto para viagem.', 199.90, 25, NULL, 1);



INSERT INTO clientes (nome, email, senha, cpf, telefone, is_admin) VALUES
  ('Administrador', 'admin@loja.com', '$2y$12$N9LvuHMn7VQZGyI./yOdkeTe.lj14wbEw35yzhxIdK8tPy9xTtNnG', '00000000000', NULL, 1);
