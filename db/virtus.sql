-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Tempo de geração: 21/12/2026 às 16:44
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
-- Estrutura para tabela `books`
--

DROP TABLE IF EXISTS `books`;
CREATE TABLE IF NOT EXISTS `books` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_category` int UNSIGNED DEFAULT NULL,
  `title` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `isbn` varchar(17) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `publisher` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `publication_year` smallint DEFAULT NULL,
  `edition` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `synopsis` text COLLATE utf8mb4_unicode_ci,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_books_title` (`title`),
  KEY `id_category` (`id_category`),
  KEY `id` (`id`,`title`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `books`
--

INSERT INTO `books` (`id`, `id_category`, `title`, `isbn`, `publisher`, `publication_year`, `edition`, `synopsis`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'Dom Casmurro', '978-85-9431-860-2', 'Principis', 2019, '3', 'Dom Casmurro (1899), de Machado de Assis, acompanha as memórias de Bento Santiago — o Bentinho —, um homem velho e isolado no Rio de Janeiro do século XIX que rememora o amor por Capitu e a desconfiança que destruiu sua família.', '2026-12-15 23:06:00', '2026-12-21 16:27:11', NULL),
(3, 1, 'Esaú e Jacó', '978-65-5692-672-8', 'Todavia', 2025, '8', 'Esaú e Jacó (1904) é o penúltimo romance de Machado de Assis e acompanha a rivalidade eterna dos gêmeos Pedro e Paulo em meio à transição do Império para a República no Rio de Janeiro', '2026-12-16 18:11:37', '2026-12-21 16:27:20', NULL),
(4, 1, 'A Hora da Estrela', '978-85-325-0812-6', 'Rocco', 1998, '1', 'A Hora da Estrela (1977), último romance de Clarice Lispector, acompanha Macabéa, uma jovem nordestina pobre e invisível no Rio de Janeiro, narrada por um escritor fictício chamado Rodrigo S.M..', '2026-12-20 10:26:27', '2026-12-21 16:27:23', NULL),
(5, 2, 'Madame Bovary', '978-85-63560-31-5', 'Companhia das Letras', 2011, '1', 'Madame Bovary (1856 em folhetim; 1857 em livro), de Gustave Flaubert, acompanha a desilusão de Emma Bovary, uma jovem leitora de romances que se casa com o médico interiorano Charles Bovary e entra em espiral de adultério, dívidas e ruína na França do século XIX.', '2026-12-20 13:55:33', '2026-12-21 16:27:05', NULL),
(10, 1, 'O Triste Fim de Policarpo Quaresma', '978-8516099763', 'Moderna Literatura', 2015, '5', 'Triste Fim de Policarpo Quaresma, de Lima Barreto (publicado em folhetim em 1911 e em livro em 1915), acompanha a trajetória trágica e irônica de um funcionário público ufanista que tenta \"salvar\" o Brasil por meio de reformas culturais, agrícolas e políticas — e acaba esmagado pela realidade do país.', '2026-12-21 15:51:19', '2026-12-21 15:51:19', NULL);

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `books`
--
ALTER TABLE `books`
  ADD CONSTRAINT `fk_book_category` FOREIGN KEY (`id_category`) REFERENCES `categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
