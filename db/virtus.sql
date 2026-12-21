-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Tempo de geração: 15/12/2026 às 18:41
-- Versão do servidor: 8.0.42
-- Versão do PHP: 8.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `virtus`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `authors`
--

DROP TABLE IF EXISTS `authors`;
CREATE TABLE IF NOT EXISTS `authors` (
  `id_author` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id_author`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `books`
--

DROP TABLE IF EXISTS `books`;
CREATE TABLE IF NOT EXISTS `books` (
  `id_book` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_category` int UNSIGNED DEFAULT NULL,
  `title` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `isbn` varchar(17) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `publisher` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `publication_year` smallint DEFAULT NULL,
  `edition` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `synopsis` text COLLATE utf8mb4_unicode_ci,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_book`),
  UNIQUE KEY `uq_book_isbn` (`isbn`),
  KEY `idx_books_title` (`title`),
  KEY `idx_books_id_category` (`id_category`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `book_authors`
--

DROP TABLE IF EXISTS `book_authors`;
CREATE TABLE IF NOT EXISTS `book_authors` (
  `id_book` int UNSIGNED NOT NULL,
  `id_author` int UNSIGNED NOT NULL,
  PRIMARY KEY (`id_book`,`id_author`),
  KEY `fk_book_author_author` (`id_author`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE IF NOT EXISTS `categories` (
  `id_category` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id_category`),
  UNIQUE KEY `uq_category_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `copies`
--

DROP TABLE IF EXISTS `copies`;
CREATE TABLE IF NOT EXISTS `copies` (
  `id_copy` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_book` int UNSIGNED NOT NULL,
  `accession_code` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `copy_condition` enum('excellent','good','fair','poor') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'good',
  `status` enum('available','on_loan','maintenance','lost') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'available',
  `acquisition_date` date DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_copy`),
  UNIQUE KEY `uq_copy_accession_code` (`accession_code`),
  KEY `idx_copies_id_book` (`id_book`),
  KEY `idx_copies_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `loans`
--

DROP TABLE IF EXISTS `loans`;
CREATE TABLE IF NOT EXISTS `loans` (
  `id_loan` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_user` int UNSIGNED NOT NULL,
  `id_copy` int UNSIGNED NOT NULL,
  `id_registered_by` int UNSIGNED NOT NULL,
  `loan_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `due_date` date NOT NULL,
  `return_date` datetime DEFAULT NULL,
  `renewals` tinyint UNSIGNED NOT NULL DEFAULT '0',
  `notes` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_open_copy` int UNSIGNED GENERATED ALWAYS AS (if((`return_date` is null),`id_copy`,NULL)) STORED,
  PRIMARY KEY (`id_loan`),
  UNIQUE KEY `uq_loan_open_copy` (`id_open_copy`),
  KEY `fk_loan_copy` (`id_copy`),
  KEY `fk_loan_registered_by` (`id_registered_by`),
  KEY `idx_loans_id_user` (`id_user`),
  KEY `idx_loans_due_date` (`due_date`)
) ;

-- --------------------------------------------------------

--
-- Estrutura para tabela `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_user_type` tinyint UNSIGNED NOT NULL,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `photo` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_user_email` (`email`),
  KEY `idx_users_id_user_type` (`id_user_type`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `users`
--

INSERT INTO `users` (`id`, `id_user_type`, `name`, `email`, `password`, `phone`, `active`, `created_at`, `updated_at`, `photo`, `deleted_at`) VALUES
(1, 1, 'Nicolas Pereira', 'nicolaslemes2604@gmail.com', '$2b$12$d.FnJ/34kevfWnvphHR56.50pPoCEAzpH2Pz1ACF/8EaoMIGEAL.2', NULL, 1, '2026-12-13 00:26:03', '2026-12-13 15:59:14', NULL, NULL),
(8, 2, 'Lucas', 'nico@gmail.com', '$2y$10$jwwYBz7LVK5Le6qbgGyRqutP3Qhi5Zau2B7RXVv14Voj5Eefa13H.', '51995253292', 1, '2026-12-13 21:30:07', '2026-12-14 01:01:04', NULL, NULL),
(9, 2, 'Pablo Pereira', 'pablo@gmail.com', '$2y$10$NMAxiAURkuI1dAZKt3VFl.H6NBF2oWFJMEsIzMyCBn.FpZhQoX/kK', NULL, 1, '2026-12-13 22:30:17', '2026-12-13 22:30:17', '', NULL),
(10, 2, 'user', 'nicolas@gmail.com', '$2y$10$19xet/jsvdKvkXaxl5KYNuuHCQGZfBBKNXgS6IgpLixyLqfbRPlPa', NULL, 1, '2026-12-14 20:04:56', '2026-12-14 20:04:56', NULL, NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `user_types`
--

DROP TABLE IF EXISTS `user_types`;
CREATE TABLE IF NOT EXISTS `user_types` (
  `id_user_type` tinyint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` enum('admin','common') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'common',
  `description` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id_user_type`),
  UNIQUE KEY `uq_user_type_name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `user_types`
--

INSERT INTO `user_types` (`id_user_type`, `name`, `description`) VALUES
(1, 'admin', 'Manipula coleções, adiciona usuários'),
(2, 'common', 'Reserva e estende prazo de livros emprestados');

-- --------------------------------------------------------

--
-- Estrutura stand-in para view `vw_open_loans`
-- (Veja abaixo para a visão atual)
--
DROP VIEW IF EXISTS `vw_open_loans`;
CREATE TABLE IF NOT EXISTS `vw_open_loans` (
);

-- --------------------------------------------------------

--
-- Estrutura para view `vw_open_loans`
--
DROP TABLE IF EXISTS `vw_open_loans`;

DROP VIEW IF EXISTS `vw_open_loans`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_open_loans`  AS SELECT `l`.`id_loan` AS `id_loan`, `u`.`name` AS `user_name`, `b`.`title` AS `book_title`, `c`.`accession_code` AS `accession_code`, `l`.`loan_date` AS `loan_date`, `l`.`due_date` AS `due_date`, (`l`.`due_date` < curdate()) AS `is_overdue` FROM (((`loans` `l` join `users` `u` on((`u`.`id_user` = `l`.`id_user`))) join `copies` `c` on((`c`.`id_copy` = `l`.`id_copy`))) join `books` `b` on((`b`.`id_book` = `c`.`id_book`))) WHERE (`l`.`return_date` is null) ;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `books`
--
ALTER TABLE `books`
  ADD CONSTRAINT `fk_book_category` FOREIGN KEY (`id_category`) REFERENCES `categories` (`id_category`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Restrições para tabelas `book_authors`
--
ALTER TABLE `book_authors`
  ADD CONSTRAINT `fk_book_author_author` FOREIGN KEY (`id_author`) REFERENCES `authors` (`id_author`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_book_author_book` FOREIGN KEY (`id_book`) REFERENCES `books` (`id_book`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Restrições para tabelas `copies`
--
ALTER TABLE `copies`
  ADD CONSTRAINT `fk_copy_book` FOREIGN KEY (`id_book`) REFERENCES `books` (`id_book`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Restrições para tabelas `loans`
--
ALTER TABLE `loans`
  ADD CONSTRAINT `fk_loan_copy` FOREIGN KEY (`id_copy`) REFERENCES `copies` (`id_copy`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `fk_loan_registered_by` FOREIGN KEY (`id_registered_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_loan_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Restrições para tabelas `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_user_user_type` FOREIGN KEY (`id_user_type`) REFERENCES `user_types` (`id_user_type`) ON DELETE RESTRICT ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
