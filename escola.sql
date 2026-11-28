-- ============================================================
-- Banco de dados do Sistema Escola
--
-- Você NÃO precisa importar este arquivo se abrir a página
-- instalar.php: ela faz exatamente isto automaticamente.
-- Use este arquivo se preferir criar o banco pelo phpMyAdmin
-- (aba "Importar") ou pelo terminal.
-- ============================================================

CREATE DATABASE IF NOT EXISTS `escola`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `escola`;

CREATE TABLE IF NOT EXISTS `alunos` (
  `id`    INT(11)      NOT NULL AUTO_INCREMENT,
  `nome`  VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `idade` INT(11)      NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_alunos_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
