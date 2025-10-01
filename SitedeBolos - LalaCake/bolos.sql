-- --------------------------------------------------------
-- Banco de Dados: bolos
-- --------------------------------------------------------

DROP DATABASE IF EXISTS `bolos`;
CREATE DATABASE IF NOT EXISTS `bolos` 
  DEFAULT CHARACTER SET utf8mb4 
  COLLATE utf8mb4_general_ci;

USE `bolos`;

-- --------------------------------------------------------
-- Estrutura da tabela categorias
-- --------------------------------------------------------
DROP TABLE IF EXISTS `categorias`;
CREATE TABLE `categorias` (
  `categoria_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(30) NOT NULL,
  `posicao` TINYINT UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`categoria_id`),
  UNIQUE KEY `uk_nome` (`nome`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `categorias` (`categoria_id`, `nome`, `posicao`) VALUES
  (1, 'Nossos Bolos', 1),
  (2, 'Bolo Baby', 3),
  (3, 'Mini Bolos', 2),
  (4, 'Bolos Recheados', 4),
  (5, 'Bolo Caseiro no Pote', 5),
  (6, 'Gelados', 6),
  (7, 'Cucas e Tortas', 7),
  (8, 'Coberturas', 8),
  (9, 'Bolos Especiais', 9);

-- --------------------------------------------------------
-- Estrutura da tabela produtos
-- --------------------------------------------------------
DROP TABLE IF EXISTS `produtos`;
CREATE TABLE `produtos` (
  `produto_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(50) NOT NULL,
  `categoria_id` INT UNSIGNED NOT NULL,
  `descricao` VARCHAR(500) NOT NULL,
  `ingredientes` VARCHAR(500) NOT NULL,
  `preco_venda` DECIMAL(12,2) UNSIGNED NOT NULL,
  `gluten` TINYINT(1) NOT NULL DEFAULT 0,
  `lactose` TINYINT(1) NOT NULL DEFAULT 0,
  `alergenicos` TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`produto_id`),
  UNIQUE KEY `uk_nome` (`nome`),
  CONSTRAINT `fk_produtos_categorias` 
    FOREIGN KEY (`categoria_id`) 
    REFERENCES `categorias` (`categoria_id`)
    ON DELETE NO ACTION 
    ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `produtos` 
(`produto_id`, `nome`, `categoria_id`, `descricao`, `ingredientes`, `preco_venda`, `gluten`, `lactose`, `alergenicos`) VALUES
  (1, 'Bolo Cappuccino', 1, 'Com uma textura marmorizada e aroma inconfundível, esta receita combina o café com o leite em um bolo perfeito!', 'Açúcar, ovo, farinha de trigo enriquecida com ferro e ácido fólico, óleo vegetal, iogurte natural integral, leite em pó integral, café solúvel e fermento químico.', 28.00, 1, 1, 1),
  (2, 'Bolo Piscina de Chocolate com Leitinho e Pistache', 1, 'Que tal combinar Pistache e Leitinho com o sabor do Chocolate? O resultado é uma piscina deliciosa e super charmosa!', 'Leite condensado, farinha de trigo enriquecida, açúcar, água, creme de leite, leite em pó integral, margarina, óleo de soja, pasta sabor pistache, chocolate em pó, pistache, fermentos químicos, amido de milho, achocolatado em pó e sal.', 50.00, 1, 1, 1),
  (4, 'Bolo de Iogurte com Pistache', 1, 'A combinação do nosso famoso Bolo de Iogurte com pedacinhos de pistache e uma cobertura especial.', 'Açúcar, farinha de trigo, ovo, iogurte natural, óleo vegetal, leite condensado, pistache, fermentos químicos.', 40.00, 1, 1, 1),
  (5, 'Mini Bolo de Banana com Canela', 3, 'A união do delicioso sabor da banana com um toque de canela.', 'Banana, açúcar cristal, farinha de trigo com fermento, ovo, óleo vegetal, fermentos químicos, amido de milho, açúcar refinado e canela.', 11.00, 1, 0, 1),
  (6, 'Bolo Pão de Mel', 4, 'Receita exclusiva do programa Bake Off! Recheado com doce de leite e finalizado com cobertura de chocolate.', 'Doce de leite, farinha de trigo, leite integral, ovo, açúcar mascavo, açúcar, mel, chocolate em pó, óleo de soja, nozes, achocolatado em pó, creme de leite, canela, fermentos químicos, cravo.', 60.00, 1, 1, 1);

-- --------------------------------------------------------
-- Estrutura da tabela usuarios
-- --------------------------------------------------------
DROP TABLE IF EXISTS `usuarios`;
CREATE TABLE `usuarios` (
  `usuario_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(20) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `senha` CHAR(32) NOT NULL,
  `foto` MEDIUMBLOB DEFAULT NULL,
  PRIMARY KEY (`usuario_id`),
  UNIQUE KEY `uk_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `usuarios` (`usuario_id`, `nome`, `email`, `senha`, `foto`) VALUES
  (3, 'Admin', 'admin@lalacake.com.br', 'f92447e8daa44c3345b6b00905ba7589', NULL),
  (5, 'Suporte', 'suporte@lalacake.com.br', 'fa41690aefaa2eaefbfac023707b2fea', NULL);

  