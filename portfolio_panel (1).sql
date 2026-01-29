-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 02, 2025 at 02:49 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `portfolio_panel`
--

-- --------------------------------------------------------

--
-- Table structure for table `about_us_sections`
--

CREATE TABLE `about_us_sections` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `badge_label` varchar(255) DEFAULT NULL,
  `heading` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `button_text` varchar(255) DEFAULT NULL,
  `total_experience` int(11) NOT NULL DEFAULT 0,
  `projects_completed` int(11) NOT NULL DEFAULT 0,
  `happy_clients` int(11) NOT NULL DEFAULT 0,
  `banner_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `about_us_sections`
--

INSERT INTO `about_us_sections` (`id`, `user_id`, `created_by`, `badge_label`, `heading`, `description`, `button_text`, `total_experience`, `projects_completed`, `happy_clients`, `banner_image`, `created_at`, `updated_at`) VALUES
(5, 1, 1, 'I\'m Professional', 'Frontend Developer', 'I am a skilled web designer with over 5 years of experience in the industry.\r\nMy passion lies in creating captivating website designs and implementing them through frontend development.\r\nI take pride in staying up-to-date with current design trends and leveraging my creativity to produce visually appealing and user-friendly websites.\r\n\r\nI have developed a deep understanding of user experience (UX) and user interface (UI) principles.\r\nBy putting myself in the shoes of the end-users, I strive to create intuitive and seamless browsing experiences.', 'View Projects', 5, 100, 85, 'uploads/about_us/1763709782_about-image-2.png', '2025-11-21 01:53:02', '2025-11-21 01:53:02'),
(10, 18, 1, 'I\'m Professional', NULL, 'I am a skilled web designer with over 5 years of experience in the industry. My passion lies in creating captivating website designs and implementing them through frontend development. I take pride in staying up-to-date with current design trends and leveraging my creativity to produce visually appealing and user-friendly websites. I have developed a deep understanding of user experience (UX) and user interface (UI) principles. By putting myself in the shoes of the end-users, I strive to create intuitive and seamless browsing experiences.', 'View Projects', 4, 9, 6, NULL, '2025-12-01 08:23:14', '2025-12-01 08:23:14'),
(11, 19, 1, 'I\'m Professional', 'Full Stack Developer', 'I am a skilled web designer with over 5 years of experience in the industry. My passion lies in creating captivating website designs and implementing them through frontend development. I take pride in staying up-to-date with current design trends and leveraging my creativity to produce visually appealing and user-friendly websites. I have developed a deep understanding of user experience (UX) and user interface (UI) principles. By putting myself in the shoes of the end-users, I strive to create intuitive and seamless browsing experiences.', 'View Projects', 9, 12, 9, 'uploads/about_us/1764598476_about-image-2.png', '2025-12-01 08:44:36', '2025-12-01 08:44:36'),
(12, 22, 1, 'I\'m Professional', 'Building Digital Experiences that Inspire', 'fgh fg fg gfghff ghfgh fghf fgh fghfghfg', 'View Projects', 6, 5, 5, 'uploads/about_us/1764655270_about-image-2.png', '2025-12-02 00:31:11', '2025-12-02 00:31:11'),
(13, 23, 1, 'I\'m Professional', NULL, 'I am a skilled web designer with over 5 years of experience in the industry. My passion lies in creating captivating website designs and implementing them through frontend development. I take pride in staying up-to-date with current design trends and leveraging my creativity to produce visually appealing and user-friendly websites. I have developed a deep understanding of user experience (UX) and user interface (UI) principles. By putting myself in the shoes of the end-users, I strive to create intuitive and seamless browsing experiences.', 'View Projects', 4, 9, 6, NULL, '2025-12-02 00:48:35', '2025-12-02 00:48:35'),
(14, 24, 1, 'I\'m Professional', NULL, 'I am a skilled web designer with over 5 years of experience in the industry. My passion lies in creating captivating website designs and implementing them through frontend development. I take pride in staying up-to-date with current design trends and leveraging my creativity to produce visually appealing and user-friendly websites. I have developed a deep understanding of user experience (UX) and user interface (UI) principles. By putting myself in the shoes of the end-users, I strive to create intuitive and seamless browsing experiences.', 'View Projects', 4, 9, 6, NULL, '2025-12-02 08:06:52', '2025-12-02 08:06:52');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `contact_section_id` bigint(20) UNSIGNED DEFAULT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `contact_number` varchar(255) NOT NULL,
  `message` text DEFAULT NULL,
  `read_status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `user_id`, `contact_section_id`, `first_name`, `last_name`, `email`, `contact_number`, `message`, `read_status`, `created_at`, `updated_at`) VALUES
(5, 23, NULL, 'sadasdasd', 'asdasad', 'pbshinde@virtualemployee.com', '8798789878', 'asd asdasda dasdasdas dasdasdasdasdas asdas asda asdasd', 0, '2025-12-02 01:51:16', '2025-12-02 01:56:38');

-- --------------------------------------------------------

--
-- Table structure for table `contact_sections`
--

CREATE TABLE `contact_sections` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `heading` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `button_text` varchar(255) DEFAULT NULL,
  `footer_description` text DEFAULT NULL,
  `footer_title` text DEFAULT NULL,
  `footer_phone` varchar(255) DEFAULT NULL,
  `footer_email` varchar(255) DEFAULT NULL,
  `footer_location` varchar(244) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_sections`
--

INSERT INTO `contact_sections` (`id`, `user_id`, `heading`, `description`, `button_text`, `footer_description`, `footer_title`, `footer_phone`, `footer_email`, `footer_location`, `created_at`, `updated_at`) VALUES
(1, 2, 'Get In Touch', 'Feel free to reach out for collaborations, inquiries, or any questions.', 'Send Message', 'This is my footer description', NULL, '919856956256', 'contact@gmail.com', 'Pune', '2025-11-07 08:45:56', '2025-11-19 08:02:23'),
(2, 1, 'Get In Touch Today!', 'Feel free to reach out for collaborations, inquiries, or any questions.', 'Send Message', 'Great design meets powerful code — and that\'s where I come in. Whether you\'re launching a product, revamping your website, or building an app from scratch, I craft sleek interfaces and seamless user experiences that leave a lasting impact. Ready to b', 'Let\'s Work Together', '919856956245', 'contact@gmail.com', 'New Brunswick, New Jersey, USA', '2025-11-19 08:07:06', '2025-11-21 01:37:42'),
(3, 11, 'Contact Me', 'Available for freelance projects and full-time opportunities.', 'Send Message', 'Great design meets powerful code — and that\'s where I come in. Whether you\'re launching a product, revamping your website, or building an app from scratch, I craft sleek interfaces and seamless user experiences that leave a lasting impact. Ready to b', 'Let\'s Work Together', '918965412563', 'kajdasdjjh@jshdjhd.com', 'Lajdbams a, ahdfasbd, London', '2025-11-28 07:04:02', '2025-12-01 04:25:58'),
(6, 18, 'Contact Me', 'Great design meets powerful code — and that\'s where I come in. Whether you\'re launching a product, revamping your website, or building an app from scratch, I craft sleek interfaces and seamless user experiences that leave a lasting impact', 'Send Message', 'Great design meets powerful code — and that\'s where I come in. Whether you\'re launching a product, revamping your website, or building an app from scratch, I craft sleek interfaces and seamless user experiences that leave a lasting impact', 'Let\'s Work Together', '918484010183', 'nilesh@gmail.com', 'New Brunswick, New Jersey, USA', '2025-12-01 08:23:16', '2025-12-02 00:11:09'),
(7, 19, 'Get In Touch Today!', 'Feel free to reach out for collaborations, inquiries, or any questions.', 'Send Message', 'Great design meets powerful code — and that\'s where I come in. Whether you\'re launching a product, revamping your website, or building an app from scratch, I craft sleek interfaces and seamless user experiences that leave a lasting impact.', 'Let\'s Work Together', '919856451256', 'nish@gmail.com', 'New Brunswick, New Jersey, USA', '2025-12-01 08:51:46', '2025-12-01 08:51:46'),
(10, 22, 'Get In Touch Today!', 'asasdasdasdasdasd', 'Learn More', 'v vdf dfdfgdfgdfgdg', 'Let\'s Work Together', '918452563562', 'contact@gmail.com', 'New Brunswick, New Jersey, USA', '2025-12-02 00:39:32', '2025-12-02 00:39:32'),
(11, 23, 'Get In Touch Today!', 'Feel free to reach out for collaborations, inquiries, or any questions.', 'Send Message', 'Great design meets powerful code — and that\'s where I come in. Whether you\'re launching a product, revamping your website, or building an app from scratch, I craft sleek interfaces and seamless user experiences that leave a lasting impact', 'Let\'s Work Together\n', '91 548542563', 'rani@gmail.com', 'New Delhi, Delhi, India', '2025-12-02 00:48:49', '2025-12-02 00:59:56'),
(12, 24, 'Get In Touch Today!', 'Feel free to reach out for collaborations, inquiries, or any questions.', 'Send Message', 'Great design meets powerful code — and that\'s where I come in. Whether you\'re launching a product, revamping your website, or building an app from scratch, I craft sleek interfaces and seamless user experiences that leave a lasting impact', 'Let\'s Work Together\n', '91 8458965236', 'mukesh@gmail.com', 'New Delhi, Delhi, India', '2025-12-02 08:06:54', '2025-12-02 08:06:54');

-- --------------------------------------------------------

--
-- Table structure for table `expertise_categories`
--

CREATE TABLE `expertise_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `expertise_section_id` bigint(20) UNSIGNED NOT NULL,
  `category_name` varchar(255) NOT NULL,
  `category_description` text DEFAULT NULL,
  `category_logo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `expertise_categories`
--

INSERT INTO `expertise_categories` (`id`, `expertise_section_id`, `category_name`, `category_description`, `category_logo`, `created_at`, `updated_at`) VALUES
(14, 4, 'Social Marketing', 'I create data-driven marketing strategies that boost visibility, attract the right audience, and strengthen your brand presence.\r\nFrom social media campaigns to targeted ad strategies.', 'uploads/expertise/1763705713_marketing.png', '2025-11-21 00:45:13', '2025-11-21 00:45:13'),
(15, 4, 'UI/UX Design', 'With a user-first approach, I design intuitive and engaging interfaces that ensure smooth user journeys.\r\nMy designs focus on both aesthetics and usability to deliver meaningful experiences.', 'uploads/expertise/1763705713_ui-ux-design.png', '2025-11-21 00:45:13', '2025-11-21 00:45:13'),
(16, 4, 'App Design', 'I craft clean and functional mobile app designs that prioritize user engagement and intuitive navigation.\r\nEvery screen is thoughtfully designed to deliver a seamless experience across devices.', 'uploads/expertise/1763705713_app-design.png', '2025-11-21 00:45:13', '2025-11-21 00:45:13'),
(17, 4, 'Web Design', 'I design responsive, modern, and performance-optimized websites that reflect your brand and engage your audience.\r\nFrom wireframes to polished interfaces, I ensure every detail is aligned with your goals.', 'uploads/expertise/1763705714_web-design.png', '2025-11-21 00:45:14', '2025-11-21 00:45:14'),
(18, 4, 'Web Development', 'I build responsive and high-performance web applications using modern technologies, ensuring accessibility, scalability, maintainability and proper functionality.', 'uploads/expertise/1763705714_software-development.png', '2025-11-21 00:45:14', '2025-11-21 00:45:14'),
(19, 4, 'E-Commerce Design', 'I build user-friendly, secure, and conversion-focused e-commerce platforms that turn visitors into loyal customers.\r\nFrom product displays and checkout flows to payment integration and performance optimization.', 'uploads/expertise/1763705714_e-commerce.png', '2025-11-21 00:45:14', '2025-11-21 00:45:14'),
(28, 7, 'Social Marketing', 'I create data-driven marketing strategies that boost visibility, attract the right audience, and strengthen your brand presence. From social media campaigns to targeted ad strategies.', NULL, '2025-12-01 08:37:24', '2025-12-01 08:37:24'),
(29, 7, 'App Design', 'With a user-first approach, I design intuitive and engaging interfaces that ensure smooth user journeys. My designs focus on both aesthetics and usability to deliver meaningful experiences.', NULL, '2025-12-01 08:37:24', '2025-12-01 08:37:24'),
(30, 7, 'UI/UX Design', 'With a user-first approach, I design intuitive and engaging interfaces that ensure smooth user journeys. My designs focus on both aesthetics and usability to deliver meaningful experiences.', NULL, '2025-12-01 08:38:17', '2025-12-01 08:38:17'),
(31, 8, 'Social Marketing', 'I create data-driven marketing strategies that boost visibility, attract the right audience, and strengthen your brand presence. From social media campaigns to targeted ad strategies.', 'uploads/expertise/1764598566_marketing.png', '2025-12-01 08:46:06', '2025-12-01 08:46:06'),
(32, 8, 'App Design', 'I create data-driven marketing strategies that boost visibility, attract the right audience, and strengthen your brand presence. From social media campaigns to targeted ad strategies.', 'uploads/expertise/1764598566_ui-ux-design.png', '2025-12-01 08:46:06', '2025-12-01 08:46:06'),
(33, 8, 'Web Development', 'I build responsive and high-performance web applications using modern technologies, ensuring accessibility, scalability, maintainability and proper functionality.', 'uploads/expertise/1764598566_web-design.png', '2025-12-01 08:46:06', '2025-12-01 08:46:06'),
(34, 9, 'sdfsdf sdf', 'sd fsdfsdfsdfsdfsdfsdfsdf', 'uploads/expertise/1764655327_no-data.jpg', '2025-12-02 00:32:08', '2025-12-02 00:32:08'),
(35, 9, 'dsfsdfsf', 'sf sdfsdfsfsdfsdfsdf', 'uploads/expertise/1764655328_web-design.png', '2025-12-02 00:32:08', '2025-12-02 00:32:08'),
(36, 10, 'Social Marketing', 'I create data-driven marketing strategies that boost visibility, attract the right audience, and strengthen your brand presence. From social media campaigns to targeted ad strategies.', NULL, '2025-12-02 00:48:37', '2025-12-02 00:48:37'),
(37, 10, 'UI/UX Design', 'With a user-first approach, I design intuitive and engaging interfaces that ensure smooth user journeys. My designs focus on both aesthetics and usability to deliver meaningful experiences.', NULL, '2025-12-02 00:48:37', '2025-12-02 00:48:37'),
(38, 10, 'App Design', 'With a user-first approach, I design intuitive and engaging interfaces that ensure smooth user journeys. My designs focus on both aesthetics and usability to deliver meaningful experiences.', NULL, '2025-12-02 00:48:40', '2025-12-02 00:48:40'),
(39, 11, 'Social Marketing', 'I create data-driven marketing strategies that boost visibility, attract the right audience, and strengthen your brand presence. From social media campaigns to targeted ad strategies.', NULL, '2025-12-02 08:06:52', '2025-12-02 08:06:52'),
(40, 11, 'UI/UX Design', 'With a user-first approach, I design intuitive and engaging interfaces that ensure smooth user journeys. My designs focus on both aesthetics and usability to deliver meaningful experiences.', NULL, '2025-12-02 08:06:52', '2025-12-02 08:06:52'),
(41, 11, 'App Design', 'With a user-first approach, I design intuitive and engaging interfaces that ensure smooth user journeys. My designs focus on both aesthetics and usability to deliver meaningful experiences.', NULL, '2025-12-02 08:06:52', '2025-12-02 08:06:52');

-- --------------------------------------------------------

--
-- Table structure for table `expertise_sections`
--

CREATE TABLE `expertise_sections` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `heading` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `expertise_sections`
--

INSERT INTO `expertise_sections` (`id`, `user_id`, `heading`, `description`, `created_at`, `updated_at`) VALUES
(4, 1, 'Area Of Expertise', 'We offer a comprehensive range of digital solutions designed to help your brand grow and succeed online.\r\nFrom modern web design and strategic marketing to scalable e-commerce development.', '2025-11-21 00:45:12', '2025-11-21 00:45:12'),
(7, 18, 'Area Of Expertise', 'We offer a comprehensive range of digital solutions designed to help your brand grow and succeed online. From modern web design and strategic marketing to scalable e-commerce development.', '2025-12-01 08:23:14', '2025-12-01 08:23:14'),
(8, 19, 'Area Of Expertise', 'We offer a comprehensive range of digital solutions designed to help your brand grow and succeed online. From modern web design and strategic marketing to scalable e-commerce development.', '2025-12-01 08:46:06', '2025-12-01 08:46:06'),
(9, 22, 'dfr dg wefwe', 'sdfsfsdf sdf sdfsdfs fsfdsdfsdfsdfsdf', '2025-12-02 00:32:07', '2025-12-02 00:32:07'),
(10, 23, 'Area Of Expertise', 'We offer a comprehensive range of digital solutions designed to help your brand grow and succeed online. From modern web design and strategic marketing to scalable e-commerce development.', '2025-12-02 00:48:36', '2025-12-02 00:48:36'),
(11, 24, 'Area Of Expertise', 'We offer a comprehensive range of digital solutions designed to help your brand grow and succeed online. From modern web design and strategic marketing to scalable e-commerce development.', '2025-12-02 08:06:52', '2025-12-02 08:06:52');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `hero_banners`
--

CREATE TABLE `hero_banners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `heading` varchar(255) DEFAULT NULL,
  `subheading` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `banner_image` varchar(255) DEFAULT NULL,
  `emp_id` varchar(255) NOT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `reddit` varchar(255) DEFAULT NULL,
  `button_text` varchar(255) DEFAULT NULL,
  `modal_video` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hero_banners`
--

INSERT INTO `hero_banners` (`id`, `user_id`, `created_by`, `heading`, `subheading`, `description`, `banner_image`, `emp_id`, `twitter`, `instagram`, `linkedin`, `reddit`, `button_text`, `modal_video`, `created_at`, `updated_at`) VALUES
(8, 1, 1, 'Hello, It\'s me', 'Software Developer', 'I’m a passionate Frontend Developer with over 5 years of experience in building responsive, user-centric websites and applications.\r\nI specialize in crafting modern UI/UX designs, developing clean and efficient front-ends, and turning ideas into seamless digital experiences.\r\nMy focus is on creating visually appealing and performance-optimized web and app interface', 'uploads/banners/1763705326_hero-banner-img1.png', 'TK45', 'https://x.com/kridemy', 'https://www.instagram.com/kridemy/', 'https://www.linkedin.com/kridemy/', 'https://www.reddit.com/kridemy/jdsdh', 'Connect with Me', 'uploads/videos/1763704923_demo-video.mp4', '2025-11-21 00:32:03', '2025-11-21 09:31:02'),
(9, 11, 1, 'Hello, It\'s Me', 'Full Stack Developer', 'Passionate developer with expertise in Laravel, Vue, and REST APIs.', NULL, 'EMP001', 'https://twitter.com/punam', 'https://instagram.com/punam', 'https://linkedin.com/in/punam', 'https://reddit.com/u/punam', 'Connect with Me', 'uploads/videos/1764574218_Ukfw2bNPRdSEszUvqmMVoytWA2TKdYXwV5R0PZsY.mp4', '2025-11-28 00:14:33', '2025-12-01 07:59:25'),
(17, 18, 1, 'Hello, It\'s me', 'Flutter Developer', 'I’m a passionate Frontend Developer with over 5 years of experience in building responsive, user-centric websites and applications. I specialize in crafting modern UI/UX designs, developing clean and efficient front-ends, and turning ideas into seamless digital experiences. My focus is on creating visually appealing and performance-optimized web and app interface', NULL, 'TK11', 'https://twitter.com/nilesh', 'https://instagram.com/nilesh', 'https://linkedin.com/in/nilesh', 'https://reddit.com/u/nilesh', 'Connect with Me', NULL, '2025-12-01 08:23:14', '2025-12-01 08:23:14'),
(18, 19, 1, 'Hello, It\'s me', 'Software Developer', 'I’m a passionate Frontend Developer with over 5 years of experience in building responsive, user-centric websites and applications. I specialize in crafting modern UI/UX designs, developing clean and efficient front-ends, and turning ideas into seamless digital experiences. My focus is on creating visually appealing and performance-optimized web and app interface', 'uploads/banners/1764598429_meet-teacher.png', 'TK90', 'https://rajesh.com', 'https://rajesh.com', 'https://rajesh.com', 'https://rajesh.com', 'Read More', 'uploads/videos/1764598429_Ukfw2bNPRdSEszUvqmMVoytWA2TKdYXwV5R0PZsY.mp4', '2025-12-01 08:43:50', '2025-12-01 08:43:50'),
(19, 22, 1, 'dasdasdasd', 'asdasda', 'dasdasdasdhhtps://kjahdjakshd.com\r\nhhtps://kjahdjakshd.com', NULL, 'TK61', 'hhtps://kjahdjakshd.com', 'hhtps://kjahdjakshd.com', 'hhtps://kjahdjakshd.com', 'hhtps://kjahdjakshd.com', NULL, NULL, '2025-12-02 00:29:28', '2025-12-02 00:29:28'),
(20, 23, 1, 'Hello, It\'s me', 'Flutter Developer', 'I’m a passionate Frontend Developer with over 5 years of experience in building responsive, user-centric websites and applications. I specialize in crafting modern UI/UX designs, developing clean and efficient front-ends, and turning ideas into seamless digital experiences. My focus is on creating visually appealing and performance-optimized web and app interface', NULL, 'TK12', 'https://twitter.com/nilesh', 'https://instagram.com/nilesh', 'https://linkedin.com/in/nilesh', 'https://reddit.com/u/nilesh', 'Connect with Me', NULL, '2025-12-02 00:48:35', '2025-12-02 00:48:35'),
(21, 24, 1, 'Hello, It\'s me', 'Flutter Developer', 'I’m a passionate Frontend Developer with over 5 years of experience in building responsive, user-centric websites and applications. I specialize in crafting modern UI/UX designs, developing clean and efficient front-ends, and turning ideas into seamless digital experiences. My focus is on creating visually appealing and performance-optimized web and app interface', NULL, 'TK13', 'https://twitter.com/nilesh', 'https://instagram.com/nilesh', 'https://linkedin.com/in/nilesh', 'https://reddit.com/u/nilesh', 'Connect with Me', NULL, '2025-12-02 08:06:51', '2025-12-02 08:06:51');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_11_06_101634_create_hero_banners_table', 1),
(6, '2025_11_06_125417_create_about_us_sections_table', 2),
(7, '2025_11_06_130831_create_expertise_sections_table', 3),
(8, '2025_11_06_130836_create_expertise_categories_table', 3),
(11, '2025_11_06_133640_create_my_skill_sections_table', 4),
(12, '2025_11_06_133658_create_my_skill_listings_table', 4),
(13, '2025_11_07_073541_create_projects_sections_table', 5),
(14, '2025_11_07_080210_create_projects_lists_table', 5),
(15, '2025_11_07_082952_create_contact_sections_table', 6),
(16, '2025_11_07_083010_create_contact_messages_table', 6),
(17, '2025_11_12_080603_create_personal_access_tokens_table', 7),
(18, '2025_11_21_075450_create_password_resets_table', 8);

-- --------------------------------------------------------

--
-- Table structure for table `my_skill_listings`
--

CREATE TABLE `my_skill_listings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `my_skill_section_id` bigint(20) UNSIGNED NOT NULL,
  `skill_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `my_skill_listings`
--

INSERT INTO `my_skill_listings` (`id`, `my_skill_section_id`, `skill_name`, `created_at`, `updated_at`) VALUES
(13, 3, 'GitHub', '2025-11-21 01:13:27', '2025-11-24 04:54:04'),
(14, 3, 'Docker', '2025-11-21 01:13:27', '2025-11-24 04:54:04'),
(15, 3, 'AWS', '2025-11-21 01:13:28', '2025-11-24 04:54:04'),
(16, 3, 'Azure', '2025-11-21 01:13:28', '2025-11-24 04:54:05'),
(17, 3, 'Python', '2025-11-21 01:13:28', '2025-11-24 04:54:05'),
(18, 3, 'Flask', '2025-11-21 01:13:29', '2025-11-24 04:54:05'),
(23, 3, 'Android', '2025-11-24 04:54:06', '2025-11-24 04:54:06'),
(24, 4, 'Bootstrap', '2025-11-28 00:14:40', '2025-11-28 00:14:46'),
(27, 4, 'Laravel', '2025-11-28 07:04:00', '2025-11-28 07:04:00'),
(28, 4, 'Vue.js', '2025-11-28 07:04:01', '2025-11-28 07:04:01'),
(29, 4, 'MySQL', '2025-11-28 07:04:01', '2025-11-28 07:04:01'),
(30, 4, 'Jira', '2025-12-01 03:37:21', '2025-12-01 03:37:21'),
(31, 4, 'HTML5', '2025-12-01 03:37:21', '2025-12-01 03:37:21'),
(32, 4, 'CSS 3', '2025-12-01 03:37:21', '2025-12-01 03:37:21'),
(36, 6, 'Java', '2025-12-01 08:23:15', '2025-12-01 08:23:15'),
(37, 6, 'flutter', '2025-12-01 08:23:15', '2025-12-01 08:23:15'),
(38, 6, 'php', '2025-12-01 08:23:15', '2025-12-01 08:23:15'),
(39, 6, 'mysql', '2025-12-01 08:23:15', '2025-12-01 08:23:15'),
(40, 6, 'html5', '2025-12-01 08:23:15', '2025-12-01 08:23:15'),
(41, 6, 'css', '2025-12-01 08:23:15', '2025-12-01 08:23:15'),
(42, 6, 'android', '2025-12-01 08:23:15', '2025-12-01 08:23:15'),
(43, 7, 'Angular JS', '2025-12-01 08:47:08', '2025-12-01 08:47:08'),
(44, 7, 'Django', '2025-12-01 08:47:08', '2025-12-01 08:47:08'),
(45, 7, 'Figma', '2025-12-01 08:47:08', '2025-12-01 08:47:08'),
(46, 7, 'Git', '2025-12-01 08:47:08', '2025-12-01 08:47:08'),
(47, 7, 'Docker', '2025-12-01 08:47:08', '2025-12-01 08:47:08'),
(48, 7, 'GitHub', '2025-12-01 08:47:08', '2025-12-01 08:47:08'),
(49, 8, 'Django', '2025-12-02 00:32:46', '2025-12-02 00:32:46'),
(50, 8, 'Django', '2025-12-02 00:32:46', '2025-12-02 00:32:46'),
(51, 8, 'Django', '2025-12-02 00:32:46', '2025-12-02 00:32:46'),
(52, 9, 'Java', '2025-12-02 00:48:42', '2025-12-02 00:48:42'),
(53, 9, 'Flutter', '2025-12-02 00:48:44', '2025-12-02 02:34:15'),
(54, 9, 'PHP', '2025-12-02 00:48:44', '2025-12-02 02:34:16'),
(55, 9, 'MySQL', '2025-12-02 00:48:45', '2025-12-02 02:34:16'),
(56, 9, 'HTML5', '2025-12-02 00:48:45', '2025-12-02 02:34:17'),
(57, 9, 'css', '2025-12-02 00:48:45', '2025-12-02 00:48:45'),
(58, 9, 'GraphQL', '2025-12-02 00:48:46', '2025-12-02 02:54:31'),
(59, 10, 'Java', '2025-12-02 08:06:53', '2025-12-02 08:06:53'),
(60, 10, 'flutter', '2025-12-02 08:06:53', '2025-12-02 08:06:53'),
(61, 10, 'php', '2025-12-02 08:06:53', '2025-12-02 08:06:53'),
(62, 10, 'mysql', '2025-12-02 08:06:53', '2025-12-02 08:06:53'),
(63, 10, 'html5', '2025-12-02 08:06:53', '2025-12-02 08:06:53'),
(64, 10, 'css', '2025-12-02 08:06:53', '2025-12-02 08:06:53'),
(65, 10, 'android', '2025-12-02 08:06:54', '2025-12-02 08:06:54');

-- --------------------------------------------------------

--
-- Table structure for table `my_skill_sections`
--

CREATE TABLE `my_skill_sections` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `heading` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `experience_headline` varchar(255) DEFAULT NULL,
  `button_text` varchar(255) DEFAULT NULL,
  `upload_resume` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `my_skill_sections`
--

INSERT INTO `my_skill_sections` (`id`, `user_id`, `heading`, `description`, `experience_headline`, `button_text`, `upload_resume`, `created_at`, `updated_at`) VALUES
(3, 1, 'My Skills', 'I combine creativity and technical expertise to craft impactful digital experiences.\nEvery project reflects precision, innovation, and attention to detail.', 'I have 5+ Years of Working Experience', 'Download My Resume', 'uploads/resume/1763737511_Dummy-PDF.pdf', '2025-11-21 01:13:27', '2025-11-21 09:35:11'),
(4, 11, 'My Skills', 'List of technical skills', 'My Skills', 'Download My Resume', NULL, '2025-11-28 00:14:40', '2025-11-28 00:14:40'),
(6, 18, 'My Skills', 'I combine creativity and technical expertise to craft impactful digital experiences. Every project reflects precision, innovation, and attention to detail.', 'I have 4+ Years of Working Experience', 'Download My Resume', NULL, '2025-12-01 08:23:15', '2025-12-01 08:23:15'),
(7, 19, 'My Skills', 'I combine creativity and technical expertise to craft impactful digital experiences. Every project reflects precision, innovation, and attention to detail.', 'I have 5+ Years of Working Experience', 'Download my resume', 'uploads/resume/1764598628_Dummy-PDF.pdf', '2025-12-01 08:47:08', '2025-12-01 08:47:08'),
(8, 22, 'xcvdf sdf sfd', 'sdf sfsf sdfsdfsdfs dfsdfsdfsfsdffsdf', 'sfsdfsdfsfsdfsf', 'sdfsdfsdfsdfsfsfsf', NULL, '2025-12-02 00:32:45', '2025-12-02 00:32:45'),
(9, 23, 'My Skills', 'I combine creativity and technical expertise to craft impactful digital experiences. Every project reflects precision, innovation, and attention to detail.', 'I have 4+ Years of Working Experience', 'Download My Resume', 'uploads/resume/1764663869_Dummy-PDF.pdf', '2025-12-02 00:48:41', '2025-12-02 02:54:29'),
(10, 24, 'My Skills', 'I combine creativity and technical expertise to craft impactful digital experiences. Every project reflects precision, innovation, and attention to detail.', 'I have 4+ Years of Working Experience', 'Download My Resume', NULL, '2025-12-02 08:06:53', '2025-12-02 08:06:53');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `otp` varchar(255) NOT NULL,
  `expires_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`id`, `email`, `otp`, `expires_at`, `created_at`, `updated_at`) VALUES
(1, 'pbshindevirtualemployee@gmail.com', '3780', '2025-11-21 03:19:11', '2025-11-21 03:09:11', NULL),
(3, 'pbshinde@virtualemployee.com', '3389', '2025-11-21 07:19:47', '2025-11-21 07:09:47', NULL),
(4, 'pbshinde.virtualemployee@gmail.com', '3336', '2025-11-21 07:26:22', '2025-11-21 07:16:22', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `personal_access_tokens`
--

INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\User', 1, 'auth_token', '173201ba63c4152beb4f3d2ee43bb2f299f80cbecffda159115fd223c55fd0e9', '[\"*\"]', NULL, NULL, '2025-11-12 06:42:06', '2025-11-12 06:42:06'),
(2, 'App\\Models\\User', 1, 'auth_token', '770df1872b89f25a0b4d848f388a0ef8959d120f4888808a4140e5baf7d8df86', '[\"*\"]', NULL, NULL, '2025-11-12 08:01:36', '2025-11-12 08:01:36'),
(3, 'App\\Models\\User', 1, 'auth_token', '6f2d2dc8ef60b1d8d8f4ee9946fa397f6a23656d7b93d7256c8418a7d554fb30', '[\"*\"]', '2025-11-13 05:28:19', NULL, '2025-11-13 04:30:48', '2025-11-13 05:28:19'),
(4, 'App\\Models\\User', 1, 'auth_token', '78e53b8496c75fee78c18e8bce02fd3dde174a2ec9822ad970f0eb2d38d14fcb', '[\"*\"]', NULL, NULL, '2025-11-14 01:42:39', '2025-11-14 01:42:39'),
(5, 'App\\Models\\User', 1, 'auth_token', 'fa209334e60898583b9a272ce21ff6d9a5b54d5d2cfc998d20c92c538bb8c8bd', '[\"*\"]', NULL, NULL, '2025-11-16 23:57:16', '2025-11-16 23:57:16'),
(6, 'App\\Models\\User', 1, 'auth_token', 'cfa1ae580dcbd20be98fa9914fcf657f31c9a347262f2a0083680bdcfc553036', '[\"*\"]', NULL, NULL, '2025-11-16 23:59:36', '2025-11-16 23:59:36'),
(7, 'App\\Models\\User', 1, 'auth_token', '29f8c83a73ce8ad982ba6816de1d411619e08fc19192c366c80140558e257ff8', '[\"*\"]', NULL, NULL, '2025-11-17 00:11:10', '2025-11-17 00:11:10'),
(8, 'App\\Models\\User', 1, 'auth_token', '82905ccf46d8841a905695b407051653e0affcbee67b11594c468253c38f6544', '[\"*\"]', NULL, NULL, '2025-11-17 02:33:38', '2025-11-17 02:33:38'),
(9, 'App\\Models\\User', 1, 'auth_token', 'a7efe170f0f69a3723caa0cb8f64fd3d8be57aaee568aa885fe184edd17918fb', '[\"*\"]', '2025-11-17 23:10:14', NULL, '2025-11-17 02:36:08', '2025-11-17 23:10:14'),
(10, 'App\\Models\\User', 1, 'auth_token', 'bb83b09ec727cccb72795c80b987ede943c6c4961041c7446c80cfb1b198ba92', '[\"*\"]', '2025-11-18 05:16:56', NULL, '2025-11-17 23:23:58', '2025-11-18 05:16:56'),
(11, 'App\\Models\\User', 1, 'auth_token', 'c4c7d70763d12372ad8be40b1565bed6632bb67fce88a5d629c0b5e67846c5ca', '[\"*\"]', '2025-11-17 23:43:50', NULL, '2025-11-17 23:36:04', '2025-11-17 23:43:50'),
(12, 'App\\Models\\User', 1, 'auth_token', '4e2fad4e468ba5ccafda0e93f35b720dc059e7ee000507527116013ca955f33a', '[\"*\"]', '2025-11-21 09:21:12', NULL, '2025-11-19 06:31:27', '2025-11-21 09:21:12'),
(13, 'App\\Models\\User', 1, 'auth_token', '296f8f2e09a9e376c549e354d64ad7ef28b1d8eeb0dab60c26c5049c4f845834', '[\"*\"]', '2025-11-20 02:02:20', NULL, '2025-11-20 02:02:17', '2025-11-20 02:02:20'),
(14, 'App\\Models\\User', 1, 'auth_token', '7cd2284002cc47d124857ddb00b2a8f04dc9ea394793aaf90560e1498378a6b8', '[\"*\"]', '2025-11-20 03:30:54', NULL, '2025-11-20 03:29:20', '2025-11-20 03:30:54'),
(15, 'App\\Models\\User', 1, 'auth_token', '32d7a3b8d16747f5e26923c46ec6ee876402c219946a33805ac1132a2289dc46', '[\"*\"]', '2025-11-20 05:03:00', NULL, '2025-11-20 03:45:31', '2025-11-20 05:03:00'),
(16, 'App\\Models\\User', 1, 'auth_token', '96eeebe27c843ed37f53a4ecb1e42150831867260dd5988d1da95065bed35da7', '[\"*\"]', '2025-11-20 06:16:09', NULL, '2025-11-20 06:16:04', '2025-11-20 06:16:09'),
(17, 'App\\Models\\User', 1, 'auth_token', 'd4a23a9fd454ee0623d01a9ae48d1514069a07e914c1615aecdb52912ed04042', '[\"*\"]', '2025-11-20 06:22:03', NULL, '2025-11-20 06:21:59', '2025-11-20 06:22:03'),
(18, 'App\\Models\\User', 1, 'auth_token', '4c1b2111e0a5947e20a73d806a2258a30f8ce9f684aa4e0e3fcceb36133d78ff', '[\"*\"]', '2025-11-20 06:39:06', NULL, '2025-11-20 06:39:04', '2025-11-20 06:39:06'),
(19, 'App\\Models\\User', 1, 'auth_token', '6cf899a0f702da178840ff1858491c8e89be3cd0a573c01b04f9c8ae303c8ec7', '[\"*\"]', '2025-11-21 00:24:43', NULL, '2025-11-20 06:40:01', '2025-11-21 00:24:43'),
(20, 'App\\Models\\User', 1, 'auth_token', '9b4c91519b78b4d519872bc9e5c8e1094dbe7f11086f19d788b8b80c00207e6a', '[\"*\"]', '2025-11-21 01:56:36', NULL, '2025-11-21 00:25:18', '2025-11-21 01:56:36'),
(21, 'App\\Models\\User', 1, 'auth_token', '6439b2f6026734c74aeb5119326606ebc90a97bff046da9b89bd1412ee4a7e6f', '[\"*\"]', '2025-11-21 09:38:56', NULL, '2025-11-21 09:29:25', '2025-11-21 09:38:56'),
(22, 'App\\Models\\User', 1, 'auth_token', 'dd8adabc9e8da1a74f0a638f5ed6ba9245628fa42d891f5aa9632f09633cc28e', '[\"*\"]', '2025-11-28 07:53:06', NULL, '2025-11-21 09:43:03', '2025-11-28 07:53:06'),
(23, 'App\\Models\\User', 1, 'auth_token', '637b37fd762b328976006683c2b88843ab175ed6627a052014dfe6e7180b2db4', '[\"*\"]', '2025-12-02 08:13:20', NULL, '2025-11-24 03:55:05', '2025-12-02 08:13:20'),
(24, 'App\\Models\\User', 1, 'auth_token', '12d4485eb95a8446887dff33ef59a1de38224d4815d6cc15c0012466d7725b38', '[\"*\"]', '2025-11-28 07:39:06', NULL, '2025-11-27 03:53:40', '2025-11-28 07:39:06');

-- --------------------------------------------------------

--
-- Table structure for table `projects_lists`
--

CREATE TABLE `projects_lists` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `projects_section_id` bigint(20) UNSIGNED NOT NULL,
  `project_name` varchar(255) NOT NULL,
  `project_image` varchar(255) DEFAULT NULL,
  `project_url` varchar(255) DEFAULT NULL,
  `project_country` varchar(255) DEFAULT NULL,
  `project_description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `projects_lists`
--

INSERT INTO `projects_lists` (`id`, `projects_section_id`, `project_name`, `project_image`, `project_url`, `project_country`, `project_description`, `created_at`, `updated_at`) VALUES
(11, 3, 'Foodizo', 'uploads/projects/1763708739_foodizo.png', 'https://google.com', 'Jermany', 'A food delivery app connecting users with local restaurants and home chefs. Built with React Native and Firebase for real-time order tracking', '2025-11-21 01:35:39', '2025-11-21 01:35:39'),
(12, 3, 'HealthSync', 'uploads/projects/1763708740_shopora.png', 'https://google.com', 'Canada', 'A wellness tracking app syncing health data from multiple devices. Provides fitness insights, diet plans, and AI-based health tips.', '2025-11-21 01:35:40', '2025-11-21 01:35:40'),
(13, 3, 'Intenshape', 'uploads/projects/1763708740_Intenshape.png', 'https://google.com', 'Jermany', 'We specialize in creating sustainable, modern villas that merge nature and architecture. IntenShape builds not just homes, but lasting experiences of living art.', '2025-11-21 01:35:40', '2025-11-21 01:35:40'),
(14, 3, 'Shopora', 'uploads/projects/1763708741_health-sync.png', 'https://google.com', 'Jermany', 'A responsive e-commerce platform for modern online stores. Includes product filters, secure checkout, and personalized recommendations.', '2025-11-21 01:35:41', '2025-11-21 01:35:41'),
(15, 3, 'EduPath', 'uploads/projects/1763708742_edupath.png', 'https://google.com', 'United State', 'A virtual learning hub that connects teachers and students globally. Offers live classes, assignments, and progress analytics in one platform.', '2025-11-21 01:35:42', '2025-11-21 01:35:42'),
(16, 3, 'FinTrack', 'uploads/projects/1763708742_Intenshape.png', 'https://google.com', 'Canada', 'A personal finance web app to track expenses and visualize spending. Features interactive charts, savings goals, and monthly budget alerts.', '2025-11-21 01:35:42', '2025-11-21 01:35:42'),
(22, 6, 'Foodizo', NULL, 'https://Foodizo.com', 'India', 'A food delivery app connecting users with local restaurants and home chefs. Built with React Native and Firebase for real-time order tracking', '2025-12-01 08:23:16', '2025-12-01 08:23:16'),
(23, 6, 'HealthSync', NULL, 'https://HealthSync.com', 'Canada', 'A wellness tracking app syncing health data from multiple devices. Provides fitness insights, diet plans, and AI-based health tips.', '2025-12-01 08:23:16', '2025-12-01 08:23:16'),
(24, 6, 'Shopora', NULL, 'https://Shopora.com', 'Germany', 'A responsive e-commerce platform for modern online stores. Includes product filters, secure checkout, and personalized recommendations.', '2025-12-01 08:23:16', '2025-12-01 08:23:16'),
(25, 7, 'Shopora', 'uploads/projects/1764598840_Intenshape.png', 'https://Shopora.com', 'Australia', 'A virtual learning hub that connects teachers and students globally. Offers live classes, assignments, and progress analytics in one platform.', '2025-12-01 08:50:40', '2025-12-01 08:50:40'),
(26, 7, 'FinTrack', 'uploads/projects/1764598840_foodizo.png', 'https://FinTrack.com', 'Jermany', 'A virtual learning hub that connects teachers and students globally. Offers live classes, assignments, and progress analytics in one platform.', '2025-12-01 08:50:40', '2025-12-01 08:50:40'),
(27, 7, 'EduPath', 'uploads/projects/1764598840_health-sync.png', 'https://EduPath.com', 'Russia', 'A virtual learning hub that connects teachers and students globally. Offers live classes, assignments, and progress analytics in one platform.', '2025-12-01 08:50:40', '2025-12-01 08:50:40'),
(28, 8, 'fgfgdfg', 'uploads/projects/1764655402_web-design.png', 'https://sdasdasd/asdasdasd/asda', 'Canada', 'asdadasdasdasd a', '2025-12-02 00:33:22', '2025-12-02 00:33:22'),
(29, 9, 'Foodizo', NULL, 'https://Foodizo.com', 'India', 'A food delivery app connecting users with local restaurants and home chefs. Built with React Native and Firebase for real-time order tracking', '2025-12-02 00:48:47', '2025-12-02 00:48:47'),
(30, 9, 'HealthSync', NULL, 'https://HealthSync.com', 'Canada', 'A wellness tracking app syncing health data from multiple devices. Provides fitness insights, diet plans, and AI-based health tips.', '2025-12-02 00:48:47', '2025-12-02 00:48:47'),
(31, 9, 'Shopora', NULL, 'https://Shopora.com', 'Germany', 'A responsive e-commerce platform for modern online stores. Includes product filters, secure checkout, and personalized recommendations.', '2025-12-02 00:48:48', '2025-12-02 00:48:48'),
(32, 10, 'Foodizo', NULL, 'https://Foodizo.com', 'India', 'A food delivery app connecting users with local restaurants and home chefs. Built with React Native and Firebase for real-time order tracking', '2025-12-02 08:06:54', '2025-12-02 08:06:54'),
(33, 10, 'HealthSync', NULL, 'https://HealthSync.com', 'Canada', 'A wellness tracking app syncing health data from multiple devices. Provides fitness insights, diet plans, and AI-based health tips.', '2025-12-02 08:06:54', '2025-12-02 08:06:54'),
(34, 10, 'Shopora', NULL, 'https://Shopora.com', 'Germany', 'A responsive e-commerce platform for modern online stores. Includes product filters, secure checkout, and personalized recommendations.', '2025-12-02 08:06:54', '2025-12-02 08:06:54');

-- --------------------------------------------------------

--
-- Table structure for table `projects_sections`
--

CREATE TABLE `projects_sections` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `heading` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `button_text` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `projects_sections`
--

INSERT INTO `projects_sections` (`id`, `user_id`, `heading`, `description`, `button_text`, `created_at`, `updated_at`) VALUES
(3, 1, 'My Projects', 'Each project is a step toward solving real-world challenges through technology.\nFocused on creating experiences that inspire, engage, and perform.', 'View More Projects', '2025-11-21 01:35:38', '2025-11-21 01:35:38'),
(4, 11, 'My Projects', 'Each project is a step toward solving real-world challenges through technology.\r\nFocused on creating experiences that inspire, engage, and perform.', 'View Projects', '2025-11-28 07:04:01', '2025-12-01 04:09:31'),
(6, 18, 'My Projects', NULL, 'View Projects', '2025-12-01 08:23:16', '2025-12-01 08:23:16'),
(7, 19, 'My Projects', 'Each project is a step toward solving real-world challenges through technology. Focused on creating experiences that inspire, engage, and perform.', 'View More Projects', '2025-12-01 08:50:40', '2025-12-01 08:50:40'),
(8, 22, 'wqweqweqwe', 'qweqweqweqweqweqwe', 'qweqweqweqweqe', '2025-12-02 00:33:22', '2025-12-02 00:33:22'),
(9, 23, 'My Projects', NULL, 'View Projects', '2025-12-02 00:48:46', '2025-12-02 00:48:46'),
(10, 24, 'My Projects', NULL, 'View Projects', '2025-12-02 08:06:54', '2025-12-02 08:06:54');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('5pDT3D4z5cNyybPYT6ac9azMDuYgOWhUqynPcZVL', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMjB5eko5aXFSa3B3djNHQTF5T01rTXpyQklncFc5Z1pya1NBckFhdyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Njc6Imh0dHA6Ly9sb2NhbGhvc3QvUHJvamVjdFBvcnRmb2xpby9Qb3J0Zm9saW9BZG1pblBhbmVsQmFja2VuZC9wdWJsaWMiO3M6NToicm91dGUiO047fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1763366933),
('gYNUgVnCnQcPwdDOghPHyZp8bCd2CozzE4MLAV0Z', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVFd2N2ZjUjZ2YnN4NjRLcTBpSm16QlF6ZVhJNFhrR01wTUVTVnVHNyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Njc6Imh0dHA6Ly9sb2NhbGhvc3QvUHJvamVjdFBvcnRmb2xpby9Qb3J0Zm9saW9BZG1pblBhbmVsQmFja2VuZC9wdWJsaWMiO3M6NToicm91dGUiO047fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1763356674),
('OdB2LtXpLNvOJ6hYAx8jpNI622N76jFW7cWhIBvg', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQ1c2NHJMdFVZdzZzdzRYME1JenFoeW5KTjFTNE5PakxLN1BFVnBmZCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Njc6Imh0dHA6Ly9sb2NhbGhvc3QvUHJvamVjdFBvcnRmb2xpby9Qb3J0Zm9saW9BZG1pblBhbmVsQmFja2VuZC9wdWJsaWMiO3M6NToicm91dGUiO047fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1763356674),
('XbtNZWTfoj2jgPbVR9byfGbCHDQfPLLmuPYDuN0e', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibHdreWpqZkNPOWpmUW9uRFk3VHpYMVMxZzBzSmEyZExtUVMyQWQ0OCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NjA6Imh0dHA6Ly9sb2NhbGhvc3QvUHJvamVjdFBvcnRmb2xpby9Qb3J0Zm9saW9BZG1pblBhbmVsL3B1YmxpYyI7czo1OiJyb3V0ZSI7Tjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1763016682),
('yHzL3tAIdWbqCSTn7lnYJdSb58tYRcwscY0z4cJq', NULL, '::1', 'PostmanRuntime/7.49.1', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTXBDSXREVWxLUVJuRTdlVnU3RWVNdmRiWVpJeDVWR2lXclR0S2pZdSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Njc6Imh0dHA6Ly9sb2NhbGhvc3QvUHJvamVjdFBvcnRmb2xpby9Qb3J0Zm9saW9BZG1pblBhbmVsQmFja2VuZC9wdWJsaWMiO3M6NToicm91dGUiO047fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1764242419);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'user',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `last_name`, `phone`, `first_name`, `email`, `role`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'sharma', '916665258965', 'Minakshi', 'pbshinde.virtualemployee@gmail.com', 'admin', NULL, '$2y$12$wIDGS.WhohWsmbYu9ELfBeK.HHs2Fk3mE7gRCYD7uHVjDC7m3s54O', NULL, '2025-11-06 11:18:55', '2025-11-21 03:13:53'),
(2, 'Sharma', '917654567897', 'Ruchika Sharma', 'ruchika@example.com', 'user', NULL, '$2y$10$WzjM8pJdWkqlxw6ldOqGeOkbPIY2jVxQkqp8I4mBOcXWEdG/nHP6C', NULL, '2025-11-06 11:18:55', '2025-11-06 11:18:55'),
(11, 'Shinde', '919877000000', 'Punam', 'punam.shinde@example.com', 'user', NULL, '$2y$12$kOkLRk8rm3LgrYxdnOXIlejJAge589CyvfhbjTqQ7w4yXQjsyBcMu', NULL, '2025-11-28 00:14:30', '2025-11-28 00:14:30'),
(18, 'Mishra', '91 8767897656', 'Nilesh', 'nilesh@gmail.com', 'user', NULL, '$2y$12$ZiKKel7IMnkpk7EJpA44euxjfOKZH1YtNzgmBxAvK51H0FHKQQ6NK', NULL, '2025-12-01 08:23:14', '2025-12-02 00:11:11'),
(19, 'Rao', '0987654321', 'Nisha', 'TK90@gmail.com', 'user', NULL, '$2y$12$G.9vEbUb4MYIQ6U2/S4L1.0mLiiooC4QeBjKf7fH5Aa2nS.rof2B6', NULL, '2025-12-01 08:43:49', '2025-12-01 08:52:32'),
(20, 'xyz', '0987654321', 'abc', 'TK60@gmail.com', 'user', NULL, '$2y$12$xhF6kpfrJKBDKHAnt1iJjOXCZgnQLzayTPhol8uQ5xa7pA5y52De6', NULL, '2025-12-02 00:20:15', '2025-12-02 00:20:15'),
(22, 'asdasdasdasd', '0987654321', 'adsadasdasd', 'TK61@gmail.com', 'user', NULL, '$2y$12$vh7ubj3ROcCIX/nKAv5ai.Y2Ds.ed2SrbkTmygf2ZRRi.85OetxMy', NULL, '2025-12-02 00:29:28', '2025-12-02 00:39:33'),
(23, 'Mishra', '91 548542563', 'Rani', 'rani@gmail.com', 'user', NULL, '$2y$12$5tC4BhSMGwRsKNzo3CpdEuA0jFHIsEJSmF/S/wrXWWgFV2grDhiK2', NULL, '2025-12-02 00:48:34', '2025-12-02 00:48:34'),
(24, 'Mishra', '91 8458965236', 'Mukesh', 'mukesh@gmail.com', 'user', NULL, '$2y$12$q8qvCtOsvgvU2jL3uIii8u5lEEMFSjq60JA4tH13DQ6GLYT04zZ3O', NULL, '2025-12-02 08:06:51', '2025-12-02 08:06:51');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about_us_sections`
--
ALTER TABLE `about_us_sections`
  ADD PRIMARY KEY (`id`),
  ADD KEY `about_us_sections_user_id_foreign` (`user_id`),
  ADD KEY `about_us_sections_created_by_foreign` (`created_by`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `contact_messages_user_id_index` (`user_id`),
  ADD KEY `contact_messages_contact_section_id_foreign` (`contact_section_id`);

--
-- Indexes for table `contact_sections`
--
ALTER TABLE `contact_sections`
  ADD PRIMARY KEY (`id`),
  ADD KEY `contact_sections_user_id_index` (`user_id`);

--
-- Indexes for table `expertise_categories`
--
ALTER TABLE `expertise_categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `expertise_categories_expertise_section_id_index` (`expertise_section_id`);

--
-- Indexes for table `expertise_sections`
--
ALTER TABLE `expertise_sections`
  ADD PRIMARY KEY (`id`),
  ADD KEY `expertise_sections_user_id_index` (`user_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `hero_banners`
--
ALTER TABLE `hero_banners`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `hero_banners_emp_id_unique` (`emp_id`),
  ADD KEY `hero_banners_user_id_foreign` (`user_id`),
  ADD KEY `hero_banners_created_by_foreign` (`created_by`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `my_skill_listings`
--
ALTER TABLE `my_skill_listings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `my_skill_listings_my_skill_section_id_index` (`my_skill_section_id`);

--
-- Indexes for table `my_skill_sections`
--
ALTER TABLE `my_skill_sections`
  ADD PRIMARY KEY (`id`),
  ADD KEY `my_skill_sections_user_id_index` (`user_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Indexes for table `projects_lists`
--
ALTER TABLE `projects_lists`
  ADD PRIMARY KEY (`id`),
  ADD KEY `projects_lists_projects_section_id_index` (`projects_section_id`);

--
-- Indexes for table `projects_sections`
--
ALTER TABLE `projects_sections`
  ADD PRIMARY KEY (`id`),
  ADD KEY `projects_sections_user_id_index` (`user_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `about_us_sections`
--
ALTER TABLE `about_us_sections`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `contact_sections`
--
ALTER TABLE `contact_sections`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `expertise_categories`
--
ALTER TABLE `expertise_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `expertise_sections`
--
ALTER TABLE `expertise_sections`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hero_banners`
--
ALTER TABLE `hero_banners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `my_skill_listings`
--
ALTER TABLE `my_skill_listings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT for table `my_skill_sections`
--
ALTER TABLE `my_skill_sections`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `projects_lists`
--
ALTER TABLE `projects_lists`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `projects_sections`
--
ALTER TABLE `projects_sections`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `about_us_sections`
--
ALTER TABLE `about_us_sections`
  ADD CONSTRAINT `about_us_sections_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `about_us_sections_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD CONSTRAINT `contact_messages_contact_section_id_foreign` FOREIGN KEY (`contact_section_id`) REFERENCES `contact_sections` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `contact_messages_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `contact_sections`
--
ALTER TABLE `contact_sections`
  ADD CONSTRAINT `contact_sections_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `expertise_categories`
--
ALTER TABLE `expertise_categories`
  ADD CONSTRAINT `expertise_categories_expertise_section_id_foreign` FOREIGN KEY (`expertise_section_id`) REFERENCES `expertise_sections` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `expertise_sections`
--
ALTER TABLE `expertise_sections`
  ADD CONSTRAINT `expertise_sections_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `hero_banners`
--
ALTER TABLE `hero_banners`
  ADD CONSTRAINT `hero_banners_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `hero_banners_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `my_skill_listings`
--
ALTER TABLE `my_skill_listings`
  ADD CONSTRAINT `my_skill_listings_my_skill_section_id_foreign` FOREIGN KEY (`my_skill_section_id`) REFERENCES `my_skill_sections` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `my_skill_sections`
--
ALTER TABLE `my_skill_sections`
  ADD CONSTRAINT `my_skill_sections_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `projects_lists`
--
ALTER TABLE `projects_lists`
  ADD CONSTRAINT `projects_lists_projects_section_id_foreign` FOREIGN KEY (`projects_section_id`) REFERENCES `projects_sections` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `projects_sections`
--
ALTER TABLE `projects_sections`
  ADD CONSTRAINT `projects_sections_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
