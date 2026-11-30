-- Banco de dados do Sistema de Entregas
-- Compatível com os arquivos PHP do repositório.

CREATE DATABASE IF NOT EXISTS `entregas`
    DEFAULT CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE `entregas`;

CREATE TABLE IF NOT EXISTS `usuarios` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `email` VARCHAR(200) NOT NULL,
    `nome` VARCHAR(200) NOT NULL,
    `senha` VARCHAR(200) NOT NULL,
    `tipo` ENUM('consumidor', 'entregador', 'gerente') NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_usuarios_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `entregas` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `id_consumidor` INT(11) NOT NULL,
    `id_entregador` INT(11) DEFAULT NULL,
    `largura` FLOAT NOT NULL,
    `altura` FLOAT NOT NULL,
    `profundidade` FLOAT NOT NULL,
    `peso` FLOAT NOT NULL,
    `sensivel` ENUM('sim', 'nao') NOT NULL,
    `status` ENUM('disponivel', 'em_rota', 'entregue', 'cancelado') NOT NULL DEFAULT 'disponivel',
    PRIMARY KEY (`id`),
    KEY `idx_entregas_consumidor` (`id_consumidor`),
    KEY `idx_entregas_entregador` (`id_entregador`),
    KEY `idx_entregas_status` (`status`),
    CONSTRAINT `fk_entregas_consumidor`
        FOREIGN KEY (`id_consumidor`) REFERENCES `usuarios` (`id`),
    CONSTRAINT `fk_entregas_entregador`
        FOREIGN KEY (`id_entregador`) REFERENCES `usuarios` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Cadastro inicial do gerente:
-- E-mail: gerente@entregas.com
-- Senha: 123456
-- Execute este INSERT apenas uma vez.
INSERT INTO `usuarios` (`nome`, `email`, `senha`, `tipo`)
SELECT 'Gerente', 'gerente@entregas.com', SHA2('123456', 256), 'gerente'
WHERE NOT EXISTS (
    SELECT 1 FROM `usuarios` WHERE `email` = 'gerente@entregas.com'
);
