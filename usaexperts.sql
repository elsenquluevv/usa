-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: fulliton.ams1-mysql-shared-1a.dreamhost.com
-- Generation Time: Jul 31, 2026 at 11:25 AM
-- Server version: 8.0.37-0ubuntu0.24.04.1
-- PHP Version: 8.5.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `usaexperts`
--

-- --------------------------------------------------------

--
-- Table structure for table `blog_posts`
--

CREATE TABLE `blog_posts` (
  `id` int UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pdf_file` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `excerpt` text COLLATE utf8mb4_unicode_ci,
  `content` longtext COLLATE utf8mb4_unicode_ci,
  `category` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `publish_date` datetime DEFAULT NULL,
  `read_time` int UNSIGNED DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `certificates`
--

CREATE TABLE `certificates` (
  `id` int UNSIGNED NOT NULL,
  `certificate_id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `student_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `course_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `issue_date` date NOT NULL,
  `status` enum('active','inactive','revoked') COLLATE utf8mb4_unicode_ci DEFAULT 'active',
  `country` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `instructor` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `idcard` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `certificates`
--

INSERT INTO `certificates` (`id`, `certificate_id`, `student_name`, `course_name`, `issue_date`, `status`, `country`, `instructor`, `file_path`, `idcard`, `created_at`) VALUES
(1, 'USA-69', 'Elsen Quluyev', 'NETMERGE GROUP', '2026-04-17', 'active', 'Azerbaijan', 'Nihat Tagatzada', '1772190752_Ekran Görüntüsü (434).png', NULL, '2026-02-27 11:12:32'),
(2, 'IEATM2026047904', 'Durna Huseynli', 'CERTIFIED PROFESSIONAL IN TRAINING MANAGEMENT', '2026-04-02', 'active', 'Azerbaijan', 'Nihat Tagatzada', NULL, NULL, '2026-04-03 20:14:45'),
(3, 'IEATM2026309641', 'Lale Ismayilova', 'CERTIFIED PROFESSIONAL IN TRAINING MANAGEMENT', '2026-04-02', 'active', 'Azerbaijan', 'Lalə İsmayılzadə', NULL, NULL, '2026-04-03 20:30:44'),
(4, 'IEATM2026894032', 'Khatira Jafarova', 'CERTIFIED PROFESSIONAL IN TRAINING MANAGEMENT', '2026-04-02', 'active', 'Azerbaijan', 'Nihat Taqətzadə', NULL, NULL, '2026-04-03 20:36:33'),
(5, 'UEA2121511', 'FATIMA AFANDI', 'Human Resources Management', '2029-08-08', 'active', 'Azerbaijan', '', '1784931130_cert_E241F77A-B42A-4794-AB2A-CBAF8C787E5E_L0_001-18.07.2026 11_12_15 (1)-monochrome.png', NULL, '2026-07-24 22:12:10'),
(6, 'UEA4839201', 'Aynur Alakbarova', 'Human Resources Management', '2026-08-08', 'active', 'Azerbaijan', '', '1785275673_cert_grayscale-image.png', NULL, '2026-07-28 21:54:33'),
(7, 'UEA7158043', 'MAMMADOVA AYSHAN', 'Human Resources Management', '2026-08-08', 'active', 'Azerbaijan', '', '1785276229_cert_grayscale-image (1).png', NULL, '2026-07-28 22:03:49'),
(8, 'UEA2916378', 'FUAD ALASGAROV', 'Human Resources Management', '2026-08-08', 'active', 'Azerbaijan', '', '1785276596_cert_grayscale-image (2).png', NULL, '2026-07-28 22:09:56'),
(9, 'UEA8641952', 'BABAYEVA KHALIDA', 'Human Resources Management', '2026-08-08', 'active', 'Azerbaijan', '', '1785276928_cert_grayscale-image (3).png', NULL, '2026-07-28 22:15:28'),
(10, 'UEA5073189', 'NARMIN ORUCLU', 'Human Resources Management', '2026-08-08', 'active', 'Azerbaijan', '', '1785277414_cert_grayscale-image (4).png', NULL, '2026-07-28 22:23:34'),
(11, 'UEA1329467', 'MANSURA ABBASOVA', 'Human Resources Management', '2026-08-08', 'active', 'Azerbaijan', '', '1785277705_cert_grayscale-image (5).png', NULL, '2026-07-28 22:28:25'),
(12, 'UEA9782405', 'SEVINJ KAZIMOVA', 'Human Resources Management', '2026-08-08', 'active', 'Azerbaijan', '', '1785278004_cert_grayscale-image (6).png', NULL, '2026-07-28 22:33:24'),
(13, 'UEA6548713', 'SAMRA TAGHIYEVA', 'Human Resources Management', '2026-08-08', 'active', 'Azerbaijan', '', '1785278252_cert_grayscale-image (7).png', NULL, '2026-07-28 22:37:32'),
(14, 'UEA3205891', 'AYDIN GARIBOV', 'Human Resources Management', '2026-08-08', 'active', 'Azerbaijan', '', '1785278483_cert_grayscale-image (8).png', NULL, '2026-07-28 22:41:23'),
(15, 'UEA8471630', 'AYNUR ALIYEVA', 'Human Resources Management', '2026-08-08', 'active', 'Azerbaijan', '', '1785279541_cert_grayscale-image (9).png', NULL, '2026-07-28 22:59:01'),
(16, 'UEA5962748', 'BAKIROV ZIYA', 'Human Resources Management', '2026-08-08', 'active', 'Azerbaijan', '', '1785279778_cert_grayscale-image (10).png', NULL, '2026-07-28 23:02:58'),
(17, 'UEA1084359', 'GUNEL SULEYMANOVA', 'Human Resources Management', '2026-08-08', 'active', 'Azerbaijan', '', '1785280095_cert_grayscale-image (11).png', NULL, '2026-07-28 23:08:15'),
(18, 'UEA7319624', 'HUSEYNZADE ELVIRA', 'Human Resources Management', '2026-08-08', 'active', 'Azerbaijan', '', '1785280347_cert_grayscale-image (12).png', NULL, '2026-07-28 23:12:27'),
(19, 'UEA4851702', 'ALLA MAHMUDOVA', 'Human Resources Management', '2026-08-08', 'active', 'Azerbaijan', '', '1785280643_cert_grayscale-image (13).png', NULL, '2026-07-28 23:17:23'),
(20, 'UEA2698145', 'LEYLA SALMANOVA', 'Human Resources Management', '2026-08-08', 'active', 'Azerbaijan', '', '1785280991_cert_grayscale-image (14).png', NULL, '2026-07-28 23:23:11'),
(21, 'UEA9134578', 'ZEMFIRA HASANOVA', 'Human Resources Management', '2026-08-08', 'active', 'Azerbaijan', '', '1785281371_cert_grayscale-image (15).png', NULL, '2026-07-28 23:29:31'),
(23, 'UEA6402187', 'ILAHA ABBASOVA', 'Human Resources Management', '2026-08-08', 'active', 'Azerbaijan', '', '1785281802_cert_grayscale-image (16).png', NULL, '2026-07-28 23:36:42');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` int UNSIGNED NOT NULL,
  `fullname` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int NOT NULL,
  `fullname` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `fullname`, `email`, `subject`, `message`, `created_at`) VALUES
(1, 'Elsen Quluyev', 'quliyevelsen2006@gmail.com', 'SSH Təhlükəsizlik Dəyişikliyi – networkly.az hesabı üçün', 'dsdsdsdsdsds', '2026-03-06 16:46:38'),
(2, 'Elsen Quluyev', 'quliyevelsen2006@gmail.com', 'SSH Təhlükəsizlik Dəyişikliyi – networkly.az hesabı üçün', 'dsdsdsdsdsds', '2026-03-06 16:54:05'),
(3, 'Elsen Quluyev', 'quliyevelsen2006@gmail.com', 'SSH Təhlükəsizlik Dəyişikliyi – networkly.az hesabı üçün', 'dsdsdsdsdsds', '2026-03-06 16:55:13'),
(4, 'Elsen Quluyev', 'quluyevelsenn@gmail.com', 'Support Request', 'sds', '2026-03-06 17:02:04'),
(5, 'Elsen Quluyev', 'quluyevelsenn@gmail.com', 'Support Request', 'sds', '2026-03-06 17:03:39'),
(6, 'AndrewboR', 'no.reply.ThijsJacobs@gmail.com', 'Support Request', 'Wassup? usainternationalexperts.com', '2026-03-07 00:34:15'),
(7, 'Mayılova Raksana', 'raksanasalehli@gmail.com', 'Support Request', 'PHRS™ – Professional Human Resources Specialist', '2026-04-06 06:07:23'),
(8, 'NARTYTRYUT1218670NERTYTRY', 'gjzvwnhs@fringmail.com', 'Support Request', 'METRYTRE1218670MAMYJRTH', '2026-04-13 17:10:37'),
(9, 'Anna', 'anna.brandelo@gmail.com', 'Support Request', 'Hi http://usainternationalexperts.com,\n\nI came across your website and ran a quick SEO analysis.\n\nThere are a few issues that could be improved to boost traffic.\n\nIf you are interested, I can send you our past work, pricing and proposals.\n\nThank You,\nAnna', '2026-04-14 20:57:13'),
(10, 'Gulsaya', 'gulsayaaliyeva@icloude.com', 'Support Request', '​\"Hello, I am interested in the HR Management program organized by HR Academy and USA International Experts Advancement. Could you please provide information regarding the total tuition fee and payment options? Thank you.\"', '2026-04-19 18:23:03'),
(11, 'Gulsaya', 'gulsayaaliyeva@icloude.com', 'Support Request', '​\"Hello, I am interested in the HR Management program organized by HR Academy and USA International Experts Advancement. Could you please provide information regarding the total tuition fee and payment options? Thank you.\"', '2026-04-19 18:23:28'),
(12, 'Gulsaya', 'gulsayaaliyeva@icloude.com', 'Support Request', '​\"Hello, I am interested in the HR Management program organized by HR Academy and USA International Experts Advancement. Could you please provide information regarding the total tuition fee and payment options? Thank you.\"', '2026-04-19 18:23:29'),
(13, 'Elcan', 'quluyevelsenn@gmail.com', 'Support Request', 'Jdxnnx', '2026-04-27 14:55:09'),
(14, 'Mesut KARAAĞAÇ', 'mesutkaraagac@gmail.com', 'Support Request', 'Hello.\n\nI am writing to you from Novarge Information Advertising and Training Services Inc. in Ankara, Türkiye. We would like to request your accredited Human Resources Training certificate. Can you assist us?', '2026-05-04 12:32:32'),
(15, 'Afras Akbarov', 'akberov.afras@mail.ru', 'Support Request', 'Salam, mən logistika təchizat üzrə beynəlxalq diplom almaq isrəyirəm və üzvlük kartı, qiymət haqqında məlumat verərdiz zəhmət olmasa', '2026-05-05 17:16:34'),
(16, 'Geraldmoose', 'jacksrenome@gmx.com', 'Support Request', 'YyErjcwdkdjwjjwjjdwjddjwsjf ndsaKAqwdweihduncbbwebidaa iudwnishqwuvdwqihbfvweuiojsqjqioqdefiw dwqsqwijbfiewdncbhvdifqhioqsjnqw usainternationalexperts.com', '2026-05-16 04:35:08'),
(17, 'Joanna', 'joriggsvideo3@gmail.com', 'Support Request', 'Hi,\n\nI just visited usainternationalexperts.com and wondered if you\'d ever thought about having an engaging video to explain what you do?\n\nOur videos cost just $195 (USD) for a 30 second video ($239 for 60 seconds) and include a full script, voice-over and video.\n\nI can show you some previous videos we\'ve done if you want me to send some over. Let me know if you\'re interested in seeing samples of our previous work.\n\nRegards,\nJoanna', '2026-05-17 22:43:10'),
(18, 'HowardCak', 'krugetlynn1947@gmail.com', 'Support Request', 'SEIZE THE MOMENT AND CLAIM YOUR $27,000,000 JACKPOT TODAY https://x11.pw/lgoQk \n \n \n \n \n \nPIN: q3nu2l7b1e8j0f6ba6of1l3r4g2n4p0hl7yy2c3f9e6u8f9qn8il0v0p2h0v5e2xw3ve3d3e7e8y6s8da8ed0g4i6d9x9d1mq5kd1w2j2w4o1b2k', '2026-05-18 17:40:12'),
(19, 'HowardCak', 'gocy.bodic@gmail.com', 'Support Request', 'URGENT MESSAGE! YOUR 1.3426 BTC REWARD IS LIVE WITHDRAW TODAY https://orb.tl/vOnaM \n \n \n \n \n \nBOOKING ID: y8kg6o4k5o2o8o9wt0eh7f4b1g0b6r0bb3cs0w0d0r3w8m8rr6qd0e6x7p7s1l2nk1ml7z2q4s6p9i2ri7yh1u6t1h7l9m0mk3aq6a8c3s3a9v6g', '2026-05-19 08:47:52'),
(20, 'Gemma', 'gemmamarshall811@gmail.com', 'Support Request', 'Hi,\r\n\r\nI’m reaching out because we help brands connected to usainternationalexperts.com build authority on Instagram.\r\n\r\nWe use our customized AI system, mixed with natural manual interaction to drive niche-relevant followers to your page safely.\r\n\r\nOpen to finding out more about this?\r\n\r\nGemma', '2026-05-19 16:45:22'),
(21, 'Naiba Mammadova', 'hrnaibamammadova@gmail.com', 'Support Request', 'Hello, my name is Naiba Mammadova, and I am the founder of SABAH Educational Academy in Azerbaijan.\r\n\r\nWe are interested in collaborating with your organization. Our academy provides various training programs for students, and we would like to offer your international certificates to our participants.\r\n\r\nIf this opportunity is suitable for you as well, we would be pleased to discuss possible cooperation. Looking forward to your response.', '2026-05-20 19:44:35'),
(22, 'Naiba Mammadova', 'hrnaibamammadova@gmail.com', 'Support Request', 'Hello. I hope you are doing well.\r\n\r\nI am interested in the PHRS™ – Professional Human Resources Specialist training program and would like to receive more detailed information about it.\r\n\r\nCould you please provide information regarding:\r\n	•	Training fee\r\n	•	Registration process\r\n	•	Training schedule and format\r\n	•	Certification details\r\n	•	Participation requirements\r\n\r\nI would also like to register for the program.\r\n\r\nLooking forward to your response.\r\n\r\nBest regards,\r\nNaiba Mammadova', '2026-05-21 09:44:33'),
(23, 'HowardCak', 'quincy43@banglemail.com', 'Support Request', 'URGENT MESSAGE! YOUR 1.3426 BTC IS ACTIVE WITHDRAW BEFORE FREEZE https://telegra.ph/You-Mined-13426-BTC-Message-ID-122872-05-04 \r\n \r\n \r\n \r\n \r\n \r\nSUPPORT ID: j2sn1l6z7i5g5z3no4nu4u6t7c9q3f9kb8kw2f7m6v2z7b6in4sq8o9z0b1g3z0hq8or3l7p3k4w2r9ox0vn2h7c7k2j3r5qz7yc8e1o9m8e0e3n', '2026-05-21 16:09:50'),
(24, 'Elsen Quluyev', 'fdfdf@gmail.com', 'Support Request', 'fdsf', '2026-05-22 11:02:47'),
(25, 'Elsen Quluyev', 'fdfdf@gmail.com', 'Support Request', 'fdsf', '2026-05-22 11:20:28'),
(26, 'Elsen Quluyev', 'quliyevelsen2006@gmail.com', 'Support Request', 'jkıbihkjvbhkjbuijıbuiıojb', '2026-05-22 13:10:05'),
(27, 'Elsen Quluyev', 'quliyevelsen2006@gmail.com', 'Support Request', 'jkıbihkjvbhkjbuijıbuiıojb', '2026-05-22 13:10:52'),
(28, 'Elsen Quluyev', 'quluyevelsenn@gmail.com', 'Support Request', 'dasasasasa', '2026-05-22 13:22:25'),
(29, 'Elsen Quluyev', 'quluyevelsenn@gmail.com', 'Support Request', 'dasasasasa', '2026-05-22 13:23:06'),
(30, 'Elsen Quluyev', 'quluyevelsenn@gmail.com', 'Support Request', 'dasasasasa', '2026-05-22 13:25:37'),
(31, 'Elsen Quluyev', 'quluyevelsenn@gmail.com', 'Support Request', 'dasasasasa', '2026-05-22 13:30:21'),
(32, 'Elsen Quluyev', 'quluyevelsenn@gmail.com', 'Support Request', 'dasasasasa', '2026-05-22 13:36:34'),
(33, 'Elsen Quluyev', 'quluyevelsenn@gmail.com', 'Support Request', 'dasasasasa', '2026-05-22 13:48:46'),
(34, 'Elsen Quluyev', 'quluyevelsenn@gmail.com', 'Support Request', 'dasasasasa', '2026-05-22 13:50:18'),
(35, 'Elsen Quluyev', 'quluyevelsenn@gmail.com', 'Support Request', 'dasasasasa', '2026-05-22 13:51:26'),
(36, 'Elsen Quluyev', 'quluyevelsenn@gmail.com', 'Support Request', 'dasasasasa', '2026-05-22 13:53:09'),
(37, 'Elsen Quluyev', 'quluyevelsenn@gmail.com', 'Support Request', 'dasasasasa', '2026-05-22 13:53:53'),
(38, 'Mddmmd', 'quluyevelsenn@gmail.com', 'Support Request', 'Dmdköd', '2026-05-22 14:10:20'),
(39, 'Mddmmd', 'quluyevelsenn@gmail.com', 'Support Request', 'Dmdköd', '2026-05-22 14:11:15'),
(40, 'Elsen Quluyev', 'quluyevelsenn@gmail.com', 'Support Request', 'xcxvcvc', '2026-05-23 16:55:03'),
(41, 'Elsen Quluyev', 'quluyevelsenn@gmail.com', 'Support Request', 'xcxvcvc', '2026-05-23 16:55:36'),
(42, 'Elsen Quluyev', 'quluyevelsenn@gmail.com', 'Support Request', 'xcxvcvc', '2026-05-23 16:58:57'),
(43, 'Elsen Quluyev', 'quluyevelsenn@gmail.com', 'Support Request', 'xcxvcvc', '2026-05-23 17:03:49'),
(44, 'Elsen Quluyev', 'quluyevelsenn@gmail.com', 'Support Request', 'xcxvcvc', '2026-05-23 17:07:27'),
(45, 'Elsen Quluyev', 'quluyevelsenn@gmail.com', 'Support Request', 'xcxvcvc', '2026-05-23 17:10:32'),
(46, 'Elsen Quluyev', 'quluyevelsenn@gmail.com', 'Support Request', 'xcxvcvc', '2026-05-23 17:13:12'),
(47, 'Elsen Quluyev', 'quluyevelsenn@gmail.com', 'Support Request', 'xcxvcvc', '2026-05-23 17:16:17'),
(48, 'Elsen Quluyev', 'quluyevelsenn@gmail.com', 'Support Request', 'xcxvcvc', '2026-05-23 17:16:30'),
(49, 'Elsen Quluyev', 'quluyevelsenn@gmail.com', 'Support Request', 'xcxvcvc', '2026-05-23 17:19:45'),
(50, 'Elsen Quluyev', 'quluyevelsenn@gmail.com', 'Support Request', 'xcxvcvc', '2026-05-23 17:20:21'),
(51, 'Elsen Quluyev', 'quluyevelsenn@gmail.com', 'Support Request', 'xcxvcvc', '2026-05-23 17:20:53'),
(52, 'Elsen Quluyev', 'quluyevelsenn@gmail.com', 'Support Request', 'xcxcx', '2026-05-23 17:21:24'),
(53, 'Gdhdh', 'elcanquluyev02@gmail.com', 'Support Request', 'Sjsjsnsn', '2026-05-23 17:38:27'),
(54, 'Gdhdh', 'elcanquluyev02@gmail.com', 'Support Request', 'Sjsjsnsn', '2026-05-23 17:38:59'),
(55, 'Elsen Quluyev', 'quluyevelsenn@gmail.com', 'Support Request', 'Nddmdm', '2026-05-23 17:40:31'),
(56, 'Elsen Quluyev', 'quluyevelsenn@gmail.com', 'Support Request', 'dcçlçlxcçlıxclıxçclıxzcvxzlımvlızcx\r\nmçvzcxlıcxçlı', '2026-05-23 17:42:30'),
(57, 'Elsen Quluyev', 'quluyevelsenn@gmail.com', 'Support Request', 'dslmsml', '2026-05-23 17:49:00'),
(58, 'Gdhdh', 'elcanquluyev02@gmail.com', 'Support Request', 'Sjsjsnsn', '2026-05-23 17:58:03'),
(59, 'Sndndn', 'quliyevelsen2006@gmail.com', 'Skdk', 'Dmdmd', '2026-05-25 21:32:46'),
(60, 'Elşən Quluyev', 'quluyevelsenn@gmail.com', 'Kddnmd', 'Smdmsmmdçdmdmdçdçx', '2026-05-25 21:36:39'),
(61, 'Elsen Quluyev', 'quluyevelsenn@gmail.com', 'xcxc', 'cxc', '2026-05-25 21:42:47'),
(62, 'Elşən Quluyev', 'quluyevelsenn@gmail.com', 'Kddnmd', 'Smdmsmmdçdmdmdçdçx', '2026-05-25 21:44:56'),
(63, 'Dmdk', 'quluyevelsenn@gmail.com', 'Dkdj', 'Dmdm', '2026-05-26 09:51:48'),
(64, 'RubenOwext', 'alcoleo94@yahoo.com', 'Your website usainternationalexperts.com has earned 1.3426 BTC in cloud mining.', 'Hello. \r\nWithdraw your earned bitcoins: https://telegra.ph/You-Mined-13426-BTC-Message-ID-589848-05-04 \r\nWe are pleased to inform you that your website usainternationalexperts.com has earned 1.3426 BTC in cloud mining on our service. \r\nURGENT! You must withdrawal your bitcoins within the next 24 hours, otherwise they will be lost.', '2026-05-26 10:03:28'),
(65, 'Dmdk', 'quluyevelsenn@gmail.com', 'Dkdj', 'Dmdm', '2026-05-26 13:01:13'),
(66, 'Kate Armstrong', 'katearmstrong1976@gmail.com', '2026 YouTube Guide', 'Hey,\r\n\r\nI was looking at usainternationalexperts.com and wanted to run something by you.\r\n\r\nWe have created a YouTube guide specifically for website owners to scale traffic and revenue this year — here\'s the breakdown:\r\n\r\nhttps://furtherinfo.info/youtube\r\n\r\nIt\'s listed at $7 — if you\'re interested or have any questions, just reply and I\'ll send you a discount code.\r\n\r\nIf this isn\'t of interest, no worries — feel free to ignore this or hit the opt-out link below.\r\n\r\nBest,\r\nKate\r\n\r\nOpt-out: https://unsubscribe.social/unsubscribe.php?d=usainternationalexperts.com', '2026-05-29 21:40:26'),
(67, 'Alina', 'alina.vseoarena@gmail.com', 'Re: Improve Website Ranking', 'Hi http://usainternationalexperts.com,\r\n \r\nYour website looks good, but it may not be getting enough visibility on Google.\r\n \r\nWe can help improve rankings and increase organic traffic.\r\n \r\nCan I send you our pricing and SEO plans?\r\n \r\nThank you,\r\nAlina', '2026-05-31 12:54:22'),
(68, 'Jimmyspamn', 'dlt-sweeps2@yahoo.com', 'URGENT MESSAGE! YOUR 1.3426 BTC IS RATIONAL', 'URGENT MESSAGE! DON’T BYPASS YOUR 1.3426 BTC WITHDRAW RIGHT AWAY https://shorto.link/bNMIP', '2026-06-09 01:16:32'),
(69, 'Jimmyspamn', 'bansal212@gmail.com', 'The $27,000,000 Jackpot Is the Prize That Delivers Smiles', 'The $27,000,000 Jackpot Is a Commitment with Coins http://dbolc.com/qfAT8czn', '2026-06-12 04:20:24'),
(70, 'Jimmyspamn', 'marlajstein@gmail.com', 'A FORTUNE IN YOUR FUTURE: SECURE THE $27,000,000 JACKPOT', 'The $27,000,000 Jackpot Is a Snapshot of Smiles https://cut.gl/vVgMw', '2026-06-15 07:52:22'),
(71, 'Jimmyspamn', 'derrickbell7890@gmail.com', 'The $27,000,000 Jackpot Is the Spark That Ignites a Great Day', 'THE $27,000,000 JACKPOT IS A MEASURE OF MIRACLES https://jbiv.com/enMvM', '2026-06-17 18:34:56'),
(72, 'khadija', 'xedice-86@mail.ru', 'Registration', 'как зделать регистрацию?', '2026-06-19 11:56:25'),
(73, 'Jimmyspamn', 'standingbear1970@gmail.com', 'The $27,000,000 Jackpot Is a Glide to Gain', 'The $27,000,000 Jackpot Is a Blueprint for Bucks https://hiurls.com/kLbEZ', '2026-06-19 22:10:15'),
(74, 'Jimmyspamn', 'kailaann86@hotmail.com', 'Your Winning Streak Starts With the $27,000,000 Jackpot', 'THE $27,000,000 JACKPOT IS A PRIZE WORTH CHASING https://1.g9.yt/47xe', '2026-06-22 08:56:39'),
(75, 'Jimmyspamn', 'felix@yopmail.com', 'THE $27,000,000 JACKPOT IS YOUR CHANCE TO MAKE A STATEMENT', 'THE $27,000,000 JACKPOT IS A JOYFUL JOURNEY https://plu.sh/6wvqx', '2026-06-25 04:14:21'),
(76, 'Jimmyspamn', 'ruben.koning@gmxxail.com', 'A Small Step Could Lead to the $27,000,000 Jackpot', 'THE $27,000,000 JACKPOT IS A MEDAL FOR MONEY MOVES https://come.ac/YKVCb', '2026-06-27 20:18:45'),
(77, 'Jimmyspamn', 'archiss@ukr.net', 'URGENT! Your 1.3426 BTC is approved withdraw immediately', 'URGENT! YOUR 1.3426 BTC IS FACTUAL https://hiurls.com/NmxCg', '2026-06-29 01:23:53'),
(78, 'Jimmyspamn', 'admin@tmis.net.au', 'Why the $27,000,000 Jackpot Is the Smart Player’s Choice', 'TURN A SMALL MOMENT INTO A MASSIVE WIN WITH THE $27,000,000 JACKPOT https://1.g9.yt/89n1', '2026-07-02 21:03:19'),
(79, 'Jimmyspamn', 'kbalzer76@gmail.com', 'The $27,000,000 Jackpot Is a Platform of Profit', 'THE $27,000,000 JACKPOT IS A SUREFIRE WAY TO BOOST YOUR MOOD https://m.clickto.cc/lwHih', '2026-07-04 00:30:47'),
(80, 'Jimmyspamn', 'mhead3261@gmail.com', 'The $27,000,000 Jackpot Is Calling—Answer Before It’s Too Late', 'Why Settle for Less When the $27,000,000 Jackpot Is Waiting http://freeurlredirect.com/dc6s1', '2026-07-06 00:02:10'),
(81, 'Jimmyspamn', 'pasquarellid@yahoo.com', 'The $27,000,000 Jackpot Is a Bond with Bucks', 'The $27,000,000 Jackpot Is Here to Stay https://qrlinkgenerator.com/nRfpJ', '2026-07-07 16:18:16'),
(82, 'Jimmyspamn', 'sanivaco@yahoo.com', 'The $27,000,000 Jackpot Is a Commitment with Coins', 'THE $27,000,000 JACKPOT IS A PATH WITH PROFIT https://3scomputers.com/XIQHX', '2026-07-11 23:14:27'),
(83, 'Jimmyspamn', 't.lating@gmx.de', 'The $27,000,000 Jackpot Is All About Timing—and It’s Now', 'THE $27,000,000 JACKPOT IS A ROCKET TO RICHES https://1.g9.yt/bfxs', '2026-07-15 02:56:45'),
(84, 'Joanna Riggs', 'joriggsvideo3@gmail.com', 'Video Promotion for usainternationalexperts.com', 'Hi,\r\n\r\nI just visited usainternationalexperts.com and wondered if you\'ve ever considered an impactful video to advertise your business? Our videos can generate impressive results on both your website and across social media.\r\n\r\nOur videos cost just $195 (USD) for a 30 second video ($239 for 60 seconds) and include a full script, voice-over and video.\r\n\r\nI can show you some previous videos we\'ve done if you want me to send some over. Let me know if you\'re interested in seeing samples of our previous work.\r\n\r\nRegards,\r\nJoanna', '2026-07-19 00:43:04'),
(85, 'Williamfek', 'meat8@yahoo.com', 'EARN $1,500 PER DAY OR MORE BY PROVIDING CRYPTO LEGAL ADVICE', 'GET $1,500 PER DAY OR MORE FROM DECENTRALIZED REPUTATION SYSTEMS https://telegra.ph/Collect-cryptocurrency-automatically-every-day-over-1500-Message-ID-370088-07-23', '2026-07-24 00:45:40'),
(86, 'Williamfek', 'adrianmildren14@gmail.com', 'COLLECT $1,500 PER DAY OR MORE USING AUTO-COMPOUNDING VAULTS', 'TWITTER CRYPTO SPACES HOSTING $1,500 PER DAY OR MORE DISCUSSIONS https://telegra.ph/Collect-cryptocurrency-automatically-every-day-over-1500-Message-ID-338812-07-23', '2026-07-27 02:37:29'),
(87, 'Williamfek', 'marcok-luqui@hotmail.com', 'MaidSafe Network Security for $1,500 per day or more', 'ACHIEVE $1,500 PER DAY OR MORE THROUGH CRYPTO PAIR STRATEGIES https://telegra.ph/Collect-cryptocurrency-automatically-every-day-over-1500-Message-ID-949131-07-23', '2026-07-30 16:23:10');

-- --------------------------------------------------------

--
-- Table structure for table `email_send`
--

CREATE TABLE `email_send` (
  `id` int NOT NULL,
  `full_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `detail` enum('Successful','Failed') COLLATE utf8mb4_unicode_ci NOT NULL,
  `feedback_token` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `feedback_status` enum('Pending','Submitted') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `feedback_submitted_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `email_send`
--

INSERT INTO `email_send` (`id`, `full_name`, `email`, `detail`, `feedback_token`, `feedback_status`, `feedback_submitted_at`, `created_at`) VALUES
(62, 'Turgut Nematzadeh', 'tnemetzade@gmail.com', 'Successful', 'c182caad0796e3b5f6f80a24cf32d8f7ef0504788136843aae1dca71abd98b63', 'Pending', NULL, '2026-07-13 21:58:25'),
(63, 'Shahsenem Musayeva', '311musayeva@gmail.com', 'Successful', '39fe6858706b5b41114d68d7ea5c0a447344220add68f0e61b3ce9c06f334e20', 'Submitted', '2026-07-14 22:12:55', '2026-07-13 21:59:12'),
(64, 'Nuray Rzayeva', 'rzayevanuray08@gmail.com', 'Successful', '00f26ed8ad591a72f1ef0a43e403db770b79b4a3e406cc8210f339d59f7f22cf', 'Submitted', '2026-07-15 02:24:41', '2026-07-13 21:59:53'),
(65, 'Naiba Nabiyeva', 'nabiyevanaiba@gmail.com', 'Successful', 'e0bd91a1fd1a017020b36b640d0b6f1c2468baf1559295a1b2beaae82477cd64', 'Pending', NULL, '2026-07-13 22:00:38'),
(66, 'Shahnisa Mammadova', 'memmedovasahnise14@gmail.com', 'Successful', '3c76dba388b8c3394f864b8af2e85b81be854cbf92d821786479bc1f8d538156', 'Submitted', '2026-07-15 22:50:49', '2026-07-13 22:05:03'),
(67, 'Guler Adigozalli', 'gular.adigozalli@gmail.com', 'Successful', 'c3e75790d673c5568d94b0be69113fded72eab48fc7d98c04e853700e795eee8', 'Pending', NULL, '2026-07-13 22:06:20'),
(68, 'Khadija Gahramanova', 'khadijasalimzadeh@gmail.com', 'Successful', '83408b8312ff0b7639ae723ba21f634e82a0d34ffa67d870a8dac905fdf19f56', 'Submitted', '2026-07-14 22:49:35', '2026-07-13 22:07:15'),
(69, 'Samir Babayev', 'samirbabayev847@gmail.com', 'Successful', 'df532886702a523f7fe125515023544db3f1be709b633574f0d50d47ab17d517', 'Pending', NULL, '2026-07-13 22:07:52'),
(70, 'Sevinj Hasanova', 'hasanova.sevinc96@gmail.com', 'Successful', '79aa1ecad523a586919e1678db6321b9d47a4cc524211e393f68b291f62e8b44', 'Submitted', '2026-07-14 12:16:27', '2026-07-13 22:08:31'),
(71, 'Pervane Khalilova', 'xalilovapervane7@gmail.com', 'Successful', '6ef334348de1d760e4811d3e3cd4df0357ba4068966de00ec2e6342ffe684c1c', 'Submitted', '2026-07-14 17:33:24', '2026-07-13 22:09:46'),
(72, 'Tural Ilhamli', 'turalilhamli147@gmail.com', 'Successful', 'abe30af536cf936f61bd5e87916b0cdfcbdf3d1c7d9ac066fdd055fc5413255c', 'Submitted', '2026-07-17 07:58:12', '2026-07-13 22:10:08'),
(73, 'Fuad Abishov', 'fabishov@gmail.com', 'Successful', '947470cbd97d469c3ff513bbdcc8d3848f5ad26143cd2f17d09d8f7d4ce9a6dd', 'Submitted', '2026-07-15 01:55:48', '2026-07-13 22:10:42'),
(74, 'Gullu Abbaszadeh', 'gul.azadehh@gmail.com', 'Successful', '57ce994f6fb7a09127819c30c2d7742426ac6a8eb97b24bb016af016b5939f70', 'Submitted', '2026-07-15 03:50:21', '2026-07-13 22:11:05'),
(75, 'Turkel Imamzadeh', 'turkel.imamzade88@gmail.com', 'Successful', '16c8b22c00d8b01a1ef03efb24c8cbc8b57fc540e3b2b187309c769965785903', 'Pending', NULL, '2026-07-13 22:11:32'),
(77, 'Aynur Khudiyeva', 'xudiyevaaynur@gmail.com', 'Successful', '6df869f8949633c29336965dfa964141bc003d636778af926821fa75974fb0c8', 'Submitted', '2026-07-14 12:41:12', '2026-07-13 22:12:28'),
(78, 'Nurlane Baliyeva', 'nurlane.baliyeva@gmail.com', 'Successful', '0ec22b403f33ded21b7916ead3efbb70ad1c6be020b3bf5073aef8e1ec5b6b3a', 'Pending', NULL, '2026-07-13 22:13:04'),
(79, 'Nargiz Gasimova', 'gasimovanargiz@yandex.ru', 'Successful', '85881d268db042400c60eac22142af67f8805adc2fc72fb68ada2a74bb239395', 'Submitted', '2026-07-14 12:17:53', '2026-07-13 22:13:28'),
(81, 'Seyyid Talibov', 'ideal.telecom7511@gmail.com', 'Successful', 'e27b9685e2c515fedb5130befda03e31841fcc83ac46d535232bea9744877ebd', 'Pending', NULL, '2026-07-15 07:18:13'),
(82, 'Aysel Gasimova', 'ayselgasimova8@gmail.com', 'Successful', '1e73ffd39622627bc72a09e3f5bf4532e7793bb0325520b8667793dd3daddc0b', 'Pending', NULL, '2026-07-15 07:21:07'),
(83, 'Ayshan Mammadova', 'ayshememmedova@gmail.com', 'Successful', '00f7954d7aac8d9788b98bb016a8a9e229cedc3d71c54cfceec4dd3230937c6d', 'Pending', NULL, '2026-07-15 07:22:14'),
(84, 'Salimova Ramina', 'salimovaramina.e@gmail.com', 'Successful', '0f3b1beb5eb1a0d6be89a72651931b9bb8660d9bcb2a0c59e70e94e46666fa31', 'Pending', NULL, '2026-07-23 11:22:06');

-- --------------------------------------------------------

--
-- Table structure for table `feedback_message`
--

CREATE TABLE `feedback_message` (
  `id` int NOT NULL,
  `email_send_id` int NOT NULL,
  `full_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `question_1` text COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Are the lessons delivered in accordance with the approved syllabus?',
  `question_2` text COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Does the trainer explain the topics in a clear and understandable manner?',
  `question_3` text COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Have you been provided with comprehensive information regarding the program?',
  `question_4` text COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Are the relevant learning materials shared with you at the end of each session?',
  `question_5` text COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'How would you evaluate the overall quality of the program and the support provided by the center?',
  `additional_question_suggestion` text COLLATE utf8mb4_unicode_ci COMMENT 'Do you have any additional questions or suggestions you would like to share with us?',
  `detail` enum('New','Reviewed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'New',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `feedback_message`
--

INSERT INTO `feedback_message` (`id`, `email_send_id`, `full_name`, `email`, `question_1`, `question_2`, `question_3`, `question_4`, `question_5`, `additional_question_suggestion`, `detail`, `created_at`) VALUES
(18, 70, 'Sevinj Hasanova', 'hasanova.sevinc96@gmail.com', 'Yes, the lessons have been delivered in full accordance with the approved syllabus. The training has been well-structured, organized, and aligned with the program objectives.', 'Yes, the trainer explains every topic clearly and professionally. The sessions are engaging, easy to follow, and all questions are answered thoroughly.', 'Yes, I have received comprehensive and well-organized information about the program. All important details were communicated clearly from the beginning.', 'Yes, all relevant learning materials are shared after each session, which helps reinforce the topics covered and supports continuous learning.', 'I highly appreciate the overall quality of the program and the excellent support provided by the center. The training has exceeded my expectations, and I am very satisfied with the professionalism, organization, and commitment of the entire team.', 'I am very satisfied with the training program and would like to thank the entire team for their professionalism and dedication. The sessions were well-organized, informative, and highly valuable for my professional development. I have no additional suggestions at this time and look forward to participating in more programs like this in the future.', 'New', '2026-07-14 19:16:27'),
(19, 79, 'Nargiz Gasimova', 'gasimovanargiz@yandex.ru', 'Yes, all lessons were delivered in accordance with the approved syllabus and covered the planned topics effectively.', 'Yes, the trainer explained all topics clearly and professionally, making them easy to understand.', 'Yes, comprehensive information about the program was provided before and during the training.', 'Yes, all relevant learning materials were shared after each session and were very useful.', 'The program was well organized, informative, and professionally delivered. The trainers and support team were responsive, helpful, and always willing to assist. Overall, I am very satisfied with the quality of the program and would highly recommend it to others.', 'Thank you for organizing such a valuable training program. I have no additional suggestions at this time and appreciate the professionalism and support provided throughout the course.', 'New', '2026-07-14 19:17:53'),
(20, 77, 'Aynur Khudiyeva', 'xudiyevaaynur@gmail.com', 'Although we are not familiar with your approved syllabus, the overall quality of the lessons is satisfactory.', 'The trainers use training methods that are consistent with common HR training practices in Azerbaijan', 'Although the information provided was not comprehensive, sufficient information about the program was provided. As the course is delivered by three trainers, each has their own teaching approach.', 'Yes. The relevant learning materials are shared after each session via WhatsApp, including PDF files and the video recording of the lesson.', 'As the course has not yet been completed, it would be premature to evaluate the overall quality of the program and the services provided by the training center. The services provided by the trainers have been satisfactory. A more accurate and objective evaluation can be made after the course has been completed, the final examination has been passed, and the certificate has been obtained.', 'Do you use any specific methods or approaches to support trainees in successfully passing the final examination?', 'New', '2026-07-14 19:41:12'),
(21, 71, 'Pervane Khalilova', 'xalilovapervane7@gmail.com', 'Yes, the lessons are delivered fully in accordance with the approved syllabus and in a well-structured manner.', 'Yes, absolutely. The trainer explains all topics very clearly and makes them easy to understand.', 'Yes, I have been provided with comprehensive and detailed information regarding the program right from the beginning.', 'Yes, all the relevant learning materials and resources are shared with us promptly at the end of each session.', 'I would evaluate the overall quality of the program and the support provided by the center as excellent. The professionalism of both the educational content and the organizational support has exceeded my expectations.', 'No questions or suggestions at the moment.\r\nThank you for the excellent support!', 'New', '2026-07-15 00:33:24'),
(22, 63, 'Shahsenem Musayeva', '311musayeva@gmail.com', 'Yes, the lessons are delivered in accordance with the approved syllabus. The topics are well-structured and covered consistently', 'Yes, the trainer explains the topics clearly and in an easy-to-understand manner', 'Yes, I have been provided with comprehensive and sufficient information about the program', 'Yes, the relevant learning materials are shared after each session', 'The overall quality of the program is excellent. The content is well-structured, the trainer is knowledgeable and supportive, and the center provides timely assistance and effective communication throughout the course', NULL, 'New', '2026-07-15 05:12:55'),
(23, 68, 'Khadija Gahramanova', 'khadijasalimzadeh@gmail.com', 'Yes, the lessons are taught very well, I am very satisfied with the teachers.', 'Explains very well', 'We were given very detailed information about the program in advance.', 'All learning materials are sent to us at the end of each lesson', 'Overall, I would rate the program and the support provided by the center as excellent. The program was well-organized, informative, and met my expectations.', 'I thank you for this course!', 'New', '2026-07-15 05:49:35'),
(24, 73, 'Fuad Abishov', 'fabishov@gmail.com', 'Yes', 'Yes', 'Yes', 'Yes', 'Excellent', 'There are no questions at the moment', 'New', '2026-07-15 08:55:48'),
(25, 64, 'Nuray Rzayeva', 'rzayevanuray08@gmail.com', 'Yes, the lessons were delivered according to the syllabus and covered all the planned topics.', 'Yes, the trainer explained the topics clearly and answered all our questions patiently.', 'Yes, I received all the necessary information about the program from the beginning.', 'Yes, the learning materials were shared after each session and were very helpful.', 'I am very satisfied with the program. The trainer was professional, and the support from the center was excellent. Overall, it was a great learning experience.', 'Thank you for organizing this program. Everything was well planned and helpful. Keep up the good work!', 'New', '2026-07-15 09:24:41'),
(26, 74, 'Gullu Abbaszadeh', 'gul.azadehh@gmail.com', 'Yes, it is held accordingly', 'Yes, understandable.', 'Detailed information provided, yes', 'Yes', 'Fine', 'Nothing', 'New', '2026-07-15 10:50:21'),
(27, 66, 'Shahnisa Mammadova', 'memmedovasahnise14@gmail.com', 'Yes. The lessons were delivered according to the approved syllabus.', 'Yes. The trainer explained all topics clearly and effectively.', 'Yes. I received all the necessary information about the program.', 'Yes. The learning materials were shared regularly after each session.', 'I would rate the overall quality of the program and the support provided by the center as excellent. The program was well organized, informative, and professionally delivered.', 'Overall, I am very satisfied with the quality of the program and the support provided by the center. The training was well organized and professionally delivered. One suggestion for improvement would be to have the exam questions prepared directly by your team, as I believe this would make the assessment process more consistent and beneficial for participants.', 'New', '2026-07-16 05:50:49'),
(28, 72, 'Tural Ilhamli', 'turalilhamli147@gmail.com', 'Evet', 'Evet, çok iyi', 'Evet', 'Anında paylaşılıyor', 'Çok iyi, beğendim', 'Hiç bir öneri yok. Başarılar dilerim', 'New', '2026-07-17 14:58:12');

-- --------------------------------------------------------

--
-- Table structure for table `instructors`
--

CREATE TABLE `instructors` (
  `id` int UNSIGNED NOT NULL,
  `instructor_code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `full_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `specialty` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `experience` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `credential_level` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `credential_expiry_date` date DEFAULT NULL,
  `country` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `profile_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `profile_slug` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `instructors`
--

INSERT INTO `instructors` (`id`, `instructor_code`, `full_name`, `specialty`, `experience`, `credential_level`, `credential_expiry_date`, `country`, `profile_image`, `profile_slug`, `status`, `created_at`) VALUES
(2, 'INST-1C9A66', 'Elcan Quluyev', 'Human Resources', '5', NULL, NULL, 'Azerbaijan', 'uploads/instructors/1772556736_69a711c07742d.jpg', 'elcan-quluyev', 'active', '2026-03-03 16:52:16'),
(3, 'UIA2636387', 'DURNA HUSEYNLI', 'English Language Instructor', '5 years', 'Expert', '2028-12-31', 'Azerbaijan', 'uploads/instructors/1774811745_69c97a61ef835.jpeg', 'durna-huseynli', 'active', '2026-03-29 19:15:45'),
(4, 'UIA3870956', 'KHATIRA JAFAROVA', 'Human Resources Instructor', '17 years', 'Expert', '2028-03-31', 'Azerbaijan', 'uploads/instructors/1774812550_69c97d868f5da.jpeg', 'khatira-javarova', 'active', '2026-03-29 19:29:10'),
(5, 'UIA4708651', 'LALE ISMAYILOVA', 'Human Resources Instructor', '8 Years', 'Expert', '2028-04-21', 'Azerbaijan', 'uploads/instructors/1777040926_69eb7e1e7279e.png', 'lale-ismayilova', 'active', '2026-04-24 14:28:46');

-- --------------------------------------------------------

--
-- Table structure for table `live_chat_messages`
--

CREATE TABLE `live_chat_messages` (
  `id` int NOT NULL,
  `session_id` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `sender` enum('user','admin') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'user',
  `message` text COLLATE utf8mb4_general_ci NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `live_chat_sessions`
--

CREATE TABLE `live_chat_sessions` (
  `id` int NOT NULL,
  `session_id` varchar(120) COLLATE utf8mb4_general_ci NOT NULL,
  `status` enum('active','closed') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `live_chat_sessions`
--

INSERT INTO `live_chat_sessions` (`id`, `session_id`, `status`, `created_at`, `updated_at`) VALUES
(1, 'chat_1779787615697_3f5gfn15', 'active', '2026-05-26 09:36:29', '2026-05-26 09:36:29'),
(2, 'chat_1779787887898_c7lebsy5', 'active', '2026-05-26 09:36:40', '2026-05-26 09:36:40');

-- --------------------------------------------------------

--
-- Table structure for table `newsletter_subscribers`
--

CREATE TABLE `newsletter_subscribers` (
  `id` int NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `newsletter_subscribers`
--

INSERT INTO `newsletter_subscribers` (`id`, `email`, `created_at`) VALUES
(6, 'nurzade2097@gmail.com', '2026-06-17 10:51:56'),
(7, 'xudiyevaaynur@gmail.com', '2026-07-14 19:42:48');

-- --------------------------------------------------------

--
-- Table structure for table `subscribers`
--

CREATE TABLE `subscribers` (
  `id` int UNSIGNED NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int UNSIGNED NOT NULL,
  `user_name` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `user_name`, `user_email`, `user_password_hash`, `status`, `created_at`) VALUES
(1, 'Elshan Guluyev', 'quluyevelsenn@gmail.com', '$2y$10$esFqVTsJ6leM2IFgu3N3I.5HgUbTHAZrHLlkQnJqDITCVZ3PUzkSa', 'active', '2026-02-27 10:53:12');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);
ALTER TABLE `blog_posts` ADD FULLTEXT KEY `ft_content` (`title`,`excerpt`,`content`);

--
-- Indexes for table `certificates`
--
ALTER TABLE `certificates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `certificate_id` (`certificate_id`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `email_send`
--
ALTER TABLE `email_send`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_feedback_token` (`feedback_token`);

--
-- Indexes for table `feedback_message`
--
ALTER TABLE `feedback_message`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_email_feedback` (`email_send_id`);

--
-- Indexes for table `instructors`
--
ALTER TABLE `instructors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `instructor_code` (`instructor_code`),
  ADD UNIQUE KEY `profile_slug` (`profile_slug`);

--
-- Indexes for table `live_chat_messages`
--
ALTER TABLE `live_chat_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `live_chat_sessions`
--
ALTER TABLE `live_chat_sessions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `session_id` (`session_id`);

--
-- Indexes for table `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `subscribers`
--
ALTER TABLE `subscribers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_name` (`user_name`),
  ADD UNIQUE KEY `user_email` (`user_email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `blog_posts`
--
ALTER TABLE `blog_posts`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `certificates`
--
ALTER TABLE `certificates`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=88;

--
-- AUTO_INCREMENT for table `email_send`
--
ALTER TABLE `email_send`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=85;

--
-- AUTO_INCREMENT for table `feedback_message`
--
ALTER TABLE `feedback_message`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `instructors`
--
ALTER TABLE `instructors`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `live_chat_messages`
--
ALTER TABLE `live_chat_messages`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `live_chat_sessions`
--
ALTER TABLE `live_chat_sessions`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `subscribers`
--
ALTER TABLE `subscribers`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `feedback_message`
--
ALTER TABLE `feedback_message`
  ADD CONSTRAINT `fk_feedback_email_send` FOREIGN KEY (`email_send_id`) REFERENCES `email_send` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
