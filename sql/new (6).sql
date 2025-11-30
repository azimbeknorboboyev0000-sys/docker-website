-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jul 15, 2025 at 04:21 PM
-- Server version: 5.7.29
-- PHP Version: 7.1.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `new`
--

-- --------------------------------------------------------

--
-- Table structure for table `contest`
--

CREATE TABLE `contest` (
  `id` int(255) NOT NULL,
  `nomi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vaqti` time DEFAULT NULL,
  `davomiyligi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `holadi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tugash_vaqtii` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contest`
--

INSERT INTO `contest` (`id`, `nomi`, `vaqti`, `davomiyligi`, `holadi`, `tugash_vaqtii`) VALUES
(1, 'Contest-N1', '00:00:00', '4 soat', 'boshlanmagan', '00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `contest_natijalri`
--

CREATE TABLE `contest_natijalri` (
  `id` int(20) NOT NULL,
  `foydachi ismi` int(11) NOT NULL,
  `rune_time` int(11) NOT NULL,
  `ishlanganlar` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contest_test`
--

CREATE TABLE `contest_test` (
  `id` int(20) NOT NULL,
  `masala_sharti` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `xotira_hajmi` float DEFAULT NULL,
  `ball` float NOT NULL DEFAULT '0',
  `nomi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_masala` int(255) DEFAULT NULL,
  `qabulqilinganlar` int(255) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contest_test`
--

INSERT INTO `contest_test` (`id`, `masala_sharti`, `xotira_hajmi`, `ball`, `nomi`, `id_masala`, `qabulqilinganlar`) VALUES
(1, 'olma', 32, 23, 'olma', 1, 0),
(2, 'sdf', 32, 23, '2 masala\r\n', 1, 0),
(3, 'e1', NULL, 12, '12', 1, 12),
(4, '34234', 12, 12, '232', NULL, 120),
(5, '34234', 12, 12, '232', NULL, 120),
(6, '34234', 12, 12, '232', NULL, 120),
(7, '34234', 12, 12, '232', NULL, 120);

-- --------------------------------------------------------

--
-- Table structure for table `foydalanuvchi_tarixi`
--

CREATE TABLE `foydalanuvchi_tarixi` (
  `id` int(20) NOT NULL,
  `user_id` int(20) NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `send_time` date NOT NULL,
  `holadi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `metod` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `ishlash_vaqti` float DEFAULT NULL,
  `masala_id` int(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `foydalanuvchi_tarixi`
--

INSERT INTO `foydalanuvchi_tarixi` (`id`, `user_id`, `code`, `send_time`, `holadi`, `metod`, `ishlash_vaqti`, `masala_id`) VALUES
(1, 39, '#include <iostream>\r\n\r\nint main()\r\n{\r\n    int a, b, c;\r\n    std::cin >> b >> a;\r\n    c = a + b;\r\n    std::cout << c << std::endl;\r\n\r\n    return 0;\r\n}', '2025-06-16', 'Accepted', 'c++|10.2.0', 16, 13),
(2, 38, 'htfht', '2025-06-16', 'Wrong Answer', 'c++|10.2.0', NULL, 1),
(3, 38, 'sdfgs', '2025-06-16', 'Wrong Answer', 'd|10.2.0', NULL, 13),
(4, 38, 'sdfgs', '2025-06-16', 'Wrong Answer', 'd|10.2.0', NULL, 13),
(5, 39, '#include <iostream>\r\n\r\nint main()\r\n{\r\n    int a, b, c;\r\n    std::cin >> b >> a;\r\n    c = a + b;\r\n    std::cout << c << std::endl;\r\n\r\n    return 0;\r\n}', '2025-06-19', 'Wrong Answer', 'c++|10.2.0', 48, 20),
(6, 39, 'sg\r\n', '2025-06-19', 'Wrong Answer', 'c|10.2.0', NULL, 1),
(7, 39, 'sg\r\n', '2025-06-19', 'Wrong Answer', 'c|10.2.0', NULL, 1),
(8, 39, 'zxc', '2025-06-19', 'Wrong Answer', 'c++|10.2.0', NULL, 1),
(9, 39, 'zxc', '2025-06-19', 'Wrong Answer', 'c++|10.2.0', NULL, 1),
(10, 39, 'zxczxc', '2025-06-19', 'Wrong Answer', 'c++|10.2.0', NULL, 1),
(11, 39, 'zdsdasd', '2025-06-19', 'Wrong Answer', 'c++|10.2.0', NULL, 13),
(12, 39, 'zxczcx', '2025-06-19', 'Wrong Answer', 'c++|10.2.0', NULL, 1),
(13, 39, 'zcxc', '2025-06-19', 'Wrong Answer', 'c++|10.2.0', NULL, 1),
(14, 39, 'zxc', '2025-06-19', 'Wrong Answer', 'c++|10.2.0', NULL, 1),
(15, 39, 'zxc', '2025-06-19', 'Wrong Answer', 'c++|10.2.0', NULL, 1),
(16, 39, 'xzcv', '2025-06-19', 'Wrong Answer', 'c++|10.2.0', NULL, 1),
(17, 39, 'xzcv', '2025-06-19', 'Wrong Answer', 'c++|10.2.0', NULL, 1),
(18, 39, 'zdcz', '2025-06-19', 'Wrong Answer', 'c++|10.2.0', NULL, 1),
(19, 39, 'zdcz', '2025-06-19', 'Wrong Answer', 'c++|10.2.0', NULL, 1),
(20, 39, 'sc', '2025-06-19', 'Wrong Answer', 'c++|10.2.0', NULL, 1),
(21, 39, '#include <iostream>\r\n\r\nint main()\r\n{\r\n    int a, b, c;\r\n    std::cin >> b >> a;\r\n    c = a + b;\r\n    std::cout << c << std::endl;\r\n\r\n    return 0;\r\n}', '2025-06-19', 'Wrong Answer', 'c++|10.2.0', 16, 13),
(22, 39, 'zdSDFsadfasdva', '2025-06-19', 'Wrong Answer', 'c++|10.2.0', NULL, 1),
(23, 39, '#include <iostream>\r\n\r\nint main()\r\n{\r\n    int a, b, c;\r\n    std::cin >> b >> a;\r\n    c = a + b;\r\n    std::cout << c << std::endl;\r\n\r\n    return 0;\r\n}', '2025-06-19', 'Wrong Answer', 'c++|10.2.0', 15, 1),
(24, 39, '#include <iostream>\r\n\r\nint main()\r\n{\r\n    int a, b, c;\r\n    std::cin >> b >> a;\r\n    c = a + b;\r\n    std::cout << c << std::endl;\r\n\r\n    return 0;\r\n}', '2025-06-19', 'Wrong Answer', 'c++|10.2.0', 19, 13),
(25, 39, '#include <iostream>\r\n\r\nint main()\r\n{\r\n    int a, b, c;\r\n    std::cin >> b >> a;\r\n    c = a + b;\r\n    std::cout << c << std::endl;\r\n\r\n    return 0;\r\n}', '2025-06-19', 'Wrong Answer', 'c++|10.2.0', 16, 1),
(26, 39, '#include <iostream>\r\n\r\nint main()\r\n{\r\n    int a, b, c;\r\n    std::cin >> b >> a;\r\n    c = a + b;\r\n    std::cout << c << std::endl;\r\n\r\n    return 0;\r\n}', '2025-06-19', 'Wrong Answer', 'c++|10.2.0', 19, 1),
(27, 39, '#include <iostream>\r\n\r\nint main()\r\n{\r\n    int a, b, c;\r\n    std::cin >> b >> a;\r\n    c = a + b;\r\n    std::cout << c << std::endl;\r\n\r\n    return 0;\r\n}', '2025-06-19', 'Wrong Answer', 'c++|10.2.0', 19, 13),
(28, 39, 'asd', '2025-06-19', 'Wrong Answer', 'c++|10.2.0', NULL, 13),
(29, 39, 'sadf', '2025-06-19', 'Wrong Answer', 'c++|10.2.0', NULL, 13),
(30, 39, 'sad', '2025-06-24', 'Wrong Answer', 'c++|10.2.0', NULL, 1),
(31, 39, 'sad', '2025-06-24', 'Wrong Answer', 'c++|10.2.0', NULL, 1),
(32, 39, 'sdf', '2025-06-24', 'Wrong Answer', 'c++|10.2.0', NULL, 1),
(33, 39, 'fds', '2025-06-24', 'Wrong Answer', 'c++|10.2.0', NULL, 1),
(34, 39, 'sd', '2025-06-24', 'Wrong Answer', 'c++|10.2.0', NULL, 1),
(35, 39, 'sd', '2025-06-24', 'Wrong Answer', 'c++|10.2.0', NULL, 1),
(36, 39, 'sdfg', '2025-06-24', 'Wrong Answer', 'c++|10.2.0', NULL, 1),
(37, 39, 'zx', '2025-06-24', 'Wrong Answer', 'c++|10.2.0', NULL, 1),
(38, 39, 'asd', '2025-06-24', 'Wrong Answer', 'c++|10.2.0', NULL, 1),
(39, 39, 'asdasd', '2025-06-24', 'Wrong Answer', 'c++|10.2.0', NULL, 1),
(40, 39, 'sxx', '2025-06-24', 'Wrong Answer', 'c++|10.2.0', NULL, 1),
(41, 39, 'sxx', '2025-06-24', 'Wrong Answer', 'c++|10.2.0', NULL, 1),
(42, 39, 'sxx', '2025-06-24', 'Wrong Answer', 'c++|10.2.0', NULL, 1),
(43, 39, 'sdfas', '2025-06-24', 'Wrong Answer', 'fortran|10.2.0', NULL, 1),
(44, 39, 'asdf', '2025-07-08', 'Wrong Answer', 'c++|10.2.0', NULL, 13);

-- --------------------------------------------------------

--
-- Table structure for table `foydalanuvchi_tarixi1`
--

CREATE TABLE `foydalanuvchi_tarixi1` (
  `user_id` int(20) NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `send_time` date NOT NULL,
  `holadi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `metod` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `ishlash_vaqti` float DEFAULT NULL,
  `masala_id` int(20) NOT NULL,
  `id` int(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `foydalanuvchi_tarixi1`
--

INSERT INTO `foydalanuvchi_tarixi1` (`user_id`, `code`, `send_time`, `holadi`, `metod`, `ishlash_vaqti`, `masala_id`, `id`) VALUES
(39, 'xz', '2025-06-26', 'Wrong Answer', 'c++|10.2.0', NULL, 1, 1),
(39, 'zxzcxxc', '2025-06-26', 'Wrong Answer', 'c++|10.2.0', NULL, 1, 2),
(39, 'dsaf', '2025-07-03', 'Wrong Answer', 'c++|10.2.0', NULL, 1, 3),
(39, 'we', '2025-07-03', 'Accepted', 'c|10.2.0', NULL, 2, 4),
(39, 'wer', '2025-07-03', 'Accepted', 'c++|10.2.0', NULL, 2, 5),
(39, 'wer', '2025-07-03', 'Accepted', 'd|10.2.0', NULL, 2, 6),
(39, 'wer', '2025-07-03', 'Accepted', 'c++|10.2.0', NULL, 2, 7),
(39, 'zcsdsad', '2025-07-03', 'Wrong Answer', 'c++|10.2.0', NULL, 1, 8),
(39, 'zcsdsad', '2025-07-03', 'Wrong Answer', 'c++|10.2.0', NULL, 1, 9),
(39, 'sdcsd', '2025-07-03', 'Wrong Answer', 'c++|10.2.0', NULL, 1, 10),
(39, 'asdasd', '2025-07-03', 'Wrong Answer', 'd|10.2.0', NULL, 1, 11),
(39, 'sdfsadsfsa', '2025-07-03', 'Wrong Answer', 'c++|10.2.0', NULL, 1, 12),
(39, 'sdfsadsfsa', '2025-07-03', 'Wrong Answer', 'c++|10.2.0', NULL, 1, 13),
(39, 'sdfsasdfasdf', '2025-07-03', 'Wrong Answer', 'c++|10.2.0', NULL, 1, 14),
(39, 'sdc', '2025-07-03', 'Wrong Answer', 'c++|10.2.0', NULL, 1, 15),
(39, 'sadfasdfassssssss\r\nd\r\nd\r\nas\r\nad\r\nfa\r\nsd\r\nfas\r\nd\r\nfa\r\nsd\r\nfa\r\nsdf\r\nas\r\ndf\r\nas\r\ndf\r\nasdfas\r\ndfas\r\nd', '2025-07-03', 'Wrong Answer', 'c++|10.2.0', NULL, 1, 16),
(39, 'фы', '2025-07-15', 'Wrong Answer', 'c++|10.2.0', NULL, 1, 17),
(39, 'илмло', '2025-07-15', 'Wrong Answer', 'c++|10.2.0', NULL, 1, 18),
(39, 'mk', '2025-07-15', 'Wrong Answer', 'd|10.2.0', NULL, 1, 19),
(40, 'zdfgs', '2025-07-15', 'Accepted', 'c++|10.2.0', NULL, 4, 20),
(40, 'asdf', '2025-07-15', 'Wrong Answer', 'c|10.2.0', NULL, 1, 21),
(40, 'adsfa', '2025-07-15', 'Wrong Answer', 'd|10.2.0', NULL, 1, 22),
(40, 'dfgh', '2025-07-15', 'Accepted', 'c++|10.2.0', NULL, 7, 23);

-- --------------------------------------------------------

--
-- Table structure for table `masala`
--

CREATE TABLE `masala` (
  `id` int(255) NOT NULL,
  `nomi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `masala_sharti` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `ball` int(255) DEFAULT NULL,
  `qabulqilinganlar` int(255) DEFAULT NULL,
  `time_limit` int(11) NOT NULL,
  `memorylemit` int(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `masala`
--

INSERT INTO `masala` (`id`, `nomi`, `masala_sharti`, `ball`, `qabulqilinganlar`, `time_limit`, `memorylemit`) VALUES
(1, 'ffffffffff222222', 'fffffffffffffff22222222222222', 12, 1, 2, 1),
(13, 'A+B', 'A+B', 10, 1, 100, 1000),
(14, 'suv', 'asdasdasd', 213, 2, 10, 1024),
(15, 'aa', 'aa', 22, 22, 2, 2),
(16, 'a', 'a', 4, 4, 4, 4),
(17, 'as', 'a', 2, 1, 1, 2),
(18, 'aa', 'sa', 2, 1, 1, 1),
(19, 'ffffffffff222', 'fffffffffffffff', 12, 1, 2, 1),
(20, 'nechta olma ', 'dikonda 20 oldan 10 qoldi ', 200, 2, 3, 12),
(21, 'suv', 'sdf', 223, 2, 3, 2);

-- --------------------------------------------------------

--
-- Table structure for table `masala01`
--

CREATE TABLE `masala01` (
  `nomi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `masala_sharti` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `ball` int(255) DEFAULT NULL,
  `qabulqilinganlar` int(255) DEFAULT NULL,
  `time_limit` int(11) NOT NULL,
  `memorylemit` int(20) NOT NULL,
  `id` int(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `masala01`
--

INSERT INTO `masala01` (`nomi`, `masala_sharti`, `ball`, `qabulqilinganlar`, `time_limit`, `memorylemit`, `id`) VALUES
('raqam', 'raqamlarni urtacha yig\'indisi', 100, 0, 122, 1, 6);

-- --------------------------------------------------------

--
-- Table structure for table `masala_natijalari`
--

CREATE TABLE `masala_natijalari` (
  `id` int(11) NOT NULL,
  `masala_id` int(11) NOT NULL,
  `foydalanuvchi_id` int(11) NOT NULL,
  `natijasi` enum('passed','failed') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `masala_natijalari`
--

INSERT INTO `masala_natijalari` (`id`, `masala_id`, `foydalanuvchi_id`, `natijasi`, `created_at`, `updated_at`) VALUES
(2, 101, 36, 'passed', '2025-06-09 13:50:56', '2025-06-11 16:22:13'),
(3, 13, 36, 'failed', '2025-06-11 12:26:20', '2025-06-11 17:27:12');

-- --------------------------------------------------------

--
-- Table structure for table `natija`
--

CREATE TABLE `natija` (
  `id` int(255) NOT NULL,
  `foydalanuvchi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `joyi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `qabulqilingan` int(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `natija`
--

INSERT INTO `natija` (`id`, `foydalanuvchi`, `joyi`, `qabulqilingan`) VALUES
(1, 'fdhgdfghdf', 'ghdfghdhdfh', 456456),
(2, '4y4y4y', '45yhhhrt', 4554545),
(3, 'fdhgdfghdf', 'ghdfghdhdfh', 456456),
(4, '4y4y4y', '45yhhhrt', 4554545);

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `title` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `user_id`, `title`, `content`, `created_at`) VALUES
(1, 12, 'aaaaaaaaaaaaaaaa', 'aaaaaaaaaaaa', '2025-05-27 16:07:23'),
(5, 13, 'AAA', 'AAA', '2025-06-17 18:38:45'),
(7, 12, 'hgj', 'ghjf', '2025-06-17 18:39:16'),
(8, 12, 'sdfgs', 'dfgs', '2025-06-19 10:32:25');

-- --------------------------------------------------------

--
-- Table structure for table `problem_tests`
--

CREATE TABLE `problem_tests` (
  `id` int(11) NOT NULL,
  `problem_id` int(11) NOT NULL,
  `input` text COLLATE utf8mb4_unicode_ci,
  `output` text COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `problem_tests`
--

INSERT INTO `problem_tests` (`id`, `problem_id`, `input`, `output`) VALUES
(1, 1, '2 3\r\n', '5'),
(2, 101, '11 11', '22\r\n'),
(3, 1, 'sadfdsa', 'sadfasdf'),
(4, 0, 'asdfas', 'sdfasdf'),
(5, 0, 'fasdf', 'asdfas'),
(6, 10, 'asd', 'asdSD'),
(7, 12, 'saloms', 'salom'),
(8, 12, 'ASDsdfsaa', 'ASDsdfasdf'),
(9, 6, 'Dzxc', 'XCVZ'),
(10, 12, 'salom', 'salom'),
(11, 13, '10 10', '20\r\n'),
(12, 13, '0 0', '0'),
(13, 13, '0 0', '0'),
(14, 0, '3 4', '7'),
(15, 0, '32 43', '23'),
(16, 13, '12 12', '24'),
(17, 13, '12 1', '13'),
(18, 13, '44 55', '99'),
(19, 13, '777 222', '999'),
(20, 13, '12 12', '24'),
(21, 0, 'seds', 'we'),
(22, 0, 'rew', 'ewr'),
(23, 1, '12 0', '12'),
(24, 1, '2 2', '4'),
(25, 1, '2 2', '4'),
(26, 0, '23 0', '23'),
(27, 0, '23 0', '23'),
(28, 0, '23 0', '23'),
(29, 0, '11 11', '22'),
(30, 1, '11', '1'),
(31, 0, '111', '222'),
(32, 1, 'as', 'dsad'),
(33, 13, '2 3', '5'),
(34, 0, '4 3', '7'),
(35, 0, '4 3', '7'),
(36, 13, '12 1', '13 '),
(37, 0, 'ds', 'ds'),
(38, 0, 'ds', 'ds'),
(39, 13, 'a1', 'a1'),
(40, 13, 'a1', '1a'),
(41, 13, '1a', '1'),
(42, 0, '10 230', '240'),
(43, 0, '10', '32'),
(44, 20, 'qweawer asdf', 'sdf'),
(45, 21, 'sadasf asd', 'asdf');

-- --------------------------------------------------------

--
-- Table structure for table `problem_tests01`
--

CREATE TABLE `problem_tests01` (
  `problem_id` int(11) NOT NULL,
  `input` text COLLATE utf8mb4_unicode_ci,
  `output` text COLLATE utf8mb4_unicode_ci,
  `id` int(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `problem_tests01`
--

INSERT INTO `problem_tests01` (`problem_id`, `input`, `output`, `id`) VALUES
(13, '3 1', '2', 1),
(13, '3 1', '2', 2),
(5, 'aa', 'aaa', 3),
(5, 'aaaaa', 'ssss', 4);

-- --------------------------------------------------------

--
-- Table structure for table `problem_tests1`
--

CREATE TABLE `problem_tests1` (
  `id` int(11) NOT NULL,
  `problem_id` int(11) NOT NULL,
  `input` text COLLATE utf8mb4_unicode_ci,
  `output` text COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `read_message`
--

CREATE TABLE `read_message` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `register_save`
--

CREATE TABLE `register_save` (
  `id` int(20) NOT NULL,
  `user_id` int(20) NOT NULL,
  `code` int(20) NOT NULL,
  `send_time` date DEFAULT NULL,
  `comfirm_time` date DEFAULT NULL,
  `method` text COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `register_save`
--

INSERT INTO `register_save` (`id`, `user_id`, `code`, `send_time`, `comfirm_time`, `method`) VALUES
(1, 1, 24941, NULL, NULL, 'mathod');

-- --------------------------------------------------------

--
-- Table structure for table `statistika`
--

CREATE TABLE `statistika` (
  `id` int(255) NOT NULL,
  `vaqt` date NOT NULL,
  `foydalanuvchi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `masala` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `til` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `holati` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `statistika`
--

INSERT INTO `statistika` (`id`, `vaqt`, `foydalanuvchi`, `masala`, `til`, `holati`) VALUES
(1, '2025-05-08', 'asdfasdfas', 'dfasdfasdf', 'asfsdfasdfas', 'dsfaf'),
(2, '2025-05-08', 'asdfasdfas', 'dfasdfasdf', 'asfsdfasdfas', 'dsfaf');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `login` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `parol` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rol` varchar(45) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `login`, `parol`, `rol`) VALUES
(1, 'azim', 'c4ca4238a0b923820dcc509a6f75849b', 'admin'),
(2, 'azimbek', '92d9cee5651af1cd5bc3f72d3de32b26', 'user'),
(3, 'jalol', '92d9cee5651af1cd5bc3f72d3de32b26', 'user'),
(4, 'azim22', '92d9cee5651af1cd5bc3f72d3de32b26', 'user'),
(5, 'dewdewd', '92d9cee5651af1cd5bc3f72d3de32b26', 'user'),
(8, 'azim2', '92d9cee5651af1cd5bc3f72d3de32b26', 'user'),
(9, 'asss', '92d9cee5651af1cd5bc3f72d3de32b26', 'user'),
(11, 'islom', '92d9cee5651af1cd5bc3f72d3de32b26', 'user'),
(12, 'a1', '92d9cee5651af1cd5bc3f72d3de32b26', 'user'),
(13, 'q1', '92d9cee5651af1cd5bc3f72d3de32b26', 'user'),
(14, 'dsad', '92d9cee5651af1cd5bc3f72d3de32b26', 'user'),
(15, 'safasdf', '92d9cee5651af1cd5bc3f72d3de32b26', 'user'),
(16, 'safasdfsdfg', '92d9cee5651af1cd5bc3f72d3de32b26', 'user'),
(17, 'dsaf', '92d9cee5651af1cd5bc3f72d3de32b26', 'user'),
(18, 'asfas', '92d9cee5651af1cd5bc3f72d3de32b26', 'user'),
(19, 'gdh', '92d9cee5651af1cd5bc3f72d3de32b26', 'user'),
(20, 'kjygjk', '92d9cee5651af1cd5bc3f72d3de32b26', 'user'),
(21, 'a1tdhr', '92d9cee5651af1cd5bc3f72d3de32b26', 'user'),
(22, '424324', '92d9cee5651af1cd5bc3f72d3de32b26', 'user'),
(23, 'fdgsg', '92d9cee5651af1cd5bc3f72d3de32b26', 'user'),
(24, '1234567', '92d9cee5651af1cd5bc3f72d3de32b26', 'user'),
(25, 'Rayhona', '92d9cee5651af1cd5bc3f72d3de32b26', 'user'),
(26, 'davlat ', '92d9cee5651af1cd5bc3f72d3de32b26', 'user'),
(27, 'zxcvbnm', '92d9cee5651af1cd5bc3f72d3de32b26', 'user'),
(28, 'opp', '92d9cee5651af1cd5bc3f72d3de32b26', 'user'),
(29, 'uuu', '92d9cee5651af1cd5bc3f72d3de32b26', 'user'),
(30, 'kkk', 'c4ca4238a0b923820dcc509a6f75849b', 'user'),
(31, '111', 'c20ad4d76fe97759aa27a0c99bff6710', 'user'),
(32, '999', 'df780a97b7d6a8f779f14728bccd3c4c', 'user'),
(33, '12345678', '6512bd43d9caa6e02c990b0a82652dca', 'user'),
(34, 'aaaaaa', '6512bd43d9caa6e02c990b0a82652dca', 'user'),
(35, 'bbb', 'c4ca4238a0b923820dcc509a6f75849b', 'user'),
(36, 'asdfgh', 'a152e841783914146e4bcd4f39100686', 'admin'),
(37, 'asdfghjkl', 'c44a471bd78cc6c2fea32b9fe028d30a', 'admin'),
(38, 'ass', 'af15d5fdacd5fdfea300e88a8e253e82', 'user'),
(39, 'qqq1kjhzxbkhbsxkjh', '640b25e48f3cd93daaa992a36051e16d', 'user'),
(40, 'hdfghdfgh', '7228dfac2d7890fabddfc3350eb4619a', 'user');

-- --------------------------------------------------------

--
-- Table structure for table `user_problem_stats`
--

CREATE TABLE `user_problem_stats` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `problem_id` int(11) NOT NULL,
  `attempts` int(11) DEFAULT '0',
  `last_status` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_submitted_at` datetime DEFAULT NULL,
  `run_time` float DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_problem_stats`
--

INSERT INTO `user_problem_stats` (`id`, `user_id`, `problem_id`, `attempts`, `last_status`, `last_submitted_at`, `run_time`) VALUES
(1, 36, 13, 44, 'Wrong Answer', '2025-06-11 19:23:37', NULL),
(2, 36, 12, 2, 'failed', '2025-06-11 17:52:06', 19),
(3, 36, 10, 8, 'failed', '2025-06-11 18:27:00', 15),
(4, 36, 5, 4, 'passed', '2025-06-11 19:16:25', NULL),
(5, 36, 1, 32, 'Wrong Answer', '2025-06-13 16:35:19', NULL),
(6, 36, 101, 13, 'Wrong Answer', '2025-06-13 16:54:29', 0),
(7, 37, 101, 7, 'Accepted', '2025-06-13 17:04:37', NULL),
(8, 38, 101, 2, 'Accepted', '2025-06-13 17:11:25', NULL),
(9, 38, 13, 32, 'Wrong Answer', '2025-06-16 19:54:48', NULL),
(10, 38, 2, 1, 'Accepted', '2025-06-13 17:24:15', NULL),
(11, 38, 1, 21, 'Wrong Answer', '2025-06-16 19:50:58', NULL),
(12, 39, 13, 20, 'Wrong Answer', '2025-07-08 13:11:46', NULL),
(13, 39, 1, 37, 'Wrong Answer', '2025-06-24 17:19:44', NULL),
(14, 39, 20, 1, 'Wrong Answer', '2025-06-19 15:29:01', 48);

-- --------------------------------------------------------

--
-- Table structure for table `user_problem_stats1`
--

CREATE TABLE `user_problem_stats1` (
  `user_id` int(11) NOT NULL,
  `problem_id` int(11) NOT NULL,
  `attempts` int(11) DEFAULT '0',
  `last_status` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_submitted_at` datetime DEFAULT NULL,
  `run_time` float DEFAULT NULL,
  `id` int(255) NOT NULL,
  `code` text COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_problem_stats1`
--

INSERT INTO `user_problem_stats1` (`user_id`, `problem_id`, `attempts`, `last_status`, `last_submitted_at`, `run_time`, `id`, `code`) VALUES
(39, 1, 9, 'Wrong Answer', '2025-07-15 17:16:53', NULL, 1, 'mk'),
(39, 2, 4, 'Accepted', '2025-07-03 16:13:06', NULL, 2, ''),
(40, 4, 1, 'Accepted', '2025-07-15 17:33:34', NULL, 3, 'zdfgs'),
(40, 1, 2, 'Wrong Answer', '2025-07-15 17:34:25', NULL, 4, 'adsfa'),
(40, 7, 1, 'Accepted', '2025-07-15 17:35:01', NULL, 5, 'dfgh');

-- --------------------------------------------------------

--
-- Table structure for table `user_problem_stats_masala_uchun`
--

CREATE TABLE `user_problem_stats_masala_uchun` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `problem_id` int(11) NOT NULL,
  `status` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `run_time` float DEFAULT NULL,
  `submitted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_problem_stats_masala_uchun`
--

INSERT INTO `user_problem_stats_masala_uchun` (`id`, `user_id`, `problem_id`, `status`, `run_time`, `submitted_at`) VALUES
(80, 38, 13, 'Accepted', NULL, '2025-06-13 17:17:01'),
(81, 38, 13, 'Accepted', NULL, '2025-06-13 17:18:01'),
(82, 38, 13, 'Accepted', NULL, '2025-06-13 17:21:59'),
(83, 38, 2, 'Accepted', NULL, '2025-06-13 17:24:15'),
(84, 38, 13, 'Accepted', NULL, '2025-06-13 17:27:41'),
(85, 38, 13, 'Accepted', NULL, '2025-06-13 17:28:09'),
(86, 38, 13, 'Accepted', NULL, '2025-06-13 17:29:16'),
(87, 38, 13, 'Accepted', NULL, '2025-06-13 17:29:32'),
(88, 38, 13, 'Accepted', NULL, '2025-06-13 17:30:04'),
(89, 38, 13, 'Accepted', NULL, '2025-06-13 17:31:32'),
(90, 38, 13, 'Accepted', NULL, '2025-06-13 17:32:19'),
(91, 38, 13, 'Wrong Answer', NULL, '2025-06-13 17:37:36'),
(92, 38, 13, 'Accepted', NULL, '2025-06-13 17:46:52'),
(93, 38, 13, 'Accepted', NULL, '2025-06-13 17:51:41'),
(94, 38, 13, 'Accepted', NULL, '2025-06-13 18:04:25'),
(95, 38, 13, 'Accepted', NULL, '2025-06-13 18:16:56'),
(96, 38, 13, 'Accepted', NULL, '2025-06-13 18:17:34'),
(97, 38, 13, 'Accepted', NULL, '2025-06-13 18:17:56'),
(98, 38, 13, 'Accepted', NULL, '2025-06-13 18:23:33'),
(99, 38, 13, 'Accepted', NULL, '2025-06-13 18:24:22'),
(100, 38, 13, 'Accepted', NULL, '2025-06-13 18:25:21'),
(101, 38, 13, 'Accepted', NULL, '2025-06-13 18:25:28'),
(102, 38, 13, 'Accepted', NULL, '2025-06-13 18:28:04'),
(103, 38, 1, 'Wrong Answer', NULL, '2025-06-13 18:28:38'),
(104, 38, 1, 'Wrong Answer', NULL, '2025-06-13 18:29:09'),
(105, 38, 1, 'Wrong Answer', NULL, '2025-06-13 18:29:23'),
(106, 38, 1, 'Wrong Answer', NULL, '2025-06-13 18:29:32'),
(107, 38, 1, 'Wrong Answer', NULL, '2025-06-13 18:29:46'),
(108, 38, 1, 'Wrong Answer', NULL, '2025-06-13 18:29:56'),
(109, 38, 1, 'Wrong Answer', NULL, '2025-06-13 18:30:06'),
(110, 38, 1, 'Wrong Answer', NULL, '2025-06-13 18:30:33'),
(111, 38, 1, 'Wrong Answer', NULL, '2025-06-13 18:31:13'),
(112, 38, 1, 'Wrong Answer', NULL, '2025-06-13 18:34:42'),
(113, 38, 1, 'Wrong Answer', NULL, '2025-06-13 18:34:55'),
(114, 38, 1, 'Wrong Answer', NULL, '2025-06-13 18:37:48'),
(115, 38, 1, 'Wrong Answer', NULL, '2025-06-13 18:38:15'),
(116, 38, 1, 'Wrong Answer', NULL, '2025-06-13 18:38:44'),
(117, 38, 1, 'Wrong Answer', NULL, '2025-06-13 18:39:36'),
(118, 38, 13, 'Accepted', NULL, '2025-06-13 18:39:52'),
(119, 38, 13, 'Accepted', NULL, '2025-06-13 18:40:24'),
(120, 38, 13, 'Accepted', NULL, '2025-06-13 18:40:38'),
(121, 38, 1, 'Wrong Answer', NULL, '2025-06-13 18:43:22'),
(122, 38, 1, 'Wrong Answer', NULL, '2025-06-13 18:43:53'),
(123, 38, 1, 'Wrong Answer', NULL, '2025-06-13 18:46:02'),
(124, 38, 1, 'Wrong Answer', NULL, '2025-06-13 18:51:29'),
(125, 38, 1, 'Wrong Answer', NULL, '2025-06-13 18:53:57'),
(126, 38, 13, 'Accepted', NULL, '2025-06-13 19:26:29'),
(127, 38, 13, 'Wrong Answer', NULL, '2025-06-13 19:26:58'),
(128, 38, 13, 'Wrong Answer', NULL, '2025-06-13 19:30:27'),
(129, 39, 13, 'Wrong Answer', NULL, '2025-06-16 15:43:39'),
(130, 39, 13, 'Wrong Answer', NULL, '2025-06-16 15:43:50'),
(131, 39, 13, 'Wrong Answer', NULL, '2025-06-16 15:44:35'),
(132, 39, 13, 'Wrong Answer', NULL, '2025-06-16 15:45:12'),
(133, 39, 13, 'Wrong Answer', NULL, '2025-06-16 15:46:27'),
(134, 39, 13, 'Wrong Answer', NULL, '2025-06-16 15:48:21'),
(135, 39, 13, 'Wrong Answer', NULL, '2025-06-16 15:50:59'),
(136, 39, 13, 'Wrong Answer', NULL, '2025-06-16 15:51:52'),
(137, 39, 13, 'Accepted', NULL, '2025-06-16 15:53:17'),
(138, 39, 13, 'Accepted', NULL, '2025-06-16 15:54:45'),
(139, 39, 1, 'Wrong Answer', NULL, '2025-06-16 16:27:04'),
(140, 39, 1, 'Wrong Answer', NULL, '2025-06-16 16:27:55'),
(141, 39, 1, 'Wrong Answer', NULL, '2025-06-16 16:28:01'),
(142, 39, 1, 'Wrong Answer', NULL, '2025-06-16 16:28:22'),
(143, 39, 1, 'Wrong Answer', NULL, '2025-06-16 16:28:40'),
(144, 39, 1, 'Wrong Answer', NULL, '2025-06-16 16:41:38'),
(145, 39, 1, 'Wrong Answer', NULL, '2025-06-16 16:41:59'),
(146, 39, 1, 'Wrong Answer', NULL, '2025-06-16 16:43:39'),
(147, 39, 13, 'Accepted', NULL, '2025-06-16 16:44:09'),
(148, 39, 13, 'Accepted', 18, '2025-06-16 16:47:17'),
(149, 39, 13, 'Accepted', 16, '2025-06-16 16:48:12'),
(150, 38, 1, 'Wrong Answer', NULL, '2025-06-16 19:50:58'),
(151, 38, 13, 'Wrong Answer', NULL, '2025-06-16 19:54:39'),
(152, 38, 13, 'Wrong Answer', NULL, '2025-06-16 19:54:48'),
(153, 39, 20, 'Wrong Answer', 48, '2025-06-19 15:29:01'),
(154, 39, 1, 'Wrong Answer', NULL, '2025-06-19 17:47:27'),
(155, 39, 1, 'Wrong Answer', NULL, '2025-06-19 17:48:00'),
(156, 39, 1, 'Wrong Answer', NULL, '2025-06-19 17:48:09'),
(157, 39, 1, 'Wrong Answer', NULL, '2025-06-19 17:48:25'),
(158, 39, 1, 'Wrong Answer', NULL, '2025-06-19 17:48:31'),
(159, 39, 13, 'Wrong Answer', NULL, '2025-06-19 17:48:50'),
(160, 39, 1, 'Wrong Answer', NULL, '2025-06-19 17:49:01'),
(161, 39, 1, 'Wrong Answer', NULL, '2025-06-19 17:49:11'),
(162, 39, 1, 'Wrong Answer', NULL, '2025-06-19 17:49:19'),
(163, 39, 1, 'Wrong Answer', NULL, '2025-06-19 17:49:25'),
(164, 39, 1, 'Wrong Answer', NULL, '2025-06-19 17:49:30'),
(165, 39, 1, 'Wrong Answer', NULL, '2025-06-19 17:49:41'),
(166, 39, 1, 'Wrong Answer', NULL, '2025-06-19 17:49:46'),
(167, 39, 1, 'Wrong Answer', NULL, '2025-06-19 17:49:53'),
(168, 39, 1, 'Wrong Answer', NULL, '2025-06-19 17:49:58'),
(169, 39, 13, 'Wrong Answer', 16, '2025-06-19 17:50:37'),
(170, 39, 1, 'Wrong Answer', NULL, '2025-06-19 17:51:06'),
(171, 39, 1, 'Wrong Answer', 15, '2025-06-19 17:51:16'),
(172, 39, 13, 'Wrong Answer', 19, '2025-06-19 17:51:43'),
(173, 39, 1, 'Wrong Answer', 16, '2025-06-19 17:52:34'),
(174, 39, 1, 'Wrong Answer', 19, '2025-06-19 17:53:16'),
(175, 39, 13, 'Wrong Answer', 19, '2025-06-19 17:53:46'),
(176, 39, 13, 'Wrong Answer', NULL, '2025-06-19 18:03:57'),
(177, 39, 13, 'Wrong Answer', NULL, '2025-06-19 18:13:36'),
(178, 39, 1, 'Wrong Answer', NULL, '2025-06-24 16:19:40'),
(179, 39, 1, 'Wrong Answer', NULL, '2025-06-24 16:20:17'),
(180, 39, 1, 'Wrong Answer', NULL, '2025-06-24 16:21:45'),
(181, 39, 1, 'Wrong Answer', NULL, '2025-06-24 16:22:17'),
(182, 39, 1, 'Wrong Answer', NULL, '2025-06-24 16:22:38'),
(183, 39, 1, 'Wrong Answer', NULL, '2025-06-24 16:22:47'),
(184, 39, 1, 'Wrong Answer', NULL, '2025-06-24 16:22:51'),
(185, 39, 1, 'Wrong Answer', NULL, '2025-06-24 16:32:31'),
(186, 39, 1, 'Wrong Answer', NULL, '2025-06-24 17:10:33'),
(187, 39, 1, 'Wrong Answer', NULL, '2025-06-24 17:10:43'),
(188, 39, 1, 'Wrong Answer', NULL, '2025-06-24 17:19:44'),
(189, 39, 1, 'Wrong Answer', NULL, '2025-06-24 17:29:45'),
(190, 39, 13, 'Wrong Answer', NULL, '2025-07-08 13:11:46');

-- --------------------------------------------------------

--
-- Table structure for table `user_problem_stats_masala_uchun1`
--

CREATE TABLE `user_problem_stats_masala_uchun1` (
  `user_id` int(11) NOT NULL,
  `problem_id` int(11) NOT NULL,
  `status` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `run_time` float DEFAULT NULL,
  `submitted_at` datetime DEFAULT NULL,
  `id` int(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_problem_stats_masala_uchun1`
--

INSERT INTO `user_problem_stats_masala_uchun1` (`user_id`, `problem_id`, `status`, `run_time`, `submitted_at`, `id`) VALUES
(39, 1, 'Wrong Answer', NULL, '2025-06-26 18:03:20', 1),
(39, 1, 'Wrong Answer', NULL, '2025-06-26 18:03:34', 2),
(39, 1, 'Wrong Answer', NULL, '2025-07-03 16:11:36', 3),
(39, 2, 'Accepted', NULL, '2025-07-03 16:12:01', 4),
(39, 2, 'Accepted', NULL, '2025-07-03 16:12:16', 5),
(39, 2, 'Accepted', NULL, '2025-07-03 16:12:32', 6),
(39, 2, 'Accepted', NULL, '2025-07-03 16:13:06', 7),
(39, 1, 'Wrong Answer', NULL, '2025-07-03 16:40:52', 8),
(39, 1, 'Wrong Answer', NULL, '2025-07-03 16:41:33', 9),
(39, 1, 'Wrong Answer', NULL, '2025-07-03 16:42:52', 10),
(39, 1, 'Wrong Answer', NULL, '2025-07-03 16:43:07', 11),
(39, 1, 'Wrong Answer', NULL, '2025-07-03 16:45:32', 12),
(39, 1, 'Wrong Answer', NULL, '2025-07-03 16:45:52', 13),
(39, 1, 'Wrong Answer', NULL, '2025-07-03 16:46:01', 14),
(39, 1, 'Wrong Answer', NULL, '2025-07-03 16:54:57', 15),
(39, 1, 'Wrong Answer', NULL, '2025-07-03 17:49:44', 16),
(39, 1, 'Wrong Answer', NULL, '2025-07-03 17:50:11', 17),
(39, 1, 'Wrong Answer', NULL, '2025-07-15 17:13:47', 18),
(39, 1, 'Wrong Answer', NULL, '2025-07-15 17:14:10', 19),
(39, 1, 'Wrong Answer', NULL, '2025-07-15 17:16:53', 20),
(40, 4, 'Accepted', NULL, '2025-07-15 17:33:34', 21),
(40, 1, 'Wrong Answer', NULL, '2025-07-15 17:33:48', 22),
(40, 1, 'Wrong Answer', NULL, '2025-07-15 17:34:25', 23),
(40, 7, 'Accepted', NULL, '2025-07-15 17:35:01', 24);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contest`
--
ALTER TABLE `contest`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contest_natijalri`
--
ALTER TABLE `contest_natijalri`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contest_test`
--
ALTER TABLE `contest_test`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `foydalanuvchi_tarixi`
--
ALTER TABLE `foydalanuvchi_tarixi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `foydalanuvchi_tarixi1`
--
ALTER TABLE `foydalanuvchi_tarixi1`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `masala`
--
ALTER TABLE `masala`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `masala01`
--
ALTER TABLE `masala01`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `masala_natijalari`
--
ALTER TABLE `masala_natijalari`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `natija`
--
ALTER TABLE `natija`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `problem_tests`
--
ALTER TABLE `problem_tests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `problem_tests01`
--
ALTER TABLE `problem_tests01`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `read_message`
--
ALTER TABLE `read_message`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `register_save`
--
ALTER TABLE `register_save`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `statistika`
--
ALTER TABLE `statistika`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `login` (`login`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `user_problem_stats`
--
ALTER TABLE `user_problem_stats`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_problem_unique` (`user_id`,`problem_id`);

--
-- Indexes for table `user_problem_stats1`
--
ALTER TABLE `user_problem_stats1`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_problem_stats_masala_uchun`
--
ALTER TABLE `user_problem_stats_masala_uchun`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_problem_stats_masala_uchun1`
--
ALTER TABLE `user_problem_stats_masala_uchun1`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contest`
--
ALTER TABLE `contest`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `contest_natijalri`
--
ALTER TABLE `contest_natijalri`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contest_test`
--
ALTER TABLE `contest_test`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `foydalanuvchi_tarixi`
--
ALTER TABLE `foydalanuvchi_tarixi`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `foydalanuvchi_tarixi1`
--
ALTER TABLE `foydalanuvchi_tarixi1`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `masala`
--
ALTER TABLE `masala`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `masala01`
--
ALTER TABLE `masala01`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `masala_natijalari`
--
ALTER TABLE `masala_natijalari`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `natija`
--
ALTER TABLE `natija`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `problem_tests`
--
ALTER TABLE `problem_tests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `problem_tests01`
--
ALTER TABLE `problem_tests01`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `read_message`
--
ALTER TABLE `read_message`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `register_save`
--
ALTER TABLE `register_save`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `statistika`
--
ALTER TABLE `statistika`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `user_problem_stats`
--
ALTER TABLE `user_problem_stats`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `user_problem_stats1`
--
ALTER TABLE `user_problem_stats1`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `user_problem_stats_masala_uchun`
--
ALTER TABLE `user_problem_stats_masala_uchun`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=191;

--
-- AUTO_INCREMENT for table `user_problem_stats_masala_uchun1`
--
ALTER TABLE `user_problem_stats_masala_uchun1`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
