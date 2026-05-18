-- Lar Seguro — Schema completo e atualizado
-- Gerado para corresponder ao código PHP atual
-- Versão: 2026-05

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
SET NAMES utf8mb4;

-- --------------------------------------------------------
-- Base de dados
-- --------------------------------------------------------

CREATE DATABASE IF NOT EXISTS `lar_seguro`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE `lar_seguro`;

-- --------------------------------------------------------
-- Tabela `utilizador`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `utilizador` (
  `id_utilizador` int(11)       NOT NULL AUTO_INCREMENT,
  `nome`          varchar(150)  NOT NULL,
  `email`         varchar(150)  NOT NULL,
  `senha`         varchar(255)  NOT NULL,
  `funcao`        enum('admin','funcionario','utente') NOT NULL,
  `telefone`      varchar(20)   DEFAULT NULL,
  `data_criacao`  timestamp     NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_utilizador`),
  UNIQUE KEY `uk_utilizador_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Tabela `utente`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `utente` (
  `id_utente`                  int(11)       NOT NULL AUTO_INCREMENT,
  `id_utilizador`              int(11)       DEFAULT NULL,
  `nome`                       varchar(150)  DEFAULT NULL,
  `idade`                      int(11)       DEFAULT NULL,
  `genero`                     varchar(20)   DEFAULT NULL,
  `contacto_emergencia`        varchar(20)   DEFAULT NULL,
  `rua`                        varchar(150)  DEFAULT NULL,
  `numero_porta`               varchar(20)   DEFAULT NULL,
  `andar`                      varchar(20)   DEFAULT NULL,
  `codigo_postal`              varchar(20)   DEFAULT NULL,
  `localidade`                 varchar(100)  DEFAULT NULL,
  `condicao`                   varchar(150)  DEFAULT NULL,
  `status_presenca`            varchar(20)   NOT NULL DEFAULT 'em_casa',
  `ultimo_comodo_movimento`    varchar(50)   DEFAULT NULL,
  `ultima_atividade`           datetime      DEFAULT NULL,
  `ultima_atualizacao_presenca` datetime     DEFAULT NULL,
  `data_registo`               timestamp     NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_utente`),
  KEY `idx_utente_id_utilizador` (`id_utilizador`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Tabela `sensor`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `sensor` (
  `id_sensor`       int(11)      NOT NULL AUTO_INCREMENT,
  `id_utente`       int(11)      NOT NULL,
  `nome_sensor`     varchar(100) NOT NULL,
  `tipo_sensor`     varchar(50)  NOT NULL,
  `ativo`           tinyint(1)   NOT NULL DEFAULT 1,
  `data_instalacao` timestamp    NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_sensor`),
  UNIQUE KEY `uk_sensor_utente_nome` (`id_utente`, `nome_sensor`),
  KEY `idx_sensor_utente` (`id_utente`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Tabela `leitura_sensor`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `leitura_sensor` (
  `id_leitura` int(11)    NOT NULL AUTO_INCREMENT,
  `id_sensor`  int(11)    NOT NULL,
  `movimento`  tinyint(1) NOT NULL DEFAULT 1,
  `data_hora`  timestamp  NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_leitura`),
  KEY `idx_leitura_sensor` (`id_sensor`),
  KEY `idx_leitura_data`   (`data_hora`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Tabela `alerta`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `alerta` (
  `id_alerta`   int(11)      NOT NULL AUTO_INCREMENT,
  `id_utente`   int(11)      NOT NULL,
  `tipo_alerta` varchar(100) DEFAULT NULL,
  `descricao`   text         DEFAULT NULL,
  `nivel`       varchar(20)  NOT NULL DEFAULT 'medio',
  `resolvido`   tinyint(1)   NOT NULL DEFAULT 0,
  `data_hora`   timestamp    NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_alerta`),
  KEY `idx_alerta_utente` (`id_utente`),
  KEY `idx_alerta_data`   (`data_hora`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Tabela `historico_atividade`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `historico_atividade` (
  `id_historico` int(11)      NOT NULL AUTO_INCREMENT,
  `id_utente`    int(11)      NOT NULL,
  `descricao`    varchar(255) NOT NULL,
  `data_hora`    timestamp    NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_historico`),
  KEY `idx_historico_utente` (`id_utente`),
  KEY `idx_historico_data`   (`data_hora`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Tabela `tempo_comodo_utente`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `tempo_comodo_utente` (
  `id_tempo`              int(11)     NOT NULL AUTO_INCREMENT,
  `id_utente`             int(11)     NOT NULL,
  `comodo`                varchar(50) NOT NULL,
  `tempo_maximo_minutos`  int(11)     NOT NULL,
  PRIMARY KEY (`id_tempo`),
  UNIQUE KEY `uk_tempo_utente_comodo` (`id_utente`, `comodo`),
  KEY `idx_tempo_utente` (`id_utente`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Chaves estrangeiras
-- --------------------------------------------------------

ALTER TABLE `utente`
  ADD CONSTRAINT `fk_utente_utilizador`
    FOREIGN KEY (`id_utilizador`) REFERENCES `utilizador` (`id_utilizador`)
    ON DELETE SET NULL ON UPDATE CASCADE;

ALTER TABLE `sensor`
  ADD CONSTRAINT `fk_sensor_utente`
    FOREIGN KEY (`id_utente`) REFERENCES `utente` (`id_utente`)
    ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `leitura_sensor`
  ADD CONSTRAINT `fk_leitura_sensor`
    FOREIGN KEY (`id_sensor`) REFERENCES `sensor` (`id_sensor`)
    ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `alerta`
  ADD CONSTRAINT `fk_alerta_utente`
    FOREIGN KEY (`id_utente`) REFERENCES `utente` (`id_utente`)
    ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `historico_atividade`
  ADD CONSTRAINT `fk_historico_utente`
    FOREIGN KEY (`id_utente`) REFERENCES `utente` (`id_utente`)
    ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `tempo_comodo_utente`
  ADD CONSTRAINT `fk_tempo_comodo_utente`
    FOREIGN KEY (`id_utente`) REFERENCES `utente` (`id_utente`)
    ON DELETE CASCADE ON UPDATE CASCADE;

COMMIT;
