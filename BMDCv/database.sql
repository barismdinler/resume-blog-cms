-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1:3306
-- Üretim Zamanı: 07 May 2023, 16:02:31
-- Sunucu sürümü: 10.5.19-MariaDB-cll-lve
-- PHP Sürümü: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `u469986489_test`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `blogs`
--

CREATE TABLE `blogs` (
  `blog_id` int(11) NOT NULL,
  `blog_title` varchar(500) NOT NULL,
  `blog_url` varchar(500) NOT NULL,
  `blog_description` text NOT NULL,
  `blog_image` varchar(500) NOT NULL,
  `blog_category` int(11) NOT NULL,
  `blog_content` text NOT NULL,
  `blog_read` int(11) NOT NULL,
  `blog_tag` text NOT NULL,
  `blog_upload` datetime NOT NULL DEFAULT current_timestamp(),
  `blog_upgrade` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `blogs`
--

INSERT INTO `blogs` (`blog_id`, `blog_title`, `blog_url`, `blog_description`, `blog_image`, `blog_category`, `blog_content`, `blog_read`, `blog_tag`, `blog_upload`, `blog_upgrade`) VALUES
(15, 'Example Title 1', 'example-title-1', 'Optio ut, nobis debitis odio iure beatae! Ipsum est soluta ullam dolorum dicta eum ducimus molestiae ratione! Possimus.', '17669018356_pexels-tobias.jpg', 16, '<p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ullam magnam facere voluptatem! Optio ut, nobis debitis odio iure beatae! Ipsum est soluta ullam dolorum dicta eum ducimus molestiae ratione! Possimus.</p><p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ullam magnam facere voluptatem! Optio ut, nobis debitis odio iure beatae! Ipsum est soluta ullam dolorum dicta eum ducimus molestiae ratione! Possimus. Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ullam magnam facere voluptatem! &nbsp;</p><figure class=\"image\"><img src=\"https://www.bmdcode.dev/resume-template/item/resume-v1/image/14536752046_pexels-yuting-gao-1567069.jpg\"></figure><p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ullam magnam facere voluptatem! &nbsp;</p><ol><li>Lorem ipsum dolor sit amet consectetur, adipisicing elit.</li><li>Consectetur dicta dolor sit ,adipisicing est.</li><li>Voluptatem iure dolor sit amet consectetur ut.</li><li>Facere, adipisicing soluta.</li><li>Dolor ipsum dolor sit amet voluptatem, adipisicing odio.</li></ol><p>Ipsum est soluta ullam dolorum dicta eum ducimus molestiae ratione! Possimus. Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ullam magnam <strong>facere voluptatem!&nbsp;</strong>&nbsp;</p><p>Optio ut, nobis debitis odio iure beatae! Ipsum est soluta ullam dolorum dicta eum ducimus molestiae ratione! Possimus.&nbsp;</p>', 1, '', '2023-05-02 11:03:50', '2023-05-02 11:03:50'),
(16, 'Example Title 2', 'example-title-2', 'Optio ut, nobis debitis odio iure beatae! Ipsum est soluta ullam dolorum dicta eum ducimus molestiae ratione! Possimus.', '14138962736_pexels-fireberrytech-2517406.jpg', 15, '<p style=\"margin-left:0px;\">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ullam magnam facere voluptatem! Optio ut, nobis debitis odio iure beatae! Ipsum est soluta ullam dolorum dicta eum ducimus molestiae ratione! Possimus.</p><p style=\"margin-left:0px;\">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ullam magnam facere voluptatem! Optio ut, nobis debitis odio iure beatae! Ipsum est soluta ullam dolorum dicta eum ducimus molestiae ratione! Possimus. Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ullam magnam facere voluptatem! &nbsp;</p><figure class=\"media\"><div data-oembed-url=\"https://youtu.be/3nQNiWdeH2Q\"><div style=\"position: relative; padding-bottom: 100%; height: 0; padding-bottom: 56.2493%;\"><iframe src=\"https://www.youtube.com/embed/3nQNiWdeH2Q\" style=\"position: absolute; width: 100%; height: 100%; top: 0; left: 0;\" frameborder=\"0\" allow=\"autoplay; encrypted-media\" allowfullscreen=\"\"></iframe></div></div></figure><p style=\"margin-left:0px;\">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ullam magnam facere voluptatem! &nbsp;</p><ul><li>Lorem ipsum dolor sit amet consectetur, adipisicing elit.</li><li>Consectetur dicta dolor sit ,adipisicing est.</li><li>Voluptatem iure dolor sit amet consectetur ut.</li><li>Facere, adipisicing soluta.</li><li>Dolor ipsum dolor sit amet voluptatem, adipisicing odio.</li></ul><p style=\"margin-left:0px;\">Ipsum est soluta ullam dolorum dicta eum ducimus molestiae ratione! Possimus. Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ullam magnam <strong>facere voluptatem!&nbsp;</strong>&nbsp;</p><blockquote><p style=\"margin-left:0px;\">Optio ut, nobis debitis odio iure beatae! Ipsum est soluta ullam dolorum dicta eum ducimus molestiae ratione! Possimus.&nbsp;</p></blockquote>', 2, '', '2023-05-02 11:08:38', '2023-05-02 11:08:38'),
(17, 'Example Title 3', 'example-title-3', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ullam magnam facere voluptatem! Optio ut, nobis debitis odio iure beatae! Ipsum est soluta ullam dolorum dicta eum ducimus molestiae ratione! Possimus.\r\n', '70331666764_pexels-yuting-gao-1567069.jpg', 16, '<h2 style=\"margin-left:0px;\">Heading 2</h2><p style=\"margin-left:0px;\">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ullam magnam facere voluptatem! Optio ut, nobis debitis odio iure beatae! Ipsum est soluta ullam dolorum dicta eum ducimus molestiae ratione! Possimus.</p><p style=\"margin-left:0px;\">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ullam magnam facere voluptatem! <u>Optio ut, nobis debitis odio iure beatae!</u> Ipsum est soluta ullam dolorum dicta eum ducimus molestiae ratione! Possimus. Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ullam magnam facere voluptatem! &nbsp;</p><figure class=\"image\"><img src=\"https://www.bmdcode.dev/resume-template/item/resume-v1/image/49218576764_pexels-zukiman-mohamad-22185.jpg\"></figure><h3 style=\"margin-left:0px;\">Heading 2</h3><p style=\"margin-left:0px;\">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ullam magnam facere voluptatem! &nbsp;</p><ol><li>Lorem ipsum dolor sit amet consectetur, adipisicing elit.</li><li>Consectetur dicta dolor sit ,adipisicing est.</li><li>Voluptatem iure dolor sit amet consectetur ut.</li><li>Facere, adipisicing soluta.</li><li>Dolor ipsum dolor sit amet voluptatem, adipisicing odio.</li></ol><p style=\"margin-left:0px;\">Ipsum est soluta ullam dolorum dicta eum ducimus molestiae ratione! Possimus. Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ullam magnam <strong>facere voluptatem!&nbsp;</strong>&nbsp;</p><p style=\"margin-left:0px;\">Optio ut, nobis debitis odio iure beatae! Ipsum est soluta ullam dolorum dicta eum ducimus molestiae ratione! Possimus.&nbsp;</p>', 3, '', '2023-05-02 11:12:18', '2023-05-02 11:12:18'),
(18, 'Example Title 4', 'example-title-4', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ullam magnam facere voluptatem! Optio ut, nobis debitis odio iure beatae! Ipsum est soluta ullam dolorum dicta eum ducimus molestiae ratione! Possimus.\r\n', '19313073626_pexels-jonathan-clark-6061494.jpg', 17, '<p style=\"margin-left:0px;\">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ullam magnam facere voluptatem! Optio ut, nobis debitis odio iure beatae! Ipsum est soluta ullam dolorum dicta eum ducimus molestiae ratione! Possimus.</p><p style=\"margin-left:0px;\">Lorem ipsum dolor sit amet consectetur, adipisicing elit. <u>Ullam magnam facere voluptatem!</u> Optio ut, nobis debitis odio iure beatae! Ipsum est soluta ullam dolorum dicta eum ducimus molestiae ratione! Possimus. Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ullam magnam facere voluptatem! &nbsp;</p><figure class=\"image\"><img src=\"https://www.bmdcode.dev/resume-template/item/resume-v1/image/56060838564_pexels-marcin-dampc-5595518.jpg\"></figure><p style=\"margin-left:0px;\">Lorem ipsum dolor sit amet consectetur, adipisicing elit. <span style=\"color:hsl(30,75%,60%);\">Ullam magnam facere voluptatem! &nbsp;</span></p><ul style=\"list-style-type:circle;\"><li>Lorem ipsum dolor sit amet consectetur, adipisicing elit.</li><li>Consectetur dicta dolor sit ,adipisicing est.</li><li>Voluptatem iure dolor sit amet consectetur ut.</li><li>Facere, adipisicing soluta.</li><li>Dolor ipsum dolor sit amet voluptatem, adipisicing odio.</li></ul><p style=\"margin-left:0px;\">Ipsum est soluta ullam dolorum dicta eum ducimus molestiae ratione! Possimus. Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ullam magnam <strong>facere voluptatem!&nbsp;</strong>&nbsp;</p><p style=\"margin-left:0px;\">Optio ut, nobis debitis odio iure beatae! Ipsum est soluta ullam dolorum dicta eum ducimus molestiae ratione! Possimus.&nbsp;</p>', 5, '', '2023-05-02 11:18:29', '2023-05-02 11:18:29'),
(19, 'Example Title 5', 'example-title-5', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ullam magnam facere voluptatem! Optio ut, nobis debitis odio iure beatae! Ipsum est soluta ullam dolorum dicta eum ducimus molestiae ratione! Possimus.\r\n', '17144009886-pexels-brady-knoll-5409751.jpg', 16, '<h2 style=\"margin-left:0px;\">Heading 2</h2><p style=\"margin-left:0px;\">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ullam magnam facere voluptatem! Optio ut, nobis debitis odio iure beatae! Ipsum est soluta ullam dolorum dicta eum ducimus molestiae ratione! Possimus.</p><p style=\"margin-left:0px;\">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ullam magnam facere voluptatem! Optio ut, nobis debitis odio iure beatae! Ipsum est soluta ullam dolorum dicta eum ducimus molestiae ratione! Possimus. Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ullam magnam facere voluptatem! &nbsp;</p><figure class=\"media\"><div data-oembed-url=\"https://youtu.be/WxWIFYEnQFU\"><div style=\"position: relative; padding-bottom: 100%; height: 0; padding-bottom: 56.2493%;\"><iframe src=\"https://www.youtube.com/embed/WxWIFYEnQFU\" style=\"position: absolute; width: 100%; height: 100%; top: 0; left: 0;\" frameborder=\"0\" allow=\"autoplay; encrypted-media\" allowfullscreen=\"\"></iframe></div></div></figure><p style=\"margin-left:0px;\">Lorem ipsum dolor sit amet consectetur, adipisicing elit. <span style=\"color:rgb(230,153,77);\">Ullam magnam facere voluptatem! &nbsp;</span></p><h3 style=\"margin-left:0px;\">Heading 3</h3><p style=\"margin-left:0px;\">Ipsum est soluta ullam dolorum dicta eum ducimus molestiae ratione! Possimus. <s>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ullam magnam facere voluptatem!</s></p><p style=\"margin-left:0px;\">Optio ut, nobis debitis odio iure beatae! Ipsum est soluta ullam dolorum dicta eum ducimus molestiae ratione! Possimus.&nbsp;</p>', 4, '', '2023-05-02 11:23:50', '2023-05-02 11:23:50');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(500) NOT NULL,
  `category_url` varchar(500) NOT NULL,
  `category_description` text NOT NULL,
  `category_image` varchar(500) NOT NULL,
  `category_type` varchar(500) NOT NULL,
  `category_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`, `category_url`, `category_description`, `category_image`, `category_type`, `category_date`) VALUES
(12, 'City', 'city', 'City photography', '37310122164_pexels-pixabay-236451.jpg', 'portfolio', '2023-05-01 18:06:15'),
(13, 'Nature', 'nature', 'Nature photography', '19384485106_pexels-tatiana-syrikova-3933881.jpg', 'portfolio', '2023-05-01 18:06:51'),
(14, 'Cars', 'cars', 'Cars photography', '23829026164-pexels-adrian-newell-7537128.jpg', 'portfolio', '2023-05-01 18:07:25'),
(15, 'Portrait', 'portrait', 'Portrait photography', '13077442616_pexels-fireberrytech-2517406.jpg', 'blog', '2023-05-01 18:08:16'),
(16, 'Sky', 'sky', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ullam magnam facere voluptatem! Optio ut, nobis debitis odio iure beatae! Ipsum est soluta ullam dolorum dicta eum ducimus molestiae ratione! Possimus.\r\n', '62456580564_pexels-frans-van-heerden-624015.jpg', 'blog', '2023-05-02 11:04:42'),
(17, 'Cars', 'cars', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ullam magnam facere voluptatem! Optio ut, nobis debitis odio iure beatae! Ipsum est soluta ullam dolorum dicta eum ducimus molestiae ratione! Possimus.\r\n', '15393710506_pexels-jonathan-clark-6061494.jpg', 'blog', '2023-05-02 11:14:47');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `comments`
--

CREATE TABLE `comments` (
  `comment_id` int(11) NOT NULL,
  `comment_name` varchar(500) NOT NULL,
  `comment_email` varchar(500) NOT NULL,
  `comment_content` text NOT NULL,
  `comment_status` int(1) NOT NULL,
  `comment_reply` int(1) NOT NULL,
  `reply_content` text NOT NULL,
  `post_id` int(11) NOT NULL,
  `post_type` varchar(500) NOT NULL,
  `comment_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `comments`
--

INSERT INTO `comments` (`comment_id`, `comment_name`, `comment_email`, `comment_content`, `comment_status`, `comment_reply`, `reply_content`, `post_id`, `post_type`, `comment_date`) VALUES
(41, 'John Doe', 'example@gmail.com', 'Really great photo. 👏', 1, 0, '', 90, 'project', '2023-05-02 11:36:44'),
(42, 'Vernon Nichols', 'example@gmail.com', 'What a beautiful sight.', 1, 0, '', 88, 'project', '2023-05-02 11:38:33'),
(43, 'Cliff Gordon', 'example@gmail.com', 'I can smell the wind rustling and the pine trees. That\'s real peace.', 3, 0, '', 85, 'project', '2023-05-02 11:40:48'),
(44, 'Takagi Toshiaki', 'example@gmail.com', 'Another perfect sunset 🤙', 1, 0, '', 85, 'project', '2023-05-02 11:42:40'),
(45, 'Mori Kumiko', 'example@gmail.com', 'Perfect..', 1, 0, '', 81, 'project', '2023-05-02 11:44:04'),
(46, 'Chanda Shukla', 'example@gmail.com', 'Nice car', 1, 0, '', 86, 'project', '2023-05-02 11:47:31'),
(47, 'B.M.D', 'example@gmail.com', 'My dream car.', 3, 0, '', 79, 'project', '2023-05-02 11:48:51');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `daily_analytics`
--

CREATE TABLE `daily_analytics` (
  `interaction_id` int(11) NOT NULL,
  `read_count` int(11) NOT NULL,
  `visitor_count` int(11) NOT NULL,
  `comment_count` int(11) NOT NULL,
  `interaction_day` date NOT NULL DEFAULT current_timestamp(),
  `interaction_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `daily_analytics`
--

INSERT INTO `daily_analytics` (`interaction_id`, `read_count`, `visitor_count`, `comment_count`, `interaction_day`, `interaction_date`) VALUES
(26, 0, 0, 0, '2023-05-05', '2023-05-06 10:06:50'),
(27, 0, 0, 0, '2023-05-07', '2023-05-07 15:26:31');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `messages`
--

CREATE TABLE `messages` (
  `message_id` int(11) NOT NULL,
  `message_name` varchar(500) NOT NULL,
  `message_email` varchar(500) NOT NULL,
  `message_content` text NOT NULL,
  `message_read` int(11) NOT NULL,
  `message_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `messages`
--

INSERT INTO `messages` (`message_id`, `message_name`, `message_email`, `message_content`, `message_read`, `message_date`) VALUES
(33, 'Swarna Sengupta', 'example@gmail.com', 'This is the first test message', 0, '2023-05-02 11:51:12'),
(35, 'Annaliesa Köhler', 'example@gmail.com', 'This is the second test message', 0, '2023-05-02 11:51:54'),
(36, 'Adelhard Busch', 'example@gmail.com', 'This is the third test message', 1, '2023-05-02 11:52:34'),
(37, 'Brigitte Boesch', 'example@gmail.com', 'This is the fourth test message', 0, '2023-05-02 11:53:13');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `projects`
--

CREATE TABLE `projects` (
  `project_id` int(11) NOT NULL,
  `project_title` varchar(500) NOT NULL,
  `project_url` varchar(500) NOT NULL,
  `project_image` varchar(500) NOT NULL,
  `project_description` text NOT NULL,
  `project_category` int(11) NOT NULL,
  `project_read` int(11) NOT NULL,
  `project_tag` text NOT NULL,
  `project_upload` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `projects`
--

INSERT INTO `projects` (`project_id`, `project_title`, `project_url`, `project_image`, `project_description`, `project_category`, `project_read`, `project_tag`, `project_upload`) VALUES
(78, 'Example Title 1', 'example-title-1', '16275101956_pexels-vlad-alexandru-popa-1402787.jpg', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Minus impedit quidem, harum hic porro nemo ratione ut vero? Soluta, odio? Pariatur aliquid iusto fuga at amet odit assumenda maxime temporibus?\r\n', 14, 2, '', '2023-05-01 18:11:09'),
(79, 'Example Title 2', 'example-title-2', '12796370696-pexels-jonathan-clark-6061494.jpg', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Minus impedit quidem, harum hic porro nemo ratione ut vero? Soluta, odio? Pariatur aliquid iusto fuga at amet odit assumenda maxime temporibus?\r\n', 14, 4, '', '2023-05-01 18:11:34'),
(80, 'Example Title 3', 'example-title-3', '58327465964_pexels-matthis-volquardsen-2350511.jpg', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Minus impedit quidem, harum hic porro nemo ratione ut vero? Soluta, odio? Pariatur aliquid iusto fuga at amet odit assumenda maxime temporibus?\r\n', 12, 0, '', '2023-05-01 18:12:01'),
(81, 'Example Title 4', 'example-title-4', '13659667226_pexels-adrian-lang-2825369.jpg', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Minus impedit quidem, harum hic porro nemo ratione ut vero? Soluta, odio? Pariatur aliquid iusto fuga at amet odit assumenda maxime temporibus?\r\n', 13, 1, '', '2023-05-01 18:13:05'),
(82, 'Example Title 5', 'example-title-5', '42398075164_pexels-dreamlens-production-1775777.jpg', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Minus impedit quidem, harum hic porro nemo ratione ut vero? Soluta, odio? Pariatur aliquid iusto fuga at amet odit assumenda maxime temporibus?\r\n', 13, 1, '', '2023-05-01 18:13:22'),
(83, 'Example Title 6', 'example-title-6', '15042498236_pexels-arpan-parikh-8905037.jpg', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ullam magnam facere voluptatem! Optio ut, nobis debitis odio iure beatae! Ipsum est soluta ullam dolorum dicta eum ducimus molestiae ratione! Possimus.\r\n', 12, 1, '', '2023-05-02 10:40:03'),
(84, 'Example Title 7', 'example-title-7', '15272163956_pexels-mike-b-9735310.jpg', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ullam magnam facere voluptatem! Optio ut, nobis debitis odio iure beatae! Ipsum est soluta ullam dolorum dicta eum ducimus molestiae ratione! Possimus.\r\n', 14, 1, '', '2023-05-02 10:41:07'),
(85, 'Example Title 8', 'example-title-8', '19827087006_pexels-brady-knoll-5409751.jpg', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ullam magnam facere voluptatem! Optio ut, nobis debitis odio iure beatae! Ipsum est soluta ullam dolorum dicta eum ducimus molestiae ratione! Possimus.\r\n', 13, 2, '', '2023-05-02 10:42:20'),
(86, 'Example Title 9', 'example-title-9', '41902804264_pexels-marcin-dampc-5595518.jpg', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ullam magnam facere voluptatem! Optio ut, nobis debitis odio iure beatae! Ipsum est soluta ullam dolorum dicta eum ducimus molestiae ratione! Possimus.\r\n', 14, 3, '', '2023-05-02 10:43:15'),
(87, 'Example Title 10', 'example-title-10', '15032725006_pexels-frans-van-heerden-624015.jpg', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ullam magnam facere voluptatem! Optio ut, nobis debitis odio iure beatae! Ipsum est soluta ullam dolorum dicta eum ducimus molestiae ratione! Possimus.\r\n', 13, 3, '', '2023-05-02 10:43:51'),
(88, 'Example Title 11', 'example-title-11', '14114489264_pexels-r-fera-2089799 (1).jpg', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ullam magnam facere voluptatem! Optio ut, nobis debitis odio iure beatae! Ipsum est soluta ullam dolorum dicta eum ducimus molestiae ratione! Possimus.\r\n', 13, 2, '', '2023-05-02 10:54:56'),
(89, ' Example Title 12', 'example-title-12', '20134059886_pexels-jeremy-bishop-2923595.jpg', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ullam magnam facere voluptatem! Optio ut, nobis debitis odio iure beatae! Ipsum est soluta ullam dolorum dicta eum ducimus molestiae ratione! Possimus.\r\n', 13, 2, '', '2023-05-02 10:56:22'),
(90, 'Example Title 13', 'example-title-13', '16289329606_pexels-zukiman-mohamad-22185.jpg', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ullam magnam facere voluptatem! Optio ut, nobis debitis odio iure beatae! Ipsum est soluta ullam dolorum dicta eum ducimus molestiae ratione! Possimus.\r\n', 13, 6, '', '2023-05-02 10:59:08');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `project_categories`
--

CREATE TABLE `project_categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(500) NOT NULL,
  `category_url` varchar(500) NOT NULL,
  `category_description` text NOT NULL,
  `category_image` varchar(500) NOT NULL,
  `category_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `project_categories`
--

INSERT INTO `project_categories` (`category_id`, `category_name`, `category_url`, `category_description`, `category_image`, `category_date`) VALUES
(1, 'Cars', 'cars', 'All Post Cars', 'asd.jpg', '2023-04-02 15:56:59'),
(2, 'Sunset', 'sunset', 'All Post Sunset', 'asd.jpg', '2023-04-02 15:56:59'),
(3, 'Dark', 'dark', 'All Post Dark', 'asd.jpg', '2023-04-02 15:56:59'),
(4, 'Portre', 'portre', 'All Post Portre', 'asd.jpg', '2023-04-02 15:56:59');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `services`
--

CREATE TABLE `services` (
  `service_id` int(11) NOT NULL,
  `service_name` varchar(500) NOT NULL,
  `service_description` varchar(500) NOT NULL,
  `service_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `services`
--

INSERT INTO `services` (`service_id`, `service_name`, `service_description`, `service_date`) VALUES
(15, 'Editing', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Minus impedit quidem, harum hic porro nemo ratione ut vero? Soluta, odio? Pariatur aliquid iusto fuga at amet odit assumenda maxime temporibus?', '2023-05-01 17:55:22'),
(16, 'Marketing', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Minus impedit quidem, harum hic porro nemo ratione ut vero?  ', '2023-05-01 17:56:11'),
(17, 'Illustrator', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Soluta, odio? Pariatur aliquid iusto fuga at amet odit assumenda maxime temporibus?', '2023-05-01 17:56:45'),
(20, 'Nature Photographer', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Minus impedit quidem, harum hic porro nemo ratione ut vero? Soluta, odio? Pariatur aliquid iusto.', '2023-05-01 18:03:38');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `skills`
--

CREATE TABLE `skills` (
  `skill_id` int(11) NOT NULL,
  `skill_name` varchar(500) NOT NULL,
  `skill_percent` int(11) NOT NULL,
  `skill_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `skills`
--

INSERT INTO `skills` (`skill_id`, `skill_name`, `skill_percent`, `skill_date`) VALUES
(37, 'Photoshop', 96, '2023-05-01 17:41:46'),
(38, 'Lightroom', 86, '2023-05-01 17:42:08'),
(42, 'Color Balance', 78, '2023-05-01 18:01:06'),
(43, 'Lighting', 81, '2023-05-01 18:01:18'),
(44, 'Marketing', 66, '2023-05-01 18:01:55'),
(45, 'Illustrator', 72, '2023-05-01 18:02:14');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `socials`
--

CREATE TABLE `socials` (
  `social_id` int(11) NOT NULL,
  `social_name` varchar(100) NOT NULL,
  `social_url` varchar(100) NOT NULL,
  `social_logo` varchar(100) NOT NULL,
  `social_status` int(11) NOT NULL,
  `socil_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `socials`
--

INSERT INTO `socials` (`social_id`, `social_name`, `social_url`, `social_logo`, `social_status`, `socil_date`) VALUES
(1, 'Twitter', 'twitter', 'twitter.svg', 1, '2023-04-04 03:33:23'),
(2, 'Pinterest', 'pinterest', 'pinterest.svg', 1, '2023-04-04 03:33:23'),
(3, 'Whatsapp', 'whatsapp', 'whatsapp.svg', 1, '2023-04-04 03:33:23');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `website_admin`
--

CREATE TABLE `website_admin` (
  `ad_id` int(5) NOT NULL,
  `ad_name` varchar(100) NOT NULL,
  `ad_url` varchar(100) NOT NULL,
  `ad_description` text NOT NULL,
  `ad_job` varchar(500) NOT NULL,
  `ad_image` varchar(100) NOT NULL,
  `ad_email` varchar(100) NOT NULL,
  `ad_password` varchar(100) NOT NULL,
  `ad_session` varchar(100) NOT NULL,
  `ad_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `website_admin`
--

INSERT INTO `website_admin` (`ad_id`, `ad_name`, `ad_url`, `ad_description`, `ad_job`, `ad_image`, `ad_email`, `ad_password`, `ad_session`, `ad_date`) VALUES
(1, 'John Doe', 'baris-m-dinler', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Minus impedit quidem, harum hic porro nemo ratione ut vero? Soluta, odio? Pariatur aliquid iusto fuga at amet odit assumenda maxime temporibus? Lorem ipsum dolor sit amet, consectetur adipisicing elit. Minus impedit quidem, harum hic porro nemo ratione ut vero? Soluta, odio? Pariatur aliquid iusto fuga at amet odit assumenda maxime temporibus?\r\n\r\n', 'Photographer & Editor', '147994_pexels-thiago-2410565.jpg', 'admin@gmail.com', 'adcd7048512e64b48da55b027577886ee5a36350', '6947d52979119b8d073b9826f29f6920', '2023-04-03 01:23:04');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `website_config`
--

CREATE TABLE `website_config` (
  `ws_id` int(5) NOT NULL,
  `ws_icon` varchar(500) NOT NULL,
  `ws_background` varchar(500) NOT NULL,
  `ws_theme` varchar(100) NOT NULL,
  `ws_theme_text` varchar(100) NOT NULL,
  `ws_dwnld_btn` int(11) NOT NULL,
  `ws_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `website_config`
--

INSERT INTO `website_config` (`ws_id`, `ws_icon`, `ws_background`, `ws_theme`, `ws_theme_text`, `ws_dwnld_btn`, `ws_date`) VALUES
(1, '166858_4474249.png', 'asddd.jpg', '#00bfff', '#ffffff', 1, '2023-04-02 00:04:58');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `website_contact`
--

CREATE TABLE `website_contact` (
  `contact_id` int(11) NOT NULL,
  `contact_description` text NOT NULL,
  `contact_addres` varchar(500) NOT NULL,
  `contact_phone` varchar(500) NOT NULL,
  `contact_mail` varchar(500) NOT NULL,
  `contact_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `website_contact`
--

INSERT INTO `website_contact` (`contact_id`, `contact_description`, `contact_addres`, `contact_phone`, `contact_mail`, `contact_date`) VALUES
(1, 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Repellat delectus provident ex. Tenetur quasi quos dolore molestiae porro optio nemo fuga atque maxime. Odio vero hic, ad laudantium dignissimos iste.', 'Los Angeles', '30 123 456 7890', 'example@gmail.com', '2023-04-02 23:59:39');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `website_social`
--

CREATE TABLE `website_social` (
  `social_id` int(11) NOT NULL,
  `social_name` varchar(500) NOT NULL,
  `social_url` varchar(500) NOT NULL,
  `social_logo` varchar(500) NOT NULL,
  `social_status` int(11) NOT NULL,
  `social_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `website_social`
--

INSERT INTO `website_social` (`social_id`, `social_name`, `social_url`, `social_logo`, `social_status`, `social_date`) VALUES
(19, 'youtube', 'https://www.youtube.com/', 'youtube.svg', 1, '2023-05-02 19:18:50'),
(20, 'reddit', 'https://www.reddit.com/', 'reddit.svg', 1, '2023-05-02 19:18:58'),
(22, 'twitter', 'https://www.twitter.com/', 'twitter.svg', 1, '2023-05-02 19:19:32'),
(23, 'facebook', 'https://www.facebook.com/', 'facebook.svg', 1, '2023-05-02 19:19:39'),
(24, 'instagram', 'https://www.instagram.com/', 'instagram.svg', 1, '2023-05-02 19:19:49');

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`blog_id`);

--
-- Tablo için indeksler `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Tablo için indeksler `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`comment_id`);

--
-- Tablo için indeksler `daily_analytics`
--
ALTER TABLE `daily_analytics`
  ADD PRIMARY KEY (`interaction_id`);

--
-- Tablo için indeksler `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`message_id`);

--
-- Tablo için indeksler `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`project_id`);

--
-- Tablo için indeksler `project_categories`
--
ALTER TABLE `project_categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Tablo için indeksler `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`service_id`);

--
-- Tablo için indeksler `skills`
--
ALTER TABLE `skills`
  ADD PRIMARY KEY (`skill_id`);

--
-- Tablo için indeksler `socials`
--
ALTER TABLE `socials`
  ADD PRIMARY KEY (`social_id`);

--
-- Tablo için indeksler `website_admin`
--
ALTER TABLE `website_admin`
  ADD PRIMARY KEY (`ad_id`);

--
-- Tablo için indeksler `website_config`
--
ALTER TABLE `website_config`
  ADD PRIMARY KEY (`ws_id`);

--
-- Tablo için indeksler `website_contact`
--
ALTER TABLE `website_contact`
  ADD PRIMARY KEY (`contact_id`);

--
-- Tablo için indeksler `website_social`
--
ALTER TABLE `website_social`
  ADD PRIMARY KEY (`social_id`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `blogs`
--
ALTER TABLE `blogs`
  MODIFY `blog_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- Tablo için AUTO_INCREMENT değeri `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Tablo için AUTO_INCREMENT değeri `comments`
--
ALTER TABLE `comments`
  MODIFY `comment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- Tablo için AUTO_INCREMENT değeri `daily_analytics`
--
ALTER TABLE `daily_analytics`
  MODIFY `interaction_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- Tablo için AUTO_INCREMENT değeri `messages`
--
ALTER TABLE `messages`
  MODIFY `message_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- Tablo için AUTO_INCREMENT değeri `projects`
--
ALTER TABLE `projects`
  MODIFY `project_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=91;

--
-- Tablo için AUTO_INCREMENT değeri `project_categories`
--
ALTER TABLE `project_categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Tablo için AUTO_INCREMENT değeri `services`
--
ALTER TABLE `services`
  MODIFY `service_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Tablo için AUTO_INCREMENT değeri `skills`
--
ALTER TABLE `skills`
  MODIFY `skill_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- Tablo için AUTO_INCREMENT değeri `socials`
--
ALTER TABLE `socials`
  MODIFY `social_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Tablo için AUTO_INCREMENT değeri `website_admin`
--
ALTER TABLE `website_admin`
  MODIFY `ad_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Tablo için AUTO_INCREMENT değeri `website_config`
--
ALTER TABLE `website_config`
  MODIFY `ws_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Tablo için AUTO_INCREMENT değeri `website_contact`
--
ALTER TABLE `website_contact`
  MODIFY `contact_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Tablo için AUTO_INCREMENT değeri `website_social`
--
ALTER TABLE `website_social`
  MODIFY `social_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
