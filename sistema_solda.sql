-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 30/11/2026 às 20:53
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `sistema_solda`
--
CREATE DATABASE IF NOT EXISTS `sistema_solda` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `sistema_solda`;

-- --------------------------------------------------------

--
-- Estrutura para tabela `conjuntos`
--

DROP TABLE IF EXISTS `conjuntos`;
CREATE TABLE `conjuntos` (
  `id` int(11) NOT NULL,
  `id_maquina` int(11) NOT NULL,
  `codigo_conjunto` varchar(50) NOT NULL,
  `descricao` varchar(150) NOT NULL,
  `imagem` longtext DEFAULT NULL,
  `quantidade` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `maquinas`
--

DROP TABLE IF EXISTS `maquinas`;
CREATE TABLE `maquinas` (
  `id` int(11) NOT NULL,
  `codigo_maquina` varchar(50) NOT NULL,
  `descricao` varchar(150) NOT NULL,
  `data_cadastro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `parametros_base`
--

DROP TABLE IF EXISTS `parametros_base`;
CREATE TABLE `parametros_base` (
  `id` int(11) NOT NULL,
  `nome_configuracao` varchar(100) NOT NULL,
  `diametro_arame_mm` decimal(4,2) NOT NULL,
  `preco_arame_kg` decimal(10,2) NOT NULL,
  `preco_gas_litro` decimal(10,5) DEFAULT NULL,
  `vaa_m_min` decimal(5,2) NOT NULL,
  `vazao_gas_l_min` decimal(5,2) NOT NULL,
  `eficiencia` decimal(3,2) DEFAULT 0.90,
  `data_atualizacao` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `fator_k` decimal(10,2) DEFAULT 1.15
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `soldas_conjunto`
--

DROP TABLE IF EXISTS `soldas_conjunto`;
CREATE TABLE `soldas_conjunto` (
  `id` int(11) NOT NULL,
  `id_conjunto` int(11) NOT NULL,
  `id_parametro` int(11) NOT NULL,
  `identificacao` varchar(100) NOT NULL,
  `perna_mm` decimal(6,2) NOT NULL,
  `comprimento_mm` decimal(8,2) NOT NULL,
  `quantidade` int(11) DEFAULT 1,
  `tipo_cordao` varchar(20) DEFAULT 'continuo',
  `comprimento_total_mm` decimal(10,2) DEFAULT NULL,
  `l_mm` decimal(10,2) DEFAULT NULL,
  `p_mm` decimal(10,2) DEFAULT NULL,
  `chanfro` varchar(50) DEFAULT 'angulo',
  `diametro_arame_mm` decimal(4,2) DEFAULT NULL,
  `vaa_m_min` decimal(5,2) DEFAULT NULL,
  `vazao_gas_l_min` decimal(5,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `conjuntos`
--
ALTER TABLE `conjuntos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_maquina` (`id_maquina`);

--
-- Índices de tabela `maquinas`
--
ALTER TABLE `maquinas`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `parametros_base`
--
ALTER TABLE `parametros_base`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `soldas_conjunto`
--
ALTER TABLE `soldas_conjunto`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_conjunto` (`id_conjunto`),
  ADD KEY `id_parametro` (`id_parametro`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `conjuntos`
--
ALTER TABLE `conjuntos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `maquinas`
--
ALTER TABLE `maquinas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `parametros_base`
--
ALTER TABLE `parametros_base`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `soldas_conjunto`
--
ALTER TABLE `soldas_conjunto`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `conjuntos`
--
ALTER TABLE `conjuntos`
  ADD CONSTRAINT `conjuntos_ibfk_1` FOREIGN KEY (`id_maquina`) REFERENCES `maquinas` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `soldas_conjunto`
--
ALTER TABLE `soldas_conjunto`
  ADD CONSTRAINT `soldas_conjunto_ibfk_1` FOREIGN KEY (`id_conjunto`) REFERENCES `conjuntos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `soldas_conjunto_ibfk_2` FOREIGN KEY (`id_parametro`) REFERENCES `parametros_base` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
