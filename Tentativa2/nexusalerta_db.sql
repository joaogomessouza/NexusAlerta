-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 14/11/2025 às 02:30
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
-- Banco de dados: `nexusalerta_db`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `nome` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `senha` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `denuncias_criancas`
--

CREATE TABLE `denuncias_criancas` (
  `id` int(11) NOT NULL,
  `descricao` text DEFAULT NULL,
  `local` varchar(100) DEFAULT NULL,
  `data` date DEFAULT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `imagem` varchar(255) DEFAULT NULL,
  `nome_criança` varchar(100) DEFAULT NULL,
  `idade_crianca` int(11) DEFAULT NULL,
  `denunciante` varchar(100) DEFAULT NULL,
  `data_criacao` datetime DEFAULT current_timestamp(),
  `status` varchar(20) NOT NULL DEFAULT 'pendente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `denuncias_criancas`
--

INSERT INTO `denuncias_criancas` (`id`, `descricao`, `local`, `data`, `telefone`, `imagem`, `nome_criança`, `idade_crianca`, `denunciante`, `data_criacao`, `status`) VALUES
(324, 'uniforme preto e roxo escrito joao gomes nas costas e simbolo de um computador atras', 'alvaro', '2008-01-12', '18997814054', 'uploads/69165ae9d7a8a_IMG_20250617_170802.jpg', 'Massene', 21, NULL, '2025-11-13 19:25:45', 'aprovado'),
(326, 'pele escura, cabelo crespo, tem aproximadamente 1,80 de altura.', 'avenida jararaca', '2003-01-18', '18997814054', 'uploads/691667ef21300_IMG-20251106-WA0048.jpeg', 'Alan', 20, NULL, '2025-11-13 20:21:19', 'aprovado');

-- --------------------------------------------------------

--
-- Estrutura para tabela `ligacoes_anonimas`
--

CREATE TABLE `ligacoes_anonimas` (
  `id` int(11) NOT NULL,
  `mensagem` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `moderadores`
--

CREATE TABLE `moderadores` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `added_by_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `moderadores`
--

INSERT INTO `moderadores` (`id`, `nome`, `email`, `senha`, `added_by_id`) VALUES
(1, 'João', 'joaoecris2007@gmail.com', '$2y$10$8Fz1/bJ7Wq7po/YsVgq/luVUNVYIII2S9WeBMC.DSOliZbnVtY/yG', NULL),
(5, 'Gislaine', 'Gislainecosta707@gmail.com', '$2y$10$faztl0TJJfVFly1JVwt8B.RX1EnfF1bp6r3lmXK0Zg0EXtOxYNom2', 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `senha` varchar(255) DEFAULT NULL,
  `verificar_email` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha`, `verificar_email`) VALUES
(36, 'Gomes', 'gomesjaoum@gmail.com', '$2y$10$5NFjp9rbsT7baHWVeVxRN.bOtiOoVHNU/xRNCv1qvbQiFDZ1fk6Ey', 0),
(37, 'Gislaine', 'Gislainecosta707@gmail.com', '$2y$10$cTVKyvn92mrDLJSWxJvh2umEH11JrGe6UcJkgiANifL3zqAblUXVy', 0),
(38, 'jeff', 'jeferson.junior9@etec.sp.gov.br', '$2y$10$9FUvh6PgmMjMF8oAJ63W1OgA9bwu8WIHe4dDM0OhuoIA8K3abeUrq', 0);

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Índices de tabela `denuncias_criancas`
--
ALTER TABLE `denuncias_criancas`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `ligacoes_anonimas`
--
ALTER TABLE `ligacoes_anonimas`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `moderadores`
--
ALTER TABLE `moderadores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `denuncias_criancas`
--
ALTER TABLE `denuncias_criancas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=331;

--
-- AUTO_INCREMENT de tabela `ligacoes_anonimas`
--
ALTER TABLE `ligacoes_anonimas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de tabela `moderadores`
--
ALTER TABLE `moderadores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
