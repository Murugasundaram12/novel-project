-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 17, 2026 at 12:57 PM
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
-- Database: `novelproject`
--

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
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `lang_id` int(11) NOT NULL DEFAULT 1,
  `name` varchar(255) DEFAULT NULL,
  `name_slug` varchar(255) DEFAULT NULL,
  `parent_id` int(11) NOT NULL DEFAULT 0,
  `description` varchar(500) DEFAULT NULL,
  `keywords` varchar(500) DEFAULT NULL,
  `color` varchar(255) DEFAULT NULL,
  `block_type` varchar(255) DEFAULT NULL,
  `category_order` int(11) NOT NULL DEFAULT 0,
  `show_at_homepage` tinyint(4) NOT NULL DEFAULT 1,
  `show_on_menu` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `lang_id`, `name`, `name_slug`, `parent_id`, `description`, `keywords`, `color`, `block_type`, `category_order`, `show_at_homepage`, `show_on_menu`, `created_at`, `updated_at`) VALUES
(2, 1, 'சுஜா சந்திரன் ஆன் கோயிங்', 'romantic-novel', 0, 'Romantic tamil novels', 'Tamil Romantic comedy novels', '#f208ae', NULL, 2, 0, 1, '2026-11-07 01:19:35', '2026-11-17 06:23:05'),
(3, 1, 'தொடர்கதைகள்', 'thodar-kathaigal', 0, 'வாராந்திர தமிழ் மெகா தொடர்கதைகள் மற்றும் புதிய அத்தியாயங்கள்.', 'தொடர்கதைகள், tamil serial stories, novels online', '#8b5cf6', 'block-1', 1, 1, 1, '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(4, 1, 'ஆன்-கோயிங் கதைகள் (Ongoing)', 'ongoing-stories', 3, 'தற்போது விறுவிறுப்பாக வெளிவரும் தொடர்கள்.', 'ongoing serials, tamil novels', '#8b5cf6', NULL, 1, 0, 1, '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(5, 1, 'முழு கதைகள் (Completed)', 'completed-stories', 3, 'முழுமையாக முடிவடைந்த நாவல்களின் தொகுப்பு.', 'completed stories', '#8b5cf6', NULL, 2, 0, 1, '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(6, 1, 'வரலாற்று நாவல்கள்', 'historical-novels', 0, 'சோழ, பாண்டிய, சேர சாம்ராஜ்யங்களின் வீரமும் தியாகமும் நிறைந்த வரலாற்று புதினங்கள்.', 'வரலாற்று நாவல்கள், ponniyin selvan, historical epics', '#10b981', 'block-2', 2, 1, 1, '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(7, 1, 'சோழர் வரலாறு & காவியங்கள்', 'chola-history', 6, 'சோழ பேரரசு, பொன்னியின் செல்வன் மற்றும் வந்தியத்தேவன் சாகசங்கள்.', 'chola history, ponniyin selvan', '#10b981', NULL, 1, 0, 1, '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(8, 1, 'பாண்டியர் சாம்ராஜ்யம்', 'pandya-history', 6, 'மதுரை மாநகர வீர காவியங்கள் மற்றும் பாண்டிய மன்னர்களின் வரலாறு.', 'pandya dynasty', '#10b981', NULL, 2, 0, 1, '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(9, 1, 'காதல் நாவல்கள்', 'romance-novels', 0, 'மனதை வருடும் மென்மையான உணர்வுபூர்வமான காதல் மற்றும் குடும்ப கதைகள்.', 'காதல் நாவல்கள், romance, love stories', '#f43f5e', 'block-3', 3, 1, 1, '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(10, 1, 'இளமை காதல் (Youth Romance)', 'youth-romance', 9, 'கல்லூரி வாழ்க்கை, நவீன காதல் மற்றும் எதிர்பாராத திருப்பங்கள்.', 'youth romance, modern love', '#f43f5e', NULL, 1, 0, 1, '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(11, 1, 'குடும்ப பந்தங்கள் (Family Drama)', 'family-drama', 9, 'குடும்ப உறவுகளின் பாசப் போராட்டங்கள்.', 'family drama', '#f43f5e', NULL, 2, 0, 1, '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(12, 1, 'மர்மம் & துப்பறியும் புதினம்', 'thriller-novels', 0, 'மூச்சுமுட்டும் சஸ்பென்ஸ், கிரைம் திரில்லர் மற்றும் மர்மப் புதிர்கள்.', 'suspense, crime thriller, mystery novels', '#06b6d4', 'block-4', 4, 1, 1, '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(13, 1, 'துப்பறியும் கதைகள் (Detective)', 'detective-stories', 12, 'நுணுக்கமான குற்ற ஆய்வுகள் மற்றும் துப்பறியும் கதைகள்.', 'detective stories', '#06b6d4', NULL, 1, 0, 1, '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(14, 1, 'மல்டிமீடியா & வினாடி வினா', 'multimedia-specials', 0, 'வீடியோ ஆவணங்கள், குரல்வழி ஆடியோ நாவல்கள் மற்றும் வாசகர் வினாடி வினா போட்டிகள்.', 'video, audio, quiz, multimedia novels', '#f59e0b', 'block-5', 5, 1, 1, '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(15, 1, 'வீடியோ தொடர்கள் (Video Series)', 'video-series', 14, 'வரலாற்று விளக்க வீடியோக்கள் மற்றும் ஆவணப்படங்கள்.', 'video series', '#f59e0b', NULL, 1, 0, 1, '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(16, 1, 'ஆடியோ நாவல்கள் (Audiobooks)', 'audio-novels', 14, 'குரல் வடிவில் முழு அத்தியாயங்கள்.', 'audiobooks', '#f59e0b', NULL, 2, 0, 1, '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(17, 1, 'வாசகர் வினாடி வினா (Trivia & Quiz)', 'reader-quiz', 14, 'நாவல்கள் மற்றும் தமிழ் வரலாறு பற்றிய சுவாரஸ்ய வினாடி வினா.', 'tamil quiz, trivia', '#f59e0b', NULL, 3, 0, 1, '2026-11-16 23:56:41', '2026-11-16 23:56:41');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `parent_id` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `post_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `comment` text NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `like_count` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `parent_id`, `post_id`, `user_id`, `name`, `email`, `comment`, `ip_address`, `like_count`, `status`, `created_at`, `updated_at`) VALUES
(1, 0, 2, 1, 'admin', 'admin@gmail.com', 'gffdgfdgfgggdfgfgfdgfd', '127.0.0.1', 0, 1, '2026-11-11 23:52:44', '2026-11-11 23:52:44'),
(2, 0, 2, 3, 'tharik', 'tharik@gmail.com', 'nice article', '127.0.0.1', 0, 1, '2026-11-11 23:54:47', '2026-11-11 23:54:47'),
(3, 0, 2, 1, 'admin', 'admin@gmail.com', 'test test', '127.0.0.1', 0, 1, '2026-11-11 23:57:27', '2026-11-11 23:57:27'),
(4, 0, 2, 0, 'ajis', 'ajis@gmail.com', 'nice tharik ajis test', '127.0.0.1', 0, 0, '2026-11-12 00:21:28', '2026-11-12 00:21:28'),
(5, 0, 3, NULL, 'சுந்தரராமன்', 'sundar.raman@example.com', 'அருமையான விளக்கம்! கல்கியின் எழுத்து நடைக்கு ஈடு இணையே இல்லை. வந்தியத்தேவனின் கதாபாத்திர அறிமுகம் மிக அழகாக வடிவமைக்கப்பட்டுள்ளது.', '127.0.0.1', 8, 1, '2026-11-15 07:53:56', '2026-11-17 04:53:56'),
(6, 5, 3, NULL, 'கவிதா லட்சுமி', 'kavitha.tamil@example.com', 'முற்றிலும் உண்மை சுந்தர் அவர்களே! அடுத்த அத்தியாயத்திற்காகவும் ஆவலுடன் காத்திருக்கிறேன்.', '127.0.0.1', 4, 1, '2026-11-15 09:53:56', '2026-11-17 04:53:56'),
(7, 0, 3, NULL, 'Rajesh Kumar', 'rajesh.kumar@example.com', 'Superb presentation! Reading this transported me right back to the Chola era at Veeranarayana lake.', '127.0.0.1', 6, 1, '2026-11-16 04:53:56', '2026-11-17 04:53:56'),
(8, 0, 3, NULL, 'தினேஷ் குமார்', 'dinesh.kumar@example.com', 'வணக்கம் அட்மின், இந்த தொடரை பிடிஎஃப் (PDF) வடிவில் டவுன்லோட் செய்ய வசதி செய்ய முடியுமா?', '127.0.0.1', 0, 0, '2026-11-16 22:53:56', '2026-11-17 04:53:56'),
(9, 0, 3, NULL, 'அருண் பிரகாஷ்', 'arun.prakash@example.com', 'ஆதித்த கரிகாலனின் மர்ம மரணம் பற்றிய அத்தியாயமும் இத்தளத்தில் வருமா? ஆவலுடன் காத்திருக்கிறேன்.', '127.0.0.1', 0, 0, '2026-11-17 00:53:56', '2026-11-17 04:53:56'),
(10, 0, 4, NULL, 'பிரியா லட்சுமி', 'priya.lakshmi@example.com', 'ஓவியங்களின் வண்ணங்களும், சிற்பங்களின் நுணுக்கங்களும் பிரமிக்க வைக்கின்றன! அருமையான தொகுப்பு.', '127.0.0.1', 11, 1, '2026-11-16 06:53:56', '2026-11-17 04:53:56'),
(11, 0, 4, NULL, 'விவேக்', 'vivek.chennai@example.com', 'இந்த அரிய புகைப்படங்களை ஹை-ரெசல்யூஷன் வடிவில் பெற வழி உள்ளதா?', '127.0.0.1', 0, 0, '2026-11-16 20:53:56', '2026-11-17 04:53:56'),
(12, 0, 5, NULL, 'சுரேஷ் பாபு', 'suresh.babu@example.com', 'தஞ்சை பெரிய கோவிலின் நிழல் பற்றிய அறிவியல் விளக்கம் மிக தெளிவாக புரிய வைத்தது. அருமையான வீடியோ ஆவணம்!', '127.0.0.1', 14, 1, '2026-11-16 18:53:56', '2026-11-17 04:53:56'),
(13, 12, 5, 1, 'சுஜா சந்திரன் (Admin)', 'admin@gmail.com', 'மிக்க நன்றி சுரேஷ்! அடுத்த வாரம் கங்கை கொண்ட சோழபுரம் வீடியோ பதிவும் வெளியாகும்.', '127.0.0.1', 5, 1, '2026-11-16 20:53:56', '2026-11-17 04:53:56'),
(14, 0, 5, NULL, 'Swetha Raman', 'swetha.raman@example.com', 'Can you also make a video exploring the secrets of Mamallapuram shore temples?', '127.0.0.1', 0, 0, '2026-11-17 01:53:56', '2026-11-17 04:53:56'),
(15, 0, 6, NULL, 'நவீன் குமார்', 'naveen.kumar@example.com', 'குரல் வளம் அற்புதம்! இரவு நேரத்தில் பயணம் செய்யும்போது கேட்டு ரசிக்க அருமையான ஆடியோ நாவல்.', '127.0.0.1', 9, 1, '2026-11-15 04:53:56', '2026-11-17 04:53:56'),
(16, 0, 6, NULL, 'சாந்தி', 'shanthi.madurai@example.com', 'அடுத்த பாகத்தை எப்போது பதிவேற்றம் செய்வீர்கள்? கதை மிகவும் சுவாரஸ்யமாக செல்கிறது.', '127.0.0.1', 0, 0, '2026-11-17 02:53:56', '2026-11-17 04:53:56'),
(17, 0, 9, NULL, 'அனிதா', 'anitha.salem@example.com', 'சுஜா சந்திரன் அவர்களின் நாவல்களுக்கே உரிய அழகான நடை! முதல் அத்தியாயமே மனதை தொட்டது.', '127.0.0.1', 7, 1, '2026-11-12 04:53:56', '2026-11-17 04:53:56'),
(18, 0, 9, NULL, 'கார்த்திக்', 'karthik.trichy@example.com', 'அடுத்த அத்தியாயத்தில் அஞ்சலி கார்த்திக்கிடம் என்ன சொல்லப் போகிறாள்? தெரிந்துகொள்ள ஆவலாக உள்ளேன்.', '127.0.0.1', 0, 0, '2026-11-17 03:53:56', '2026-11-17 04:53:56'),
(19, 0, 7, NULL, 'பாரதி ராஜா', 'bharathi.book@example.com', 'பட்டியலிடப்பட்டுள்ள 5 நாவல்களுமே தமிழ் வரலாற்று நாவல் உலகின் மணிமகுடங்கள். சாண்டில்யனின் யவன ராணியும் இதில் சேர்த்திருக்கலாம்.', '127.0.0.1', 15, 1, '2026-11-14 04:53:56', '2026-11-17 04:53:56'),
(20, 0, 7, NULL, 'சரவணன்', 'saravanan.chennai@example.com', 'இந்த புத்தகங்களை எங்கு வாங்கலாம் என்ற விவரங்களையும் இணைத்தால் வாசகர்களுக்கு உதவியாக இருக்கும்.', '127.0.0.1', 0, 0, '2026-11-16 23:53:56', '2026-11-17 04:53:56'),
(21, 0, 8, NULL, 'குருமூர்த்தி', 'guru.tamil@example.com', '3/3 மதிப்பெண்கள் எடுத்தேன்! மிக அருமையான வினாக்கள், இன்னும் கூடுதல் வினாக்களுடன் அடுத்த பகுதி வேண்டும்.', '127.0.0.1', 9, 1, '2026-11-16 04:53:56', '2026-11-17 04:53:56'),
(22, 0, 8, NULL, 'ஹேமமாலினி', 'hema.malini@example.com', 'சரியான விடைக்கு பச்சை நிறமும் தவறானதற்கு சிவப்பு நிறமும் உடனடியாக வருவது மிகவும் அருமையாக உள்ளது!', '127.0.0.1', 0, 0, '2026-11-17 01:53:56', '2026-11-17 04:53:56'),
(23, 0, 10, NULL, 'மணி செல்வம்', 'mani.selvam@example.com', 'எனக்கு வந்தியத்தேவன் முடிவு வந்தது! மிகச் சரியானது, நான் எப்போதுமே சாகசங்களை விரும்புபவன்.', '127.0.0.1', 12, 1, '2026-11-15 04:53:56', '2026-11-17 04:53:56'),
(24, 0, 10, NULL, 'மீனாட்சி', 'meena.s@example.com', 'இளைய பிராட்டி குந்தவை! நாவலில் எனக்கு மிகவும் பிடித்த கதாபாத்திரம் அதுதான். அருமையான வினாடி வினா வடிவமைப்பு.', '127.0.0.1', 8, 1, '2026-11-16 04:53:56', '2026-11-17 04:53:56'),
(25, 0, 10, NULL, 'ரமேஷ் பாபு', 'ramesh.user@example.com', 'நண்பர்களுடன் வாட்ஸ்அப்பில் பகிர்ந்து கொள்ள ஷேர் பட்டன் வைக்க முடியுமா?', '127.0.0.1', 0, 0, '2026-11-17 02:53:56', '2026-11-17 04:53:56');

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
-- Table structure for table `gallery_items`
--

CREATE TABLE `gallery_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `post_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(500) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(500) NOT NULL,
  `image_description` varchar(500) DEFAULT NULL,
  `item_order` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `gallery_items`
--

INSERT INTO `gallery_items` (`id`, `post_id`, `title`, `description`, `image_path`, `image_description`, `item_order`, `created_at`, `updated_at`) VALUES
(1, 4, '1. தஞ்சை பெரிய கோவில் விமானம் (Vimana Architecture)', 'ஒற்றைக் கல்லால் செதுக்கப்பட்ட 80 டன் எடை கொண்ட கும்பமும், வானுயர்ந்த பிரம்மாண்ட ராஜகோபுரமும்.', 'images/cards/card-01.jpg', NULL, 1, '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(2, 4, '2. சோழர் காலத்து சுவரோவியங்கள் (Ancient Frescoes)', 'மூலிகைக் கூட்டு வண்ணங்களால் வரையப்பட்ட ராஜராஜ சோழன் மற்றும் அவரது குரு கருவூர்தேவர் சித்திரம்.', 'images/cards/card-02.jpg', NULL, 2, '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(3, 4, '3. நடராஜர் வெண்கலத் திருமேனி (Chola Bronze Iconography)', 'அணுவின் இயக்கத்தை விவரிக்கும் ஆனந்த தாண்டவ நடராஜர் வெண்கலச் சிலை, உலகத் தரம் வாய்ந்த சிற்பக்கலைக்கு சான்று.', 'images/cards/card-03.jpg', NULL, 3, '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(4, 4, '4. கங்கை கொண்ட சோழபுரம் சிங்கம் குளம் (Lion Well)', 'ராஜேந்திர சோழன் கங்கை வரை சென்று வெற்றிவாகை சூடி அமைத்த கங்கை கொண்ட சோழபுரத்தின் அதிசய சிம்ம முகக் கிணறு.', 'images/carousel/carousel-01.png', NULL, 4, '2026-11-16 23:56:41', '2026-11-16 23:56:41');

-- --------------------------------------------------------

--
-- Table structure for table `general_settings`
--

CREATE TABLE `general_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `show_home_link` tinyint(4) NOT NULL DEFAULT 1,
  `menu_limit` int(11) NOT NULL DEFAULT 8,
  `comment_system` tinyint(4) NOT NULL DEFAULT 1,
  `comment_approval_system` tinyint(4) NOT NULL DEFAULT 1,
  `post_format_article` tinyint(4) NOT NULL DEFAULT 1,
  `post_format_gallery` tinyint(4) NOT NULL DEFAULT 1,
  `post_format_sorted_list` tinyint(4) NOT NULL DEFAULT 1,
  `post_format_video` tinyint(4) NOT NULL DEFAULT 1,
  `post_format_audio` tinyint(4) NOT NULL DEFAULT 1,
  `post_format_trivia_quiz` tinyint(4) NOT NULL DEFAULT 1,
  `post_format_personality_quiz` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `general_settings`
--

INSERT INTO `general_settings` (`id`, `show_home_link`, `menu_limit`, `comment_system`, `comment_approval_system`, `post_format_article`, `post_format_gallery`, `post_format_sorted_list`, `post_format_video`, `post_format_audio`, `post_format_trivia_quiz`, `post_format_personality_quiz`, `created_at`, `updated_at`) VALUES
(1, 1, 8, 1, 1, 1, 1, 1, 1, 1, 1, 1, '2026-11-07 03:06:35', '2026-11-17 06:22:27');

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
-- Table structure for table `media_images`
--

CREATE TABLE `media_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `file_name` varchar(500) NOT NULL,
  `file_path` varchar(1000) NOT NULL,
  `file_size` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `media_images`
--

INSERT INTO `media_images` (`id`, `user_id`, `file_name`, `file_path`, `file_size`, `created_at`, `updated_at`) VALUES
(1, 1, 'post_6aeef30e3832e.jpg', 'uploads/posts/post_6aeef30e3832e.jpg', '23.9 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(2, 1, 'post_6aeef3dc107c8.jpg', 'uploads/posts/post_6aeef3dc107c8.jpg', '23.9 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(3, 1, 'post_6afbea25ecec9.jpg', 'uploads/posts/post_6afbea25ecec9.jpg', '23.9 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(4, 1, 'post_6afbee1d4dc53.jpeg', 'uploads/posts/post_6afbee1d4dc53.jpeg', '21.8 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(5, 1, 'card-01.jpg', 'images/cards/card-01.jpg', '226.9 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(6, 1, 'card-02.jpg', 'images/cards/card-02.jpg', '161.5 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(7, 1, 'card-03.jpg', 'images/cards/card-03.jpg', '188.8 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(8, 1, 'chat.jpg', 'images/chat/chat.jpg', '70.7 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(9, 1, 'product-01.jpg', 'images/product/product-01.jpg', '7.3 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(10, 1, 'product-02.jpg', 'images/product/product-02.jpg', '10.6 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(11, 1, 'product-03.jpg', 'images/product/product-03.jpg', '6.2 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(12, 1, 'product-04.jpg', 'images/product/product-04.jpg', '4.2 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(13, 1, 'product-05.jpg', 'images/product/product-05.jpg', '3 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(14, 1, 'user-1.jpg', 'images/support/user-1.jpg', '9.6 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(15, 1, 'user-2.jpg', 'images/support/user-2.jpg', '8.3 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(16, 1, 'task.jpg', 'images/task/task.jpg', '74.1 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(17, 1, 'owner.jpg', 'images/user/owner.jpg', '148.8 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(18, 1, 'user-01.jpg', 'images/user/user-01.jpg', '18.1 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(19, 1, 'user-02.jpg', 'images/user/user-02.jpg', '9.3 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(20, 1, 'user-03.jpg', 'images/user/user-03.jpg', '12.6 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(21, 1, 'user-04.jpg', 'images/user/user-04.jpg', '9.3 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(22, 1, 'user-05.jpg', 'images/user/user-05.jpg', '7.5 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(23, 1, 'user-06.jpg', 'images/user/user-06.jpg', '7.2 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(24, 1, 'user-07.jpg', 'images/user/user-07.jpg', '5.3 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(25, 1, 'user-08.jpg', 'images/user/user-08.jpg', '4.6 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(26, 1, 'user-09.jpg', 'images/user/user-09.jpg', '5.2 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(27, 1, 'user-10.jpg', 'images/user/user-10.jpg', '5.3 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(28, 1, 'user-11.jpg', 'images/user/user-11.jpg', '4.8 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(29, 1, 'user-12.jpg', 'images/user/user-12.jpg', '5.1 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(30, 1, 'user-13.jpg', 'images/user/user-13.jpg', '4 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(31, 1, 'user-14.jpg', 'images/user/user-14.jpg', '4.8 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(32, 1, 'user-15.jpg', 'images/user/user-15.jpg', '5.9 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(33, 1, 'user-16.jpg', 'images/user/user-16.jpg', '5.2 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(34, 1, 'user-17.jpg', 'images/user/user-17.jpg', '10.4 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(35, 1, 'user-18.jpg', 'images/user/user-18.jpg', '9.6 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(36, 1, 'user-19.jpg', 'images/user/user-19.jpg', '8.7 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(37, 1, 'user-20.jpg', 'images/user/user-20.jpg', '8.5 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(38, 1, 'user-21.jpg', 'images/user/user-21.jpg', '8.3 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(39, 1, 'user-22.jpg', 'images/user/user-22.jpg', '4.4 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(40, 1, 'user-23.jpg', 'images/user/user-23.jpg', '4.6 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(41, 1, 'user-24.jpg', 'images/user/user-24.jpg', '4.7 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(42, 1, 'user-25.jpg', 'images/user/user-25.jpg', '4.9 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(43, 1, 'user-26.jpg', 'images/user/user-26.jpg', '5.7 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(44, 1, 'user-27.jpg', 'images/user/user-27.jpg', '5.3 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(45, 1, 'user-28.jpg', 'images/user/user-28.jpg', '4.6 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(46, 1, 'user-29.jpg', 'images/user/user-29.jpg', '5 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(47, 1, 'user-30.jpg', 'images/user/user-30.jpg', '4.3 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(48, 1, 'user-31.jpg', 'images/user/user-31.jpg', '3.5 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(49, 1, 'user-32.jpg', 'images/user/user-32.jpg', '5.1 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(50, 1, 'user-33.jpg', 'images/user/user-33.jpg', '5.1 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(51, 1, 'user-34.jpg', 'images/user/user-34.jpg', '14 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(52, 1, 'user-35.jpg', 'images/user/user-35.jpg', '12.6 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(53, 1, 'user-36.jpg', 'images/user/user-36.jpg', '13.4 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(54, 1, 'user-37.jpg', 'images/user/user-37.jpg', '11.8 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(55, 1, 'img-lg.png', 'images/ai/img-lg.png', '279.4 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(56, 1, 'img-md-1.png', 'images/ai/img-md-1.png', '64.6 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(57, 1, 'img-md-2.png', 'images/ai/img-md-2.png', '79.2 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(58, 1, 'video-thumb.png', 'images/ai/video-thumb.png', '408.4 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(59, 1, 'card-01.png', 'images/cards/card-01.png', '346.5 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(60, 1, 'card-02.png', 'images/cards/card-02.png', '262.1 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(61, 1, 'card-03.png', 'images/cards/card-03.png', '312.5 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(62, 1, 'carousel-01.png', 'images/carousel/carousel-01.png', '868.7 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(63, 1, 'carousel-02.png', 'images/carousel/carousel-02.png', '704.2 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(64, 1, 'carousel-03.png', 'images/carousel/carousel-03.png', '453 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(65, 1, 'carousel-04.png', 'images/carousel/carousel-04.png', '849 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(66, 1, 'image-01.png', 'images/grid-image/image-01.png', '1222.2 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(67, 1, 'image-02.png', 'images/grid-image/image-02.png', '321.6 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(68, 1, 'image-03.png', 'images/grid-image/image-03.png', '473.4 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(69, 1, 'image-04.png', 'images/grid-image/image-04.png', '204.2 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(70, 1, 'image-05.png', 'images/grid-image/image-05.png', '147.9 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(71, 1, 'image-06.png', 'images/grid-image/image-06.png', '80 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(72, 1, 'avatar-1.png', 'images/logistics/avatar-1.png', '4 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(73, 1, 'truck.png', 'images/logistics/truck.png', '27.9 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(74, 1, 'task.png', 'images/task/task.png', '142.9 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(75, 1, 'owner.png', 'images/user/owner.png', '8.5 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(76, 1, 'thumb-16.png', 'images/video-thumb/thumb-16.png', '118.7 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40'),
(77, 1, 'owner.webp', 'images/user/owner.webp', '0.7 KB', '2026-11-17 01:50:40', '2026-11-17 01:50:40');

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
(4, '2026_11_07_000001_create_categories_table', 2),
(5, '2026_11_07_000002_create_posts_and_comments_system_tables', 3),
(6, '2026_11_12_000001_create_roles_permissions_and_update_users_table', 4),
(7, '2026_11_12_000002_create_reactions_table', 5),
(8, '2026_11_12_000003_add_about_me_and_slug_to_users_table', 6),
(9, '2026_11_12_000004_add_social_accounts_to_users_table', 7),
(10, '2026_11_17_063704_add_show_item_numbers_and_gallery_fields', 8),
(11, '2026_11_17_071938_create_media_images_table', 9),
(12, '2026_11_17_081439_add_image_description_to_sorted_list_items_table', 10),
(13, '2026_11_17_084954_add_description_and_answer_format_to_post_quiz_questions_table', 11),
(14, '2026_11_17_110001_create_pages_table', 12),
(15, '2026_11_17_110002_add_navigation_settings_to_general_settings_table', 12);

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `lang_id` int(11) NOT NULL DEFAULT 1,
  `title` varchar(500) NOT NULL,
  `slug` varchar(500) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `keywords` varchar(500) DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `link` varchar(1000) DEFAULT NULL,
  `page_order` int(11) NOT NULL DEFAULT 1,
  `visibility` tinyint(4) NOT NULL DEFAULT 1,
  `parent_id` int(11) NOT NULL DEFAULT 0,
  `location` varchar(50) NOT NULL DEFAULT 'main',
  `page_type` varchar(50) NOT NULL DEFAULT 'page',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`id`, `lang_id`, `title`, `slug`, `description`, `keywords`, `content`, `link`, `page_order`, `visibility`, `parent_id`, `location`, `page_type`, `created_at`, `updated_at`) VALUES
(1, 1, 'எங்களைப் பற்றி (About Us)', 'about-us', 'தமிழ் நாவல்கள் ஹப் - தமிழ் இலக்கியத்தை டிஜிட்டல் தளத்தில் வாசகர்களிடம் கொண்டு சேர்க்கும் நவீன தளம்.', NULL, '<h3>தமிழ் நாவல்கள் ஹப் (Tamil Novels Hub) தளத்திற்கு வரவேற்கிறோம்!</h3>\n                <p>எமது தளம் தமிழ் எழுத்தாளர்களின் படைப்புகளை உலகெங்கும் உள்ள தமிழ் வாசகர்களுக்கு உயர்தர 3D வாசிப்பு அனுபவத்துடன் வழங்கும் நோக்கத்துடன் உருவாக்கப்பட்டுள்ளது.</p>\n                <p>வரலாற்று நாவல்கள், தொடர்கதைகள், காதல் மற்றும் உணர்வு நாவல்கள், கிரைம் திரில்லர் மற்றும் மல்டிமீடியா வினாடி வினாக்கள் என அனைத்து வடிவங்களையும் வாசகர்கள் ஒரே இடத்தில் வாசித்து மகிழலாம்.</p>', NULL, 3, 0, 0, 'main', 'page', '2026-11-17 06:21:04', '2026-11-17 06:23:05'),
(2, 1, 'தொடர்புக்கு (Contact Us)', 'contact-us', 'எங்களை தொடர்பு கொள்ள வேண்டிய முகவரி மற்றும் விவரங்கள்.', NULL, '<h3>எங்களை தொடர்பு கொள்ள:</h3>\n                <p>உங்கள் நாவல்கள், ஆலோசனைகள் அல்லது கருத்துக்களை எங்களுக்கு அனுப்ப விரும்பினால் கீழே உள்ள மின்னஞ்சல் வழியே தொடர்பு கொள்ளலாம்.</p>\n                <ul>\n                    <li><strong>மின்னஞ்சல்:</strong> contact@sujachandrannovels.com</li>\n                    <li><strong>வாட்ஸ்அப் உதவி:</strong> +91 98765 43210</li>\n                    <li><strong>நேரம்:</strong> திங்கள் - சனி (காலை 9:00 முதல் மாலை 6:00 வரை)</li>\n                </ul>', NULL, 7, 1, 0, 'main', 'page', '2026-11-17 06:21:04', '2026-11-17 06:21:04'),
(3, 1, 'நேரலை போட்டிகள் (Competitions)', 'competitions-hub', NULL, NULL, NULL, '/competitions', 8, 1, 0, 'main', 'link', '2026-11-17 06:21:04', '2026-11-17 06:21:04'),
(4, 1, 'எழுத்தாளர் களம் (Authors Hub)', 'authors-hub', NULL, NULL, NULL, '/authors', 9, 1, 0, 'main', 'link', '2026-11-17 06:21:04', '2026-11-17 06:21:04'),
(5, 2, 'About Us', 'about-us-en', 'Tamil Novels Hub - Premium 3D novel reading platform for readers worldwide.', NULL, '<h3>Welcome to Tamil Novels Hub</h3><p>We are a dedicated literary platform offering serials, historical epics, and interactive quizzes.</p>', NULL, 6, 1, 0, 'main', 'page', '2026-11-17 06:21:04', '2026-11-17 06:21:04'),
(6, 2, 'Contact Us', 'contact-us-en', 'Get in touch with Suja Chandran Novels team.', NULL, '<h3>Contact Support</h3><p>Email: contact@sujachandrannovels.com</p>', NULL, 7, 1, 0, 'main', 'page', '2026-11-17 06:21:04', '2026-11-17 06:21:04');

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
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `lang_id` int(11) NOT NULL DEFAULT 1,
  `title` varchar(500) NOT NULL,
  `title_slug` varchar(500) NOT NULL,
  `summary` text DEFAULT NULL,
  `keywords` varchar(500) DEFAULT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `subcategory_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL DEFAULT 1,
  `post_type` varchar(50) NOT NULL DEFAULT 'article',
  `content` longtext DEFAULT NULL,
  `image_big` varchar(500) DEFAULT NULL,
  `image_default` varchar(500) DEFAULT NULL,
  `image_slider` varchar(500) DEFAULT NULL,
  `image_mid` varchar(500) DEFAULT NULL,
  `image_small` varchar(500) DEFAULT NULL,
  `image_url` varchar(1000) DEFAULT NULL,
  `image_description` varchar(500) DEFAULT NULL,
  `optional_url` varchar(1000) DEFAULT NULL,
  `pageviews` bigint(20) NOT NULL DEFAULT 0,
  `need_auth` tinyint(4) NOT NULL DEFAULT 0,
  `is_slider` tinyint(4) NOT NULL DEFAULT 0,
  `is_featured` tinyint(4) NOT NULL DEFAULT 0,
  `is_recommended` tinyint(4) NOT NULL DEFAULT 0,
  `is_breaking` tinyint(4) NOT NULL DEFAULT 0,
  `is_scheduled` tinyint(4) NOT NULL DEFAULT 0,
  `visibility` tinyint(4) NOT NULL DEFAULT 1,
  `show_right_column` tinyint(4) NOT NULL DEFAULT 1,
  `show_item_numbers` tinyint(4) NOT NULL DEFAULT 1,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `video_url` varchar(1000) DEFAULT NULL,
  `video_embed_code` text DEFAULT NULL,
  `video_path` varchar(500) DEFAULT NULL,
  `audio_path` varchar(500) DEFAULT NULL,
  `date_published` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `lang_id`, `title`, `title_slug`, `summary`, `keywords`, `category_id`, `subcategory_id`, `user_id`, `post_type`, `content`, `image_big`, `image_default`, `image_slider`, `image_mid`, `image_small`, `image_url`, `image_description`, `optional_url`, `pageviews`, `need_auth`, `is_slider`, `is_featured`, `is_recommended`, `is_breaking`, `is_scheduled`, `visibility`, `show_right_column`, `show_item_numbers`, `status`, `video_url`, `video_embed_code`, `video_path`, `audio_path`, `date_published`, `created_at`, `updated_at`) VALUES
(2, 1, 'எஃகு 49', 'egg49', 'Egg49', 'Egg49', 3, 2, 1, 'article', '<p>49 எஃகில் கலந்த தளவம்!!</p>\r\n<p>&nbsp;</p>\r\n<p>சாரதி வீட்டு ஹாலில் டிவி தெருவுக்கே கேட்பது போல சத்தத்தில் ஓடி கொண்டிருந்தது&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>ப்ச் அதை கொஞ்சம் சத்தம் குறைச்சு வச்சி பார்த்தா தான் என்ன என்று சாரதி உள்ளே வர&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>தளுக் புளுக் தக்காளி செஞ்சது தான் சரி என்றாள் அங்கை&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>தேங்கா தேனாண்டாள் செஞ்சது தான் சரி என்று லைக்காவும், அங்கையும் சண்டை போட்டு கொண்டிருக்க...</p>\r\n<p>&nbsp;</p>\r\n<p>\"எத்தனை மணி நேரமா குடுமி பிடி சண்டை போடுறீங்க ... இங்க ஒருத்தி சமைக்காளே அவளுக்கு கூடமாட உதவி செய்வோம்னு இல்லை ... அத்தை கருவாட்டு குழம்பு பண்ணி தான்னு வந்து உட்கார்ந்துக்கிற வெங்காயமாவது உரிச்சு தாங்கடி என்று லெட்சுமி இருவருக்கும் இடையில் வந்து உட்கார ....</p>\r\n<p>&nbsp;</p>\r\n<p>\"உங்களுக்கு என்ன பிடிக்குமா. அவளை பிடிக்குமா அத்தை என்று லைக்கா அங்கையை பார்த்து முகத்தை கோண&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>\"என்னை தான் பிடிக்கும் சொல்லுங்க அத்தை என்று லைக்காவை பார்த்து இவள் முகத்தை கோண&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>\"கிரகம் விட்டு வந்ததாலும் நாத்தனார் சண்டைக்கு முடிவு இல்லை போல , இப்ப இதுக ரெண்டுக்கும் இடையில போனா உங்களுக்கும் பொண்டாட்டி வேணுமா தங்கச்சி வேணுமான்னு புயல் ரெண்டும் எங்கிட்ட திரும்பிடும், எதுக்கு வம்பு ஓடிரு சாரதி என்று சாரதி வழுவி அறைக்குள் ஓட ... சிறுது நேரத்தில் லைக்காவும் அறை உள்ளே வந்தாள் ...</p>\r\n<p>&nbsp;</p>\r\n<p>நான் வந்ததை பார்த்துட்டுயோ?... என்று அவன் சட்டையை கழட்ட போக, சாரதி முன்னே வந்து அவன் சட்டையை கழட்டி விட்டவள்&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>\"பார்த்தேன் பார்த்தேன் இவளுக குடுமி சண்டையில நம்ம குடுமி மாட்டிக்க கூடாதுன்னு நைசா நழுவி ஓடி வந்ததையும் பார்த்தேன் ...</p>\r\n<p>&nbsp;</p>\r\n<p>அது என்னவோ தங்கம் அவளுக்கு உன்ன ஆகல உனக்கு அவளை ஆகல... எப்பவும் சண்டை போடுறீங்க... அவ தான் சின்ன புள்ளை&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>\"அப்போ நான் பெரிய பிள்ளையா லைக்கா வெடுக்கென அவனை தள்ளி விட&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>\"ப்ச் அப்படி இல்லடி அவதான் புரியாத புள்ளை&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>\"அப்போ நான் புரிஞ்ச பிள்ளையா ?</p>\r\n<p>&nbsp;</p>\r\n<p>\"அது இல்லடி சூதுவாது இல்லாம பேசுவா, பழகுவா அதோட எப்பவாவது வந்துட்டு போற பொண்ணு</p>\r\n<p>&nbsp;</p>\r\n<p>\"அப்போ அவ பேசுறதுக்கு எல்லாம் ஆமா சொல்லணும்னு எதிர்பார்க்கிறீர்களா? என்னை விட உங்களுக்கு அவளைதான் புடிக்குமா .... அவ சொல்ற மாதிரி உன்ன விட சாரதிக்கு என் மேல தான் அன்பு கூடன்னு அடிக்கடி காலரை தூக்கி விடுவா அப்போ உண்மையும் அதுதான்... அவளுக்காக பொண்டாட்டி கிட்ட சப்போர்ட் பண்றீங்க போங்க \"என்று லைக்கா உடனே போய் படுக்கையில் தூங்கும் மகனோடு முதுகாட்டி படுத்தாயிற்று ....</p>\r\n<p>&nbsp;</p>\r\n<p>\"இதுக்கு தான் அந்த பக்கமே வராம இருந்தேன்... எப்பவாவது வந்துட்டு போறவ என்னத்தையாவது சொல்லிட்டு போகட்டும்... உனக்கு என்ன பத்தி தெரியாதாடி உன்னை எவ்வளவு பிடிக்கும்னு சொன்னா தான் ஒத்துப்பியா ?&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>\"ஆமா சொல்லுங்க, என்ன பிடிக்குமா, இல்லை அவளை பிடிக்குமா? லட்ச தடவ இந்த கேள்வி கேட்டுட்டேன் என்னைக்காவது , ஒரு நாள் பதில் சொல்லி இருக்கீங்களா? இன்னைக்கு சொல்லுங்க இல்லன்னா விடுறதா இல்ல, நீங்க சொல்லலை பெட்டி சட்டி எல்லாம் கட்டிக்கிட்டு எங்க அம்மா வீட்டுக்கு போக வேண்டியது இருக்கும் .... அடுத்த பறக்கும் தட்டு எப்போ வருதோ கிளம்பி போயிட்டே இருப்பேன் ... மூச்சு முட்ட திங்கிறது இங்க , கொழுக்க ராத்திரியான வாங்குறது இங்க , தங்கம் தங்கம்னு கொணட்டிறது இங்க , ஆனா தங்கச்சின்னு வந்தா மட்டும் தனிப்பாசம்தான், \" கண்ணு முழி பிதுங்கினான் ...&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>\"இப்ப எதுக்குடி இந்த சண்டை ?&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>\"தீபாவளி பர்சேஸூக்கு அவன் அவன் பொண்டாட்டியை நாளைக்கு கூட்டிட்டு போறான் நீங்களும் என்ன கூட்டிட்டு போங்க..</p>\r\n<p>&nbsp;</p>\r\n<p>\"நாளைக்கா ? என்று சாரதி இழுக்க</p>\r\n<p>&nbsp;</p>\r\n<p>\"உடனே சரி சொல்ல வரலல்ல, இதே உங்க தங்கச்சி வந்து பாத்தா நாளைக்கு கடைத்தெரு வரை கூட்டிட்டு போன்னா; யோசிக்காம வர்றேன்னு சொல்லிடுவீங்க தான... அவ தங்க கட்டி, நான் தகர கட்டி தான எப்பவும் ...போனது போனது போய் கொண்டே இருக்க ...&nbsp;&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>\"என் தங்கபுள்ளைக்கு என்ன கோவம் ? அவள் காலடியில் வந்து சாரதி உட்கார்ந்து அவள் காலை தூக்கி தன் மடியில் வைத்து அமுக்க&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>\"ஒன்னும் வேண்டாம்\" உதடு சொன்னாலும் சொகுசாக இன்னொரு காலையும் அவன் தொடையில் தூக்கி போட்டாள்&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>ஊரே லெட்சுமி மருமக பைசாவுக்கு ஆக மாட்டா, பேச்சு கொடுத்தோம் செத்தோம் கிழிச்சிடுவா என்று அவளை கண்டாலே எட்டடி தள்ளி ஓடுவார்கள் ..ஆனால் அவளோ வீட்டில் சாரதி ஒற்றை கொஞ்சல், கெஞ்சலில் மயங்கி கிடப்பாள்?...</p>\r\n<p>&nbsp;</p>\r\n<p>\"பாரு என் தங்கத்துக்கு என்ன வாங்கிட்டு வந்திருக்கேன்னு, உடனே முகம் திருப்பி கிடந்த லைக்கா தலையை தூக்கி பார்க்க சாரதி நகைப்பெட்டியை தூக்கி காட்டினான்&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>\"ஐ என்னது\" என்று துள்ளி எழும்பி உட்கார ...</p>\r\n<p>&nbsp;</p>\r\n<p>\"தங்கத்துக்கு தங்க கொலுசு, நல்லா இருக்கா?? ஜில்ஜில் என்று குலுக்கி காட்ட&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>\"அழகா இருக்கு சரோ... மாட்டி விடு ... அவள் காலில் மாட்டி விட்டு முத்தம் வைத்தவன்...</p>\r\n<p>&nbsp;</p>\r\n<p>\"அது என்ன அவன் பொண்டாடிக்கு மட்டும் தான் காலு இருக்கா அவன் பொண்டாட்டி மட்டும் தான் தங்க கொலுசு போடணுமா? என் பொண்டாட்டி தலை முதல் கால் வரை தங்கத்தால குளிப்பாட்டுவேன்னு சொல்றான், நான் வைரத்தால குளிப்பாட்ட மாட்டேனா... என்ற சாரதி மடிக்குள் சொகுசாக ஏறி உட்கார்ந்து கொண்ட லைக்கா ..&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>\"இச் இச் எதுக்கு இதெல்லாம் ?என்று முடி அகண்ட நெஞ்சில் உதட்டில் கோலம் வரைய...</p>\r\n<p>&nbsp;</p>\r\n<p>\"தங்க கொலுசு அதிர உன்ன பார்க்க ஆசைடி என்ற கணவனுக்கு உதட்டை சுளித்தவள்...</p>\r\n<p>&nbsp;</p>\r\n<p>\"இன்னைக்கு ராத்திரியே அதிர விட்டு பார்த்துடுங்க என்று கண்ணை சிமிட்டிய லைக்கா&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>\"இருங்க அவக்கிட்ட போய் பீத்திட்டு வர்றேன், என்னவோ அவ மட்டும் தான் தங்க கொலுசு போட்டிருக்க மாதிரி .. போன வாரம காலை காலை தூக்கி காட்டுரா , நானும் காட்டுவேன்ல \"என்று ஓட... சாரதி மெலிதாக சிரித்து கொண்டான்...&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>அது என்னவோ அவன் மனைவிக்கு அவனைத் தவிர எதுவுமே கண்ணுக்குத் தெரியாது அவனை சுற்றி சுற்றி வருவதையே சுகமாக கருதுவாள்...&nbsp;&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>இவளுக்கு அவள் மேல் பொறாமை இல்ல அவளுக்கும் இவள் மேல் பொறாமை இல்லை ஆனால் சும்மா சும்மா சண்டை போட்டு கொண்டு நேரத்தை போக்குவார்கள்...&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>\"அவளுக்கு மட்டும் எப்படி வாங்கி கொடுக்கலாம் பெருசா உனக்காக நான் உசுரையே தருவேன்னு ஏலியன் லோகத்துல சொன்ன... இப்போ எனக்காக ஒரு கொலுசு கூட உன்னால வாங்கி கொடுக்க முடியலையா என்று சாரதி சட்டையை வந்து அங்கை பிடிக்க</p>\r\n<p>&nbsp;</p>\r\n<p>இவன் அவளுக்கும் இவளுக்கும் இடையில் பாவமாக மாட்டிக் கொண்டிருக்க&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>\"உனக்கு ஏண்டி என் புருஷன் வாங்கி தரணும்; உனக்கு தான் வாங்கி தர்றதுக்கு உன் புருஷன் இருக்கானே.. புருசன் வாங்கி தந்த கொலுசு தான் கால்ல கிடக்கே பின்ன என்னதுக்குடி அவர்கிட்ட மல்லு கட்டுற\" என லைக்கா புருஷனை காப்பாற்ற&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>\"ஒத்த கால்ல என் புருசன் வாங்கி தந்த கொலுசு இன்னொரு கால்ல என் அண்ணன் வாங்கி தந்த கொலுசுன்னு திரிவேன். உனக்கு என்ன வந்துச்சு&nbsp;</p>\r\n<p>இது எனக்கும் எங்க அண்ணனுக்கும் உள்ள பிரச்சனை நீ ஏண்டி இடையில வர்ற\"</p>\r\n<p>&nbsp;</p>\r\n<p>\"என் புருஷனுக்கு ஒன்னுன்னா நான்தாண்டி வருவேன்...&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>கீங்கீங் என்ற வீட்டு வாசலில் நீல் காரின் ஹாரன் சத்தம் கேட்டு சண்டையை அப்படியே இடையில் விட்டவள்...</p>\r\n<p>&nbsp;</p>\r\n<p>\"அடுத்த வாரம் வந்து பாத்துக்குறேன்\" என்று மகளையும் கையில் இழுத்துக் கொண்டு ஓடினாள் ...</p>\r\n<p>&nbsp;</p>\r\n<p>பணம் வந்தது வசதி வந்தது, எது வந்த போதிலும் என் மனைவியோட பேச நேரம் இல்லாத அளவு பிசியா இருக்கேன் என்று பீத்தும் ஆண்கள் மத்தியில்... இது அத்தனையும் அவர்களுக்காக, பணத்தை சம்பாதிக்க ஆசைப்பட்டு மனைவியோடு மக்களோடு இருக்கும் நேரத்தை குறைத்து கொள்ள விரும்பவில்லை இது போதும் .. மாதம் லகரத்தில் வருமானம் வருகிறது கோடியாக்க வேண்டும் என்ற எண்ணம் இல்லை&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>நீலகண்டன் சென்னையில ஒரு பிராஞ்ச் தொடங்குங்கோ, உங்க திறமைக்கும் சாரதி கைமணத்துக்கும் ஓஹோன்னு வரலாம் என்று நிறைய பேர் சொன்னாலும் இருவரும் சொல்லும் ஒரே பதில்</p>\r\n<p>&nbsp;</p>\r\n<p>\"இதுவே போதும் என்ற பதில் தான் ...&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>\"வருமானத்தின் பின்னே ஓடவா இந்த காதலை தேடி இத்தனை கடினப்பட்டு ஓடி வந்தது... பணம் சம்பாதிக்கவா இத்தனை பாடுகள் ... அவர்கள் கஷ்டமில்லாது காதலிக்க பணம் தேவை அதை சம்பாதித்தால் போதும் ....&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>நீல் காரை ஓட்டி கொண்டிருக்க மூக்கை மூக்கை மனைவி ரொம்ப நேரமாக இழுக்க... இவன் கண்டுகொள்ளவே இல்லை.... அவன் தோளை சுரண்டினாள் என்ன என்பது போல அவளை பார்த்தான் ... புதிதாக குத்தி இருக்கும் வைர மூக்குத்தி அந்த இருளிலும் அழகாக மின்னியது...&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>நான் கோவமா இருக்கேன் \"</p>\r\n<p>&nbsp;</p>\r\n<p>\"ஓஓஓ அதான் மூக்குக்குள்ள பூச்சி போன மாதிரி சத்தம் கொடுத்துட்டே இருந்தியா...&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>\"ப்ச் எதுக்கு கோவம்னு கேட்கணும் ஏலியன்&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>\"எதுக்கு தெருவுல ஓடிற எதையோ எடுத்து என் ஜட்டிக்குள்ள விடவா நீ கோவமாவே இரு...&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>\"எனக்கு அம்மா உண்டா அப்பா உண்டா அய்யோன்னு அழ நாதி உண்டா புனுசன்காரனும் இப்படி பேசுறானே\" வீடு வரும் வரை நீல் செத்தான்...&nbsp;&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>\"இப்ப கேட்க முடியுமா முடியாதா?&nbsp;&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>\"எப்படியும் விட மாட்ட சொல்லு படுக்கையில் மல்லாக்க விழுந்த அவன் மீது புளிமூட்டை போல டொம் என்று விழுந்தாள்... தூங்கும் மகளுக்கு ஒரு கையில் தலை கோதி விட்டவன் இன்னொரு கையால் மனைவியிடம் சேட்டை ஆரம்பித்து இருக்க&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>ப்ச் நான் பேசுறது கேட்டுட்டு அமுக்குங்க கையை தள்ளிவிட&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>நீ சொல்லு நான் அமுக்கிட்டு இருக்கேன், இல்ல தூங்கிருவேன்&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>ம்ம் பிடுங்க எக்கி கையில் பிடிக்க கொடுத்தாச்சு..&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>\"உங்க தங்கச்சி என்கிட்ட சண்டைக்கு வந்தா&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>ம்ம்&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>\"என்ன ஊங்கிறீங்க , நீ எப்படி என் புருசன்கிட்ட கேட்கலாம்னு சண்டை போடுறா .. பிலா பிலா என அத்தனையும் சொல்லி முடிக்க அவன் எப்போதோ அவள் ஆடையை சூறையாடி கீழே போட்டிருந்தான்...&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>ஓஓஓ&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>\"என்ன ஓஓஓ என் பொண்டாட்டியை எப்படி அப்படி கேட்கலாம்னு சண்டை போடுங்க வாங்க ....&nbsp;&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>\"இதுவும் உன்,பேச்சு கேட்கவே மாட்டைக்கு ஒரு வருசம் ஆகுது என்னைக்காவது உனக்கு கீழ்படிஞ்சு இருக்காடி அதை முதல்ல என்னன்னு பாரு&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>\"எது \"என்றவள் அவன் சொன்ன இத்தாதியை கண்டு ஓட போக பாவம் அங்கும் இங்கும் ஓடி அவனிடமே மாட்டி கொண்டாள்....&nbsp;&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>\"நான் அமைதியா உன் கதையை கேட்கும் போதே சுதாரிச்சு இருக்கணும் இப்போ டூ லேட் , கமான் பேபி வந்து கடனை கழி\" புல்லுக்கட்டாக தூக்கி லட்ச ரூபாய் படுக்கை மீது பொத்தென போட்டவன் கடனை கழிக்க ஆரம்பித்து விட்டான் ...&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>காதல் கடனை கழித்து தீர்க்க முடியாது என்று தெரிந்தே கடன்பட்டான் ...&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>&nbsp;</p>', 'uploads/posts/post_6aeef3dc107c8.jpg', 'uploads/posts/post_6aeef3dc107c8.jpg', 'uploads/posts/post_6aeef3dc107c8.jpg', 'uploads/posts/post_6aeef3dc107c8.jpg', 'uploads/posts/post_6aeef3dc107c8.jpg', NULL, NULL, NULL, 28, 0, 0, 0, 0, 0, 0, 1, 1, 1, 1, NULL, NULL, NULL, NULL, '2026-11-07 04:16:00', '2026-11-07 04:18:12', '2026-11-17 05:45:18'),
(3, 1, 'பொன்னியின் செல்வன் - வந்தியத்தேவனின் வீரப் பயணம்', 'ponniyin-selvan-vandhiyathevan-payanam', 'ஆடிப் பெருக்கு நன்னாளில் வீரநாராயண ஏரிக்கரையில் தொடங்கும் வல்லவரையன் வந்தியத்தேவனின் வீர சாகசப் பயணத்தின் சுவாரஸ்ய அறிமுகம்.', 'பொன்னியின் செல்வன், வந்தியத்தேவன், கல்கி, சோழர் வரலாறு', 6, 7, 1, 'article', '<p class=\"lead\">இளைய பல்லவன் வல்லவரையன் வந்தியத்தேவன், தனது கம்பீரமான புரவியில் ஏறி வடபெண்ணைக் கரையிலிருந்து தஞ்சை நோக்கிய பயணத்தைத் தொடங்கிய அந்த விநாடி, தமிழ் இலக்கிய வரலாற்றின் ஒரு பொன்னான அத்தியாயமாகும்.</p>\n                <p>ஆடித் திருநாளன்று வீரநாராயண ஏரியின் கரையில் மக்கள் வெள்ளம் போலத் திரண்டிருந்தனர். எழுபத்து இரண்டு கணவாய்களிலிருந்து நீர் சீறிப் பாய்ந்து வயல்வெளிகளை வளம் கொழிக்கச் செய்து கொண்டிருந்தது. அலைமோதும் அந்த ஏரிக்கரையில், குதிரை மீது கம்பீரமாக அமர்ந்து, வீரமும் துடிப்பும் கொப்பளிக்கும் கண்களோடு சுற்றிலும் பார்த்துக் கொண்டிருந்த இளைஞன்தான் நம் கதாநாயகன் வந்தியத்தேவன்.</p>\n                <h3>காஞ்சியிலிருந்து தஞ்சை வரை ரகசிய ஓலை</h3>\n                <p>இளவரசர் ஆதித்த கரிகாலன் தஞ்சாவூரிலிருக்கும் தன் தந்தை சுந்தர சோழ மகாராஜாவுக்கும், காதலிக்கத்தக்க தங்கை இளைய பிராட்டி குந்தவைக்கும் அனுப்புவதற்காக இரண்டு அந்தரங்க ஓலைகளை வந்தியத்தேவனிடம் ஒப்படைத்திருந்தார். சோழ சாம்ராஜ்யத்தின் எதிர்காலமே அந்த ஓலைகளில் பொதிந்திருந்தது. வழியில் பழுவேட்டரையர்களின் கண்கள், நந்தினியின் மர்ம மாயவலைகள், பாண்டிய ஆபத்துதவிகளின் சதித் திட்டங்கள் என ஒவ்வொன்றையும் தனது சாதுரியத்தாலும் வாள் வீச்சினாலும் கடந்து செல்வதுதான் அவனது இலக்கு.</p>\n                <blockquote>\"சோழப் பேரரசின் கொடி தரணியெங்கும் பறக்க வேண்டுமெனில், சூழ்ச்சிகளை வாளினால் மட்டுமல்ல, புத்தி கூர்மையினாலும் தகர்க்க வேண்டும்!\"</blockquote>\n                <p>கல்கியின் இந்த ஒப்பற்ற வரலாற்று புதினம், ஆயிரம் ஆண்டுகள் கடந்தும் தமிழ் வாசகர்களின் நெஞ்சில் சிம்மாசனம் இட்டு அமர்ந்திருக்கிறது. தொடர்ந்து வரும் அத்தியாயங்களை நமது இணையதளத்தில் படித்து மகிழுங்கள்!</p>', 'assets/covers/ponniyin_selvan.svg', 'assets/covers/ponniyin_selvan.svg', NULL, NULL, NULL, NULL, 'வீரநாராயண ஏரிக்கரையில் குதிரை மீது வல்லவரையன் வந்தியத்தேவன்', NULL, 1421, 0, 1, 1, 1, 1, 0, 1, 1, 1, 1, NULL, NULL, NULL, NULL, '2026-11-15 04:53:55', '2026-11-16 23:56:41', '2026-11-17 04:56:18'),
(4, 1, 'சோழப் பேரரசின் வரலாற்று கலைப்படைப்புகள் & அரிய ஓவியத் தொகுப்பு', 'chola-empire-historical-gallery-photos', 'தஞ்சை பெரிய கோவில், கங்கை கொண்ட சோழபுரம் சிற்பங்கள் மற்றும் பழைமையான சோழர் ஓவியங்களின் பிரம்மாண்ட புகைப்படத் தொகுப்பு.', 'gallery, chola architecture, thirumalai naicker, sculpture', 6, 7, 1, 'gallery', '<p>சோழப் பேரரசு வெறும் வாள் முனையில் மட்டும் உலகை வெல்லவில்லை; தங்களது ஈடு இணையற்ற சிற்பக் கலை, ஆலயக் கட்டிடக்கலை மற்றும் தூரிகை ஓவியங்களின் வழியேயும் அழியாத புகழைப் பெற்றது. இப்புகைப்படத் தொகுப்பில் ஆயிரம் ஆண்டுகள் பழைமையான அரிய கலைப்படைப்புகளைக் கண்டு ரசியுங்கள்.</p>', 'assets/covers/mazhaimugil.svg', 'assets/covers/mazhaimugil.svg', NULL, NULL, NULL, NULL, 'தஞ்சாவூர் சோழர் காலத்து பிரம்மாண்ட சிற்பக்கலை', NULL, 981, 0, 0, 1, 1, 0, 0, 1, 1, 1, 1, NULL, NULL, NULL, NULL, '2026-11-16 04:53:56', '2026-11-16 23:56:41', '2026-11-17 04:56:18'),
(5, 1, 'ராஜராஜ சோழனின் தஞ்சை பெரிய கோவில் ரகசியங்கள் - பிரம்மாண்ட வீடியோ ஆவணம்', 'thanjavur-big-temple-secrets-documentary-video', 'ஆயிரம் ஆண்டுகள் நிலைத்து நிற்கும் தஞ்சை பெருவுடையார் ஆலயத்தின் பொறியியல் மர்மங்கள் மற்றும் நிலநடுக்கத்தை தாங்கும் கட்டுமானம் பற்றிய முழு வீடியோ தொகுப்பு.', 'video, thanjavur big temple, chola secrets, documentary', 14, 15, 1, 'video', '<p>தஞ்சை பெரிய கோவில் என்பது வெறும் வழிபாட்டுத் தலம் மட்டுமல்ல; ஆயிரம் ஆண்டுகளுக்கு முந்தைய தமிழர்களின் கணித அறிவு, இயற்பியல் நுட்பங்கள் மற்றும் புவியியல் அறிவின் உன்னத சான்றாகும்.</p>\n                <h3>இந்த வீடியோவில் நீங்கள் அறிந்துகொள்ளும் முக்கிய உண்மைகள்:</h3>\n                <ul>\n                    <li>மலைகளே இல்லாத தஞ்சை சமவெளியில் 1,30,000 டன் கிரானைட் பாறைகள் எவ்வாறு கொண்டு வரப்பட்டன?</li>\n                    <li>சிமெண்ட், காரை எதுவுமின்றி இன்டர்லாக்கிங் (Interlocking Puzzle) முறையில் அடுக்கப்பட்ட கற்கள் பல நிலநடுக்கங்களைத் தாங்கியது எப்படி?</li>\n                    <li>கோபுர நிழல் தரையில் விழாதா? உண்மை என்ன?</li>\n                </ul>\n                <p>முழுமையான வீடியோ ஆவணத்தை கீழே கண்டு மகிழுங்கள் மற்றும் உங்கள் கருத்துக்களை கீழே பகிருங்கள்!</p>', 'images/video-thumb/thumb-16.png', 'images/video-thumb/thumb-16.png', 'uploads/posts/post_6afbed009cc6e.jfif', 'uploads/posts/post_6afbed009cc6e.jfif', 'uploads/posts/post_6afbed009cc6e.jfif', NULL, NULL, NULL, 2154, 0, 1, 1, 1, 1, 0, 1, 1, 1, 1, 'https://www.youtube.com/watch?v=MU32pzCgQiY', '<iframe width=\"100%\" height=\"100%\" src=\"https://www.youtube.com/embed/MU32pzCgQiY\" title=\"Thanjavur Big Temple Secrets\" frameborder=\"0\" allow=\"accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share\" referrerpolicy=\"strict-origin-when-cross-origin\" allowfullscreen style=\"position: absolute; top:0; left:0; width:100%; height:100%; border:0;\"></iframe>', NULL, NULL, '2026-11-16 16:53:56', '2026-11-16 23:56:41', '2026-11-17 06:18:13'),
(6, 1, 'மழைமுகில் காதல் - அத்தியாயம் 1 (குரல் வடிவில் முழு ஆடியோ நாவல்)', 'mazhaimugil-kaadhal-chapter-1-audiobook', 'குளிர்ந்த மழை இரவில் தொடங்கும் ஒரு அழகிய காதல் கதை. தொழில்முறை பின்னணி இசையுடன் அமைந்த ஆடியோ நாவலின் முதல் அத்தியாயம்.', 'audio, audiobook, tamil novel audio, sujachandran romance', 14, 16, 1, 'audio', '<p>வாசகர்களின் விருப்பத்திற்கிணங்க, நமது சுஜா சந்திரனின் \"மழைமுகில் காதல்\" நாவல் இப்போது ஒலி வடிவில் கிடைக்கிறது. கண்களை மூடிக்கொண்டு இந்த அழகிய நாவலின் வரிகளை காதுகளில் கேட்டு மகிழுங்கள்.</p>\n                <p><strong>கதை சுருக்கம்:</strong> கோயம்புத்தூரின் பனிமூட்டமான தேயிலைத் தோட்டத்தில், கடந்த கால காயங்களை சுமந்து கொண்டு வாழும் ராகுலின் வாழ்க்கையில் வசந்தமாக நுழைகிறாள் மித்ரா. மழையின் தூறலும் அவர்களின் மனப் போராட்டங்களும் இணையும் உணர்ச்சிபூர்வமான கதை.</p>', 'assets/covers/vanjathin_madiyil.svg', 'assets/covers/vanjathin_madiyil.svg', NULL, NULL, NULL, NULL, NULL, NULL, 1122, 0, 0, 1, 1, 0, 0, 1, 1, 1, 1, NULL, NULL, NULL, 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3', '2026-11-14 04:53:56', '2026-11-16 23:56:41', '2026-11-17 05:05:17'),
(7, 1, 'தமிழ் இலக்கியத்தில் அதிகம் வாசிக்கப்பட்ட டாப் 5 வரலாற்று நாவல்கள்', 'top-5-all-time-greatest-tamil-historical-novels', 'காலத்தால் அழியாத, தமிழ் வாசகர்கள் வாழ்நாளில் ஒருமுறையேனும் வாசிக்க வேண்டிய தலைசிறந்த 5 வரலாற்று புதினங்களின் வரிசை பட்டியல்.', 'sorted list, top 5 novels, kalki, velpari, sivagamiyin sabatham', 6, 7, 1, 'sorted_list', '<p>தமிழில் எழுதப்பட்ட வரலாற்று புதினங்கள் வாசகர்களைக் கடந்த காலத்திற்கு அழைத்துச் செல்லும் சக்தி வாய்ந்தவை. பல தலைமுறைகளாக வாசகர்களால் கொண்டாடப்படும் டாப் 5 வரலாற்று நாவல்களை இங்கு வரிசைப்படுத்தியுள்ளோம்.</p>', 'assets/covers/en_mogath_theeye.svg', 'assets/covers/en_mogath_theeye.svg', NULL, NULL, NULL, NULL, NULL, NULL, 1891, 0, 0, 1, 1, 0, 0, 1, 1, 1, 1, NULL, NULL, NULL, NULL, '2026-11-13 04:53:56', '2026-11-16 23:56:41', '2026-11-17 04:56:18'),
(8, 1, 'பொன்னியின் செல்வன் வரலாற்று வினாடி வினா - உங்கள் திறமையை சோதியுங்கள்!', 'ponniyin-selvan-mega-trivia-quiz', 'கல்கியின் பொன்னியின் செல்வன் நாவலை நீங்கள் எந்தளவுக்கு ஆழ்ந்து படித்திருக்கிறீர்கள்? உங்கள் நினைவாற்றலை சோதிக்க இதோ 3 சுவாரஸ்ய வினாக்கள்!', 'quiz, trivia, ponniyin selvan quiz, tamil trivia questions', 14, 17, 1, 'trivia_quiz', '<p>பொன்னியின் செல்வன் நாவலை வாசித்து முடித்த வாசகர்களுக்கான சிறப்பு வினாடி வினா போட்டி! ஒவ்வொரு கேள்விக்கும் கீழே உள்ள சரியான விடையைத் தேர்ந்தெடுங்கள்.</p>', 'assets/covers/aadhi_mudhal.svg', 'assets/covers/aadhi_mudhal.svg', NULL, NULL, NULL, NULL, NULL, NULL, 1653, 0, 0, 1, 1, 0, 0, 1, 1, 1, 1, NULL, NULL, NULL, NULL, '2026-11-12 04:53:56', '2026-11-16 23:56:41', '2026-11-17 05:28:33'),
(9, 1, 'நெஞ்சில் விழுந்த காதல் விதை - சுஜா சந்திரன் புதிய மெகா தொடர்', 'nenjil-vizhuntha-kaadhal-vithai-mega-serial', 'வாழ்க்கையின் திருப்பங்களால் பிரிந்த இரண்டு உள்ளங்கள் எதிர்பாராத தருணத்தில் மீண்டும் சந்திக்கும் போது ஏற்படும் பாசப் போராட்டம்.', 'romance novel, sujachandran, serial, kaadhal vithai', 9, 10, 1, 'article', '<p>மாலையின் இளஞ்சிவப்பு வானம் இருளை நோக்கி நகர்ந்து கொண்டிருந்தது. சென்னை கடற்கரை சாலையின் காபி ஷாப்பில் அமர்ந்திருந்த அஞ்சலியின் கண்கள் வாசலையே உற்று நோக்கிக் கொண்டிருந்தன.</p>\n                <p>ஐந்து ஆண்டுகளுக்குப் பிறகு அவனை மீண்டும் சந்திக்கப் போகிறோம் என்ற எண்ணமே அவளது இதயத் துடிப்பை எகிறச் செய்தது. கல்லூரி நாட்களில் ஒருவரையொருவர் சொல்லாமல் நேசித்து, ஒரு தவறான புரிதலால் பிரிந்து போன தருணங்கள் ஒவ்வொன்றாக அவள் கண்முன் நிழலாடின.</p>\n                <p>கதவு திறக்கும் மணி ஒலித்தது. கோட் சூட் அணிந்து கம்பீரமாக உள்ளே நுழைந்த கார்த்திக்கின் பார்வை நேராக அஞ்சலியின் மேல் விழுந்தது. அந்த இரு ஜோடி கண்களும் சந்தித்த நொடி, கடந்த ஐந்து ஆண்டுகளின் பிரிவு ஒரு கணத்தில் கரைந்து போனது போலிருந்தது...</p>', 'assets/covers/en_mogath_theeye.svg', 'assets/covers/en_mogath_theeye.svg', 'uploads/posts/post_6afbee1d4dc53.jpeg', 'uploads/posts/post_6afbee1d4dc53.jpeg', 'uploads/posts/post_6afbee1d4dc53.jpeg', NULL, NULL, NULL, 1341, 0, 1, 1, 1, 0, 0, 1, 1, 1, 1, NULL, NULL, NULL, NULL, '2026-11-11 04:53:56', '2026-11-16 23:56:42', '2026-11-17 04:56:18'),
(10, 1, 'பொன்னியின் செல்வன் கதாபாத்திரங்களில் நீங்கள் யார்? - ஆளுமை வினாடி வினா (Personality Quiz)', 'ponniyin-selvan-character-personality-quiz', 'உங்கள் சிந்தனை மற்றும் முடிவெடுக்கும் திறன் எந்த வரலாற்று நாயகனுடன் பொருந்துகிறது? வந்தியத்தேவனா, குந்தவையா, அருள்மொழிவர்மனா அல்லது நந்தினியா? உங்கள் ஆளுமையை கண்டறியுங்கள்!', 'personality quiz, ponniyin selvan character quiz, tamil quiz, novel characters', 14, 17, 1, 'personality_quiz', '<p>கல்கியின் அமர காவியமான பொன்னியின் செல்வனில் வரும் எண்ணற்ற கதாபாத்திரங்கள் ஒவ்வொன்றும் தனித்துவமான குணாதிசயங்களையும், ஆளுமையையும் கொண்டவை. கீழே உள்ள கேள்விகளுக்கு உங்களுக்குப் பிடித்தமான அல்லது உங்கள் இயல்புக்கு நெருக்கமான விடைகளைத் தேர்ந்தெடுங்கள். முடிவில் உங்கள் ஆளுமை யாருடன் பொருந்துகிறது என்பதை அறிந்துகொள்ளுங்கள்!</p>', 'assets/covers/ponniyin_selvan.svg', 'assets/covers/ponniyin_selvan.svg', NULL, NULL, NULL, NULL, NULL, NULL, 1923, 0, 1, 1, 1, 0, 0, 1, 1, 1, 1, NULL, NULL, NULL, NULL, '2026-11-14 04:53:56', '2026-11-17 04:53:56', '2026-11-17 05:17:37');

-- --------------------------------------------------------

--
-- Table structure for table `post_files`
--

CREATE TABLE `post_files` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `post_id` bigint(20) UNSIGNED NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_size` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `post_images`
--

CREATE TABLE `post_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `post_id` bigint(20) UNSIGNED NOT NULL,
  `image_path` varchar(500) NOT NULL,
  `image_default` varchar(500) DEFAULT NULL,
  `image_big` varchar(500) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `post_images`
--

INSERT INTO `post_images` (`id`, `post_id`, `image_path`, `image_default`, `image_big`, `created_at`, `updated_at`) VALUES
(1, 3, 'images/cards/card-01.jpg', 'images/cards/card-01.jpg', 'images/cards/card-01.jpg', '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(2, 3, 'images/cards/card-02.jpg', 'images/cards/card-02.jpg', 'images/cards/card-02.jpg', '2026-11-16 23:56:41', '2026-11-16 23:56:41');

-- --------------------------------------------------------

--
-- Table structure for table `post_quiz_answers`
--

CREATE TABLE `post_quiz_answers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `question_id` bigint(20) UNSIGNED NOT NULL,
  `post_id` bigint(20) UNSIGNED NOT NULL,
  `answer_text` text NOT NULL,
  `image_path` varchar(500) DEFAULT NULL,
  `is_correct` tinyint(4) NOT NULL DEFAULT 0,
  `assigned_result_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `post_quiz_answers`
--

INSERT INTO `post_quiz_answers` (`id`, `question_id`, `post_id`, `answer_text`, `image_path`, `is_correct`, `assigned_result_id`, `created_at`, `updated_at`) VALUES
(1, 1, 8, 'செம்பவளம்', NULL, 0, NULL, '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(2, 1, 8, 'சாம்பவி', NULL, 1, NULL, '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(3, 1, 8, 'மின்னல்', NULL, 0, NULL, '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(4, 1, 8, 'வேகவதி', NULL, 0, NULL, '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(5, 2, 8, 'ஆதித்த கரிகாலன்', NULL, 0, NULL, '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(6, 2, 8, 'பெரிய பழுவேட்டரையர்', NULL, 1, NULL, '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(7, 2, 8, 'சின்ன பழுவேட்டரையர்', NULL, 0, NULL, '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(8, 2, 8, 'கந்தமாறன்', NULL, 0, NULL, '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(9, 3, 8, 'பழையாறை', NULL, 1, NULL, '2026-11-16 23:56:42', '2026-11-16 23:56:42'),
(10, 3, 8, 'தஞ்சாவூர்', NULL, 0, NULL, '2026-11-16 23:56:42', '2026-11-16 23:56:42'),
(11, 3, 8, 'காஞ்சிபுரம்', NULL, 0, NULL, '2026-11-16 23:56:42', '2026-11-16 23:56:42'),
(12, 3, 8, 'உறையூர்', NULL, 0, NULL, '2026-11-16 23:56:42', '2026-11-16 23:56:42'),
(13, 4, 10, 'அஞ்சாமல் நேரடியாக களத்தில் இறங்கி எதிர்கொள்வேன்', NULL, 0, 3, '2026-11-17 04:53:56', '2026-11-17 04:53:56'),
(14, 4, 10, 'அமைதியாக இருந்து மாற்றுத் திட்டம் தீட்டி காய்களை நகர்த்துவேன்', NULL, 0, 4, '2026-11-17 04:53:56', '2026-11-17 04:53:56'),
(15, 4, 10, 'அனைவருக்கும் நன்மையளிக்கும் சமரச வழியைக் கண்டறிவேன்', NULL, 0, 5, '2026-11-17 04:53:56', '2026-11-17 04:53:56'),
(16, 4, 10, 'சூழலை எனக்கு சாதகமாக மாற்றி அமைத்து ஆதிக்கம் செலுத்துவேன்', NULL, 0, 6, '2026-11-17 04:53:56', '2026-11-17 04:53:56'),
(17, 5, 10, 'நட்பு, விசுவாசம் மற்றும் எந்த நேரத்திலும் தளராத தைரியம்', NULL, 0, 3, '2026-11-17 04:53:56', '2026-11-17 04:53:56'),
(18, 5, 10, 'தொலைநோக்குப் பார்வை, தீர்க்கமான முடிவெடுக்கும் திறன்', NULL, 0, 4, '2026-11-17 04:53:56', '2026-11-17 04:53:56'),
(19, 5, 10, 'இரக்க குணம், தியாக மனப்பான்மை, பிறர் மீதான அன்பு', NULL, 0, 5, '2026-11-17 04:53:56', '2026-11-17 04:53:56'),
(20, 5, 10, 'மறைமுக புத்திக்கூர்மை, எவரையும் ஈர்க்கும் கவர்ச்சி', NULL, 0, 6, '2026-11-17 04:53:56', '2026-11-17 04:53:56'),
(21, 6, 10, 'எல்லைகளை விரிவுபடுத்தி புதிய நிலங்களை சாகசத்துடன் காண்பது', NULL, 0, 3, '2026-11-17 04:53:56', '2026-11-17 04:53:56'),
(22, 6, 10, 'சட்டம், ஒழுங்கு மற்றும் அமைதியான வலிமையான ஆட்சியை உருவாக்குவது', NULL, 0, 4, '2026-11-17 04:53:56', '2026-11-17 04:53:56'),
(23, 6, 10, 'மக்களின் வறுமையைப் போக்கி, கலை மற்றும் தர்மத்தை தழைக்கச் செய்வது', NULL, 0, 5, '2026-11-17 04:53:56', '2026-11-17 04:53:56'),
(24, 6, 10, 'எனக்கு இழைக்கப்பட்ட அநீதிகளை வென்று அதிகாரத்தின் உச்சத்தை அடைவது', NULL, 0, 6, '2026-11-17 04:53:56', '2026-11-17 04:53:56');

-- --------------------------------------------------------

--
-- Table structure for table `post_quiz_questions`
--

CREATE TABLE `post_quiz_questions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `post_id` bigint(20) UNSIGNED NOT NULL,
  `question` text NOT NULL,
  `description` longtext DEFAULT NULL,
  `image_path` varchar(500) DEFAULT NULL,
  `answer_format` varchar(50) NOT NULL DEFAULT 'small_boxes',
  `question_order` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `post_quiz_questions`
--

INSERT INTO `post_quiz_questions` (`id`, `post_id`, `question`, `description`, `image_path`, `answer_format`, `question_order`, `created_at`, `updated_at`) VALUES
(1, 8, 'வந்தியத்தேவன் ஏறி வந்த புரவியின் (குதிரை) பெயர் என்ன?', NULL, NULL, 'small_boxes', 1, '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(2, 8, 'பொன்னியின் செல்வன் கதையில் நந்தினியின் கணவர் யார்?', NULL, NULL, 'small_boxes', 2, '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(3, 8, 'இளைய பிராட்டி குந்தவை தங்கியிருந்த சோழ நாட்டின் தலைநகர் எது?', NULL, NULL, 'small_boxes', 3, '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(4, 10, 'ஒரு எதிர்பாராத நெருக்கடி அல்லது ஆபத்து ஏற்படும்போது உங்கள் முதல் எதிர்வினை என்னவாக இருக்கும்?', NULL, NULL, 'small_boxes', 1, '2026-11-17 04:53:56', '2026-11-17 04:53:56'),
(5, 10, 'உங்கள் ஆளுமையின் மிகப்பெரிய பலம் என்று எதை கருதுகிறீர்கள்?', NULL, NULL, 'small_boxes', 2, '2026-11-17 04:53:56', '2026-11-17 04:53:56'),
(6, 10, 'உங்களுக்கு ஒரு பெரும் நாட்டை வழிநடத்தும் வாய்ப்பு கிடைத்தால் உங்கள் நோக்கம் என்னவாக இருக்கும்?', NULL, NULL, 'small_boxes', 3, '2026-11-17 04:53:56', '2026-11-17 04:53:56');

-- --------------------------------------------------------

--
-- Table structure for table `post_quiz_results`
--

CREATE TABLE `post_quiz_results` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `post_id` bigint(20) UNSIGNED NOT NULL,
  `result_title` varchar(500) NOT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(500) DEFAULT NULL,
  `min_correct_count` int(11) NOT NULL DEFAULT 0,
  `max_correct_count` int(11) NOT NULL DEFAULT 0,
  `result_order` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `post_quiz_results`
--

INSERT INTO `post_quiz_results` (`id`, `post_id`, `result_title`, `description`, `image_path`, `min_correct_count`, `max_correct_count`, `result_order`, `created_at`, `updated_at`) VALUES
(1, 8, 'அருமை! நீங்கள் கல்கியின் உண்மையான தீவிர வாசகர்!', 'அனைத்து கேள்விகளுக்கும் துல்லியமாக பதிலளித்துள்ளீர்கள். சோழ சாம்ராஜ்யத்தின் வரலாற்றை முழுமையாக உணர்ந்துள்ளீர்கள்.', NULL, 2, 3, 1, '2026-11-16 23:56:42', '2026-11-16 23:56:42'),
(2, 8, 'நன்று! நாவலை மீண்டும் ஒருமுறை வாசித்துப் பாருங்கள்!', 'நல்ல முயற்சி. மீண்டும் ஒருமுறை அத்தியாயங்களை வாசித்து உங்கள் நினைவை புதுப்பித்துக் கொள்ளலாம்.', NULL, 0, 1, 2, '2026-11-16 23:56:42', '2026-11-16 23:56:42'),
(3, 10, 'சாகசமும் கம்பீரமும் நிறைந்த வல்லவரையன் வந்தியத்தேவன்!', 'நீங்கள் எல்லையற்ற தைரியம், நகைச்சுவை உணர்வு மற்றும் எந்த ஒரு இக்கட்டான சூழலிலும் சாதுரியமாக விடை காணும் ஆற்றல் கொண்டவர். நண்பர்களுக்காக எதையும் செய்யத் துணிவீர்கள். உங்கள் உற்சாகமான குணம் அனைவரையும் கவரும்!', 'assets/covers/ponniyin_selvan.svg', 0, 0, 1, '2026-11-17 04:53:56', '2026-11-17 04:53:56'),
(4, 10, 'அரசியல் சாதுரியம் மிக்க இளைய பிராட்டி குந்தவை!', 'நீங்கள் கூர்மையான அறிவாற்றல், திட்டமிட்டு காய் நகர்த்தும் தலைமைப் பண்பு மற்றும் தொலைநோக்குப் பார்வை கொண்டவர். உணர்ச்சிவசப்படாமல் நிதானமாக முடிவெடுத்து சவால்களை உங்களுக்கு சாதகமாக மாற்றுவீர்கள்!', 'assets/covers/en_mogath_theeye.svg', 0, 0, 2, '2026-11-17 04:53:56', '2026-11-17 04:53:56'),
(5, 10, 'அன்பும் தியாகமும் நிறைந்த அருள்மொழி வர்மன் (ராஜராஜ சோழன்)!', 'நீங்கள் மக்கள் மீது பேரன்பு, அரியணையை விட தர்மத்தை பெரிதாக மதிக்கும் உன்னத உள்ளம் கொண்டவர். அமைதியும் அடக்கமும் உங்கள் பேராயுதம். உங்கள் நேர்மை அனைவரையும் தலைவணங்க வைக்கும்!', 'assets/covers/aadhi_mudhal.svg', 0, 0, 3, '2026-11-17 04:53:56', '2026-11-17 04:53:56'),
(6, 10, 'கூர்மையான அறிவும் மர்மமும் கொண்ட நந்தினி தேவி!', 'நீங்கள் அதீத புத்திக்கூர்மை, வசியப்படுத்தும் வசீகரம் மற்றும் எவரிடமும் எளிதில் பணிந்து போகாத அசைக்க முடியாத தன்னம்பிக்கை கொண்டவர். உங்கள் உள்ளத்தை யாராலும் எளிதில் ஊகிக்க முடியாது!', 'assets/covers/vanjathin_madiyil.svg', 0, 0, 4, '2026-11-17 04:53:56', '2026-11-17 04:53:56');

-- --------------------------------------------------------

--
-- Table structure for table `post_tags`
--

CREATE TABLE `post_tags` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `post_id` bigint(20) UNSIGNED NOT NULL,
  `tag_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `post_tags`
--

INSERT INTO `post_tags` (`id`, `post_id`, `tag_id`) VALUES
(1, 3, 1),
(2, 3, 2),
(3, 3, 7),
(4, 4, 1),
(5, 4, 2),
(8, 6, 5),
(9, 6, 3),
(10, 6, 7),
(11, 7, 1),
(12, 7, 2),
(13, 8, 6),
(14, 8, 2),
(17, 5, 8),
(18, 5, 9),
(21, 9, 10),
(22, 9, 11),
(23, 5, 4),
(24, 5, 1),
(25, 10, 6),
(26, 10, 2),
(27, 10, 1),
(28, 9, 3),
(29, 9, 7);

-- --------------------------------------------------------

--
-- Table structure for table `reactions`
--

CREATE TABLE `reactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `post_id` bigint(20) UNSIGNED NOT NULL,
  `re_like` int(11) NOT NULL DEFAULT 0,
  `re_dislike` int(11) NOT NULL DEFAULT 0,
  `re_love` int(11) NOT NULL DEFAULT 0,
  `re_funny` int(11) NOT NULL DEFAULT 0,
  `re_angry` int(11) NOT NULL DEFAULT 0,
  `re_sad` int(11) NOT NULL DEFAULT 0,
  `re_wow` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reactions`
--

INSERT INTO `reactions` (`id`, `post_id`, `re_like`, `re_dislike`, `re_love`, `re_funny`, `re_angry`, `re_sad`, `re_wow`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 0, 0, 0, 0, 0, 0, '2026-11-12 00:20:02', '2026-11-12 00:21:05'),
(2, 3, 64, 0, 52, 2, 0, 1, 38, '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(3, 4, 45, 0, 38, 0, 0, 0, 42, '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(4, 5, 88, 0, 74, 1, 0, 0, 95, '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(5, 6, 58, 0, 62, 0, 0, 2, 20, '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(6, 7, 92, 0, 81, 1, 0, 0, 44, '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(7, 8, 77, 0, 59, 8, 0, 0, 51, '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(8, 9, 61, 0, 73, 2, 0, 3, 22, '2026-11-16 23:56:42', '2026-11-16 23:56:42'),
(9, 10, 92, 0, 84, 5, 0, 0, 67, '2026-11-17 04:53:56', '2026-11-17 04:53:56');

-- --------------------------------------------------------

--
-- Table structure for table `roles_permissions`
--

CREATE TABLE `roles_permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role` varchar(50) NOT NULL,
  `admin_panel_access` tinyint(1) NOT NULL DEFAULT 0,
  `add_post` tinyint(1) NOT NULL DEFAULT 0,
  `manage_all_posts` tinyint(1) NOT NULL DEFAULT 0,
  `manage_own_posts` tinyint(1) NOT NULL DEFAULT 0,
  `manage_users` tinyint(1) NOT NULL DEFAULT 0,
  `change_user_roles` tinyint(1) NOT NULL DEFAULT 0,
  `manage_categories` tinyint(1) NOT NULL DEFAULT 0,
  `manage_comments` tinyint(1) NOT NULL DEFAULT 0,
  `manage_advertisements` tinyint(1) NOT NULL DEFAULT 0,
  `general_settings` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles_permissions`
--

INSERT INTO `roles_permissions` (`id`, `role`, `admin_panel_access`, `add_post`, `manage_all_posts`, `manage_own_posts`, `manage_users`, `change_user_roles`, `manage_categories`, `manage_comments`, `manage_advertisements`, `general_settings`, `created_at`, `updated_at`) VALUES
(1, 'admin', 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, '2026-11-11 22:56:42', '2026-11-11 22:56:42'),
(2, 'moderator', 1, 1, 1, 1, 1, 0, 1, 1, 1, 0, '2026-11-11 22:56:42', '2026-11-11 22:56:42'),
(3, 'author', 1, 1, 0, 1, 0, 0, 0, 0, 0, 0, '2026-11-11 22:56:42', '2026-11-11 22:56:42'),
(4, 'user', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '2026-11-11 22:56:42', '2026-11-11 22:56:42');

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
('3YQMVu3mfhoYd5vYZgJINppmpdWxK9dDSP8c7C3H', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-IN) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMXV1b3dmWFhhWkZxbnZZZmRNcEFObkQ0clpvaTBaaUx5eVoxcWN1ciI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NjY6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wb3N0L21hemhhaW11Z2lsLWthYWRoYWwtY2hhcHRlci0xLWF1ZGlvYm9vayI7czo1OiJyb3V0ZSI7czoxODoiZnJvbnRlbmQucG9zdC5zaG93Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1794894907),
('4HDhyE3RXLn3H5Rtvszblfc1l4Rw7xHQOu4AZeBa', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-IN) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoielhUSkJ1T0c1VUtzNFdDTW5xYTFibkx2V0tYdk5LQzF2TTBZWFFNTiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzQ6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wb3N0L3RvcC01LWFsbC10aW1lLWdyZWF0ZXN0LXRhbWlsLWhpc3RvcmljYWwtbm92ZWxzIjtzOjU6InJvdXRlIjtzOjE4OiJmcm9udGVuZC5wb3N0LnNob3ciO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1794894907),
('6QAvgZsxEqgyFitgLbQZTRrRabWhpSY08gEQ4Sqd', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiU2dYZ1I3eHU5OXlOQmVDazBIQWZwU1d5UG9vYjR4UTJ6OW0wVE5LTyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDI6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wcm9maWxlL3N1amFjaGFuZHJhbiI7czo1OiJyb3V0ZSI7czoyMzoiZnJvbnRlbmQuYXV0aG9yLnByb2ZpbGUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1794471047),
('ACI4Q2iGebh6V5TpeGURrfrJKrasg5bbO8EWYCJn', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-IN) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicE5nMjZudUh5MkpyS2VBcEJmMnpjc3pjYk1VT1hwdllKV0xQRGduVyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NjU6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wb3N0L2Nob2xhLWVtcGlyZS1oaXN0b3JpY2FsLWdhbGxlcnktcGhvdG9zIjtzOjU6InJvdXRlIjtzOjE4OiJmcm9udGVuZC5wb3N0LnNob3ciO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1794894906),
('BQlE2isaA8X4HGF35KJQ5eJtYD4kDjI1mfAHehJ3', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-IN) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMmlKTjZYMlJmNklYbjI1SzczY1ZQRml4S0pYM3pCUnhwTURMWUhYeSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wb3N0L3RoYW5qYXZ1ci1iaWctdGVtcGxlLXNlY3JldHMtZG9jdW1lbnRhcnktdmlkZW8iO3M6NToicm91dGUiO3M6MTg6ImZyb250ZW5kLnBvc3Quc2hvdyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1794893757),
('cigxsiXmj4tvJedzZYgOmtwdsicnyTkDXie91JRM', 1, '127.0.0.1', 'Symfony', 'YTo1OntzOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6NjoiX3Rva2VuIjtzOjQwOiJXQWxpaGEzS2U4b1lnYXNzNlNidXBzZkZ4c1JTZGlNTnA3WHZSY0l2IjtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiNzAxNjc1YTE5ZjNlYWFlZDRiOGZjNjJjYmI0NmY3MzU4ZmNkOWE5MDJhMWJmYzRlOTI2Mjc3MmZlODZmMzAxYyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDg6Imh0dHA6Ly9sb2NhbGhvc3QvYWRtaW4vYWRkLXBvc3Q/dHlwZT1zb3J0ZWRfbGlzdCI7czo1OiJyb3V0ZSI7czoxODoiYWRtaW4ucG9zdHMuY3JlYXRlIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1794903923),
('DTwa8pOJknwGTCLVyjaJv53d2mePMl0ZvM5LxJx9', NULL, '127.0.0.1', 'Symfony', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSWVlWjJDblR5aGx6eU5oV1o2U2NsRUVLZTE4SE1xSWlVRW90YUdsQSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly9sb2NhbGhvc3QiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1794893418),
('h5ibGxub2hIekbKseskF1zo9morx7jUhGbKw8BiS', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-IN) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMFY5cFNaZTZ6OFRFZlJ6Q1dkVVF2czBmekp6ZldwVVp2bVVQQmREcCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wb3N0L3Bvbm5peWluLXNlbHZhbi1tZWdhLXRyaXZpYS1xdWl6IjtzOjU6InJvdXRlIjtzOjE4OiJmcm9udGVuZC5wb3N0LnNob3ciO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1794894907),
('Jao1u8n63ohqXw3DAS7cK0v49hv95lLiEmTgNYDc', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-IN) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidmVUSjhuN1VYamRFU1pibTJOYVlpbzRXdUJnSVpvcTRvWWF6QmN3aSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wb3N0L3RoYW5qYXZ1ci1iaWctdGVtcGxlLXNlY3JldHMtZG9jdW1lbnRhcnktdmlkZW8iO3M6NToicm91dGUiO3M6MTg6ImZyb250ZW5kLnBvc3Quc2hvdyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1794894894),
('KcIQgPJliH3vl2GpnDuwUXgQJbYnBzXp8jqEcNlc', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-IN) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidHVVb3o1MEpJVm5ETXRDVXVDalNrOUdhWnU0c1JIVFFGcVdqS0JTMyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1794896100),
('m11lkXcomu7lBfywAIiX3hO8iOPb4Fhpowz54rik', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-IN) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaDhWYW1pcENWWGZmdDUzN0NQbUt6SFlzQTlOR1pxSklRcHF2RlAwMiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1794896111),
('mAn8fFe4ZL4dNb9kjB34bXNfdWR0g5dZllQcO2TX', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-IN) WindowsPowerShell/5.1.19041.6456', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiT2x4bTBPQVhTOGVxYzZFdWhXNHF6RU1MdEJBMVZlc0l2aDRYQlFZZyI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo0OToiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2FkbWluL2FkZC1wb3N0P3R5cGU9Z2FsbGVyeSI7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjQ5OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvYWRtaW4vYWRkLXBvc3Q/dHlwZT1nYWxsZXJ5IjtzOjU6InJvdXRlIjtzOjE4OiJhZG1pbi5wb3N0cy5jcmVhdGUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1794898568),
('MbYAcLZD1N9X3DRdTlcIcwO0EJJaGA82Ied2zWJi', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-IN) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibFNIam5LRmhud291MThaY2JWYnVBRXVBUUJEb0M2djFXZGFjQmFYVyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NjI6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9jYXRlZ29yeS9oaXN0b3JpY2FsLW5vdmVscy9jaG9sYS1oaXN0b3J5IjtzOjU6InJvdXRlIjtzOjI3OiJmcm9udGVuZC5zdWJjYXRlZ29yeS5wcmVmaXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1794893927),
('MLgd4A7s9sj1CWcslpNM6ue70ATS8G1Q1n3JC2ZU', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-IN) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiazVIclJydlY5NlZoeGVoaktNWnZGY01aT3BQY3ZzZ1ZjaW9hZUZTRCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wb3N0L3RoYW5qYXZ1ci1iaWctdGVtcGxlLXNlY3JldHMtZG9jdW1lbnRhcnktdmlkZW8iO3M6NToicm91dGUiO3M6MTg6ImZyb250ZW5kLnBvc3Quc2hvdyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1794896101),
('nhGXx6djvEnvCCj0ZWmkiG24R3l5RQmZl3ihfXOX', 1, '127.0.0.1', 'Symfony', 'YTo1OntzOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6NjoiX3Rva2VuIjtzOjQwOiJPSUdqaEFlSllPZHBjQ01DMllRbXlBWUlHQ2hUTHlaTG5mRmZUZXRrIjtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiNzAxNjc1YTE5ZjNlYWFlZDRiOGZjNjJjYmI0NmY3MzU4ZmNkOWE5MDJhMWJmYzRlOTI2Mjc3MmZlODZmMzAxYyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly9sb2NhbGhvc3QvYWRtaW4vY2F0ZWdvcmllcyI7czo1OiJyb3V0ZSI7czoyMjoiYWRtaW4uY2F0ZWdvcmllcy5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1794893433),
('olur5xXWDnE7qKXKwUaxMWA77MwLxCeXV3moAm1p', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-IN) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidFI0Ymx6YldYV0d6Y3I4QmhEd05sQjBOb21ZZERldkJma1c5M3pYcyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDg6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9jYXRlZ29yeS9oaXN0b3JpY2FsLW5vdmVscyI7czo1OiJyb3V0ZSI7czoyNDoiZnJvbnRlbmQuY2F0ZWdvcnkucHJlZml4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1794893893),
('pHpTlWIefxah8yJkTt14Gbz4KjFUHnEcENdqVRqR', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-IN) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRWRXYmFsanlad0ZROTNjUTMxOERpN0huUDR6Z2lyUkFUbUd1RUJpYiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wb3N0L3RoYW5qYXZ1ci1iaWctdGVtcGxlLXNlY3JldHMtZG9jdW1lbnRhcnktdmlkZW8iO3M6NToicm91dGUiO3M6MTg6ImZyb250ZW5kLnBvc3Quc2hvdyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1794894906),
('s4QN4apGg49nHmFQfDiOTQWQ6AVlvp8goWn96JMe', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicERweTVzNGxyYVVLQmZVUW91QnhySlF4a3ZzNzQzZ2FWUmJIRU9DbSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1794472053),
('UOxe5GvM3ectrW5X7qynfqsuKpDsLDS0m91jcAEU', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-IN) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiV25WRUFwb2xMbDZJQzVlN0t3WnM2Z25NQkNLWFlTT29QdEF0b3JEYyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NjU6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wb3N0L3Bvbm5peWluLXNlbHZhbi12YW5kaGl5YXRoZXZhbi1wYXlhbmFtIjtzOjU6InJvdXRlIjtzOjE4OiJmcm9udGVuZC5wb3N0LnNob3ciO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1794893817),
('wis602prcn8s8oAghRGGzFQMX8np32sUP7ct1EGX', 1, '127.0.0.1', 'Symfony', 'YTo1OntzOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6NjoiX3Rva2VuIjtzOjQwOiI1VlcxQnFLZ21ybU96N2ZJUGNjVEluNWZJTGZhUkVzcUx2RGV2Z1pGIjtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiNzAxNjc1YTE5ZjNlYWFlZDRiOGZjNjJjYmI0NmY3MzU4ZmNkOWE5MDJhMWJmYzRlOTI2Mjc3MmZlODZmMzAxYyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly9sb2NhbGhvc3QvYWRtaW4vZWRpdC1wb3N0LzciO3M6NToicm91dGUiO3M6MTY6ImFkbWluLnBvc3RzLmVkaXQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1794904095),
('wYr1gMgDoGF4NjWSLq0iCJ4EzwgdaqPaNu7taDPw', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-IN) WindowsPowerShell/5.1.19041.6456', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMWs0UjlZNWFrcmZlWklobnVnRTVSRnp5Z1JXcDMzTmxvMzg5MnZHcSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1794893655),
('yD8glFhyVyzfiZW3jy9EIVoFPkYBOzlMzXcm8cMN', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiREZaMENxeTRXVERxcmh0ZTIxWGRENndMN2dhdmxBbEZXM2FyQXdrZCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzg6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9uYXZpZ2F0aW9uIjtzOjU6InJvdXRlIjtzOjEwOiJuYXZpZ2F0aW9uIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiNzAxNjc1YTE5ZjNlYWFlZDRiOGZjNjJjYmI0NmY3MzU4ZmNkOWE5MDJhMWJmYzRlOTI2Mjc3MmZlODZmMzAxYyI7fQ==', 1794916558);

-- --------------------------------------------------------

--
-- Table structure for table `sorted_list_items`
--

CREATE TABLE `sorted_list_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `post_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(500) NOT NULL,
  `content` longtext DEFAULT NULL,
  `image_path` varchar(500) DEFAULT NULL,
  `image_description` varchar(500) DEFAULT NULL,
  `item_order` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sorted_list_items`
--

INSERT INTO `sorted_list_items` (`id`, `post_id`, `title`, `content`, `image_path`, `image_description`, `item_order`, `created_at`, `updated_at`) VALUES
(1, 7, '1. பொன்னியின் செல்வன் - கல்கி கிருஷ்ணமூர்த்தி', 'சோழ பேரரசின் அரசியல் சூழ்ச்சிகள், வந்தியத்தேவனின் வீரம், நந்தினியின் பழிவாங்கும் தாகம், குந்தவையின் ராஜதந்திரம் என அனைத்து சுவைகளையும் உள்ளடக்கிய தமிழ் நாவல்களின் மகுடம்.', 'assets/covers/ponniyin_selvan.svg', NULL, 1, '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(2, 7, '2. சிவகாமியின் சபதம் - கல்கி கிருஷ்ணமூர்த்தி', 'பல்லவ - சாளுக்கியப் போரின் பின்னணியில் பரதநாட்டிய கலைஞர் சிவகாமியின் சபதமும், முதலாம் நரசிம்ம பல்லவனின் ஒப்பற்ற காதலும் கண்ணீரும் நிறைந்த காவியம்.', 'assets/covers/mazhaimugil.svg', NULL, 2, '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(3, 7, '3. வீரயுக நாயகன் வேள்பாரி - சு. வெங்கடேசன்', 'மூவேந்தர்களை எதிர்த்து பறம்பு மலையைக் காத்த கொடைவள்ளல் கபிலரின் நண்பன் வேள்பாரியின் வீரம், இயற்கை மருத்துவம் மற்றும் மலைவாழ் மக்களின் வாழ்வியலை வெளிப்படுத்தும் மகத்தான படைப்பு.', 'assets/covers/vanjathin_madiyil.svg', NULL, 3, '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(4, 7, '4. பார்த்திபன் கனவு - கல்கி கிருஷ்ணமூர்த்தி', 'சோழ நாட்டின் சுதந்திரத்திற்காக தன்னுயிர் நீத்த பார்த்திப மகாராஜாவின் கனவை நனவாக்கும் விக்கிரம சோழனின் வீர வரலாறு.', 'assets/covers/aadhi_mudhal.svg', NULL, 4, '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(5, 7, '5. யவன ராணி - சாண்டில்யன்', 'கடல் கடந்து வாணிபம் செய்த தமிழ் மாலுமிகளின் சாகசங்களும், கிரேக்க - உரோமானிய உலகோடு தமிழர்கள் கொண்டிருந்த உறவும் கண்முன் விரியும் நாவல்.', 'assets/covers/en_mogath_theeye.svg', NULL, 5, '2026-11-16 23:56:41', '2026-11-16 23:56:41');

-- --------------------------------------------------------

--
-- Table structure for table `tags`
--

CREATE TABLE `tags` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tag` varchar(255) NOT NULL,
  `tag_slug` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tags`
--

INSERT INTO `tags` (`id`, `tag`, `tag_slug`, `created_at`, `updated_at`) VALUES
(1, 'வரலாறு', 'history', '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(2, 'பொன்னியின்செல்வன்', 'ponniyin-selvan', '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(3, 'காதல்', 'romance', '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(4, 'வீடியோ', 'video', '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(5, 'Audiobook', 'audiobook', '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(6, 'வினாடிவினா', 'quiz', '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(7, 'சுஜாசந்திரன்', 'sujachandran', '2026-11-16 23:56:41', '2026-11-16 23:56:41'),
(8, 'வீடியோ', 'tag-9c589adfb81d72813a3d78be733b41be', '2026-11-17 00:12:26', '2026-11-17 00:12:26'),
(9, 'வரலாறு', 'tag-6a101c5ae4b618a40ca41408523d8e9c', '2026-11-17 00:12:26', '2026-11-17 00:12:26'),
(10, 'காதல்', 'tag-8a14cd2f67ef36768108eb4ba2443191', '2026-11-17 00:33:09', '2026-11-17 00:33:09'),
(11, 'சுஜாசந்திரன்', 'tag-493b7b49c61613634bfeaa0060d4a059', '2026-11-17 00:33:09', '2026-11-17 00:33:09');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) NOT NULL DEFAULT 'user',
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `avatar` varchar(255) DEFAULT NULL,
  `about_me` text DEFAULT NULL,
  `facebook_url` varchar(500) DEFAULT NULL,
  `twitter_url` varchar(500) DEFAULT NULL,
  `instagram_url` varchar(500) DEFAULT NULL,
  `pinterest_url` varchar(500) DEFAULT NULL,
  `linkedin_url` varchar(500) DEFAULT NULL,
  `vk_url` varchar(500) DEFAULT NULL,
  `youtube_url` varchar(500) DEFAULT NULL,
  `balance` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_pageviews` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `slug`, `email`, `email_verified_at`, `password`, `role`, `status`, `avatar`, `about_me`, `facebook_url`, `twitter_url`, `instagram_url`, `pinterest_url`, `linkedin_url`, `vk_url`, `youtube_url`, `balance`, `total_pageviews`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'சுஜா சந்திரன்', 'sujachandran', 'sujachandran', 'admin@gmail.com', '2026-11-06 23:33:57', '$2y$12$mNMXoSh9DxuEGPTHxz/9.ONNNOm3T2BZ3E2347K7tLpGjZPFN58l6', 'admin', 1, 'images/sujachandran-avatar.svg', 'பிரபல தமிழ் நாவலாசிரியர் மற்றும் எழுத்தாளர். கற்பனை, காதல் மற்றும் வரலாற்று தொடர்களின் படைப்பாளி.', NULL, NULL, NULL, NULL, NULL, NULL, 'https://kalyanavaibhavam.com/', 0.00, 0, 'iwE6SqZlbUPyCeHToC6gCyWdAKl5KGL4GzgAdIZYeyywzXeZBGPFihF3vpnk', '2026-11-06 23:33:57', '2026-11-16 23:56:40'),
(3, 'tharik', 'tharik', NULL, 'tharik@gmail.com', NULL, '$2y$12$9ROd0xzUXJUXc5mHaxFXvuGLM/eSJyVWHWDvxhXdRF.mTSOKbs3g2', 'user', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0, '07ZYf6bx0JFk9Q5MoCJdeUP7O3ZcN2MOQ10dkYfnOb6hBkZkTLmJgvxTZ2wk', '2026-11-11 23:53:42', '2026-11-11 23:53:42');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `categories_name_slug_index` (`name_slug`),
  ADD KEY `categories_parent_id_index` (`parent_id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `comments_parent_id_index` (`parent_id`),
  ADD KEY `comments_post_id_index` (`post_id`),
  ADD KEY `comments_user_id_index` (`user_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `gallery_items`
--
ALTER TABLE `gallery_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `gallery_items_post_id_index` (`post_id`);

--
-- Indexes for table `general_settings`
--
ALTER TABLE `general_settings`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `media_images`
--
ALTER TABLE `media_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `media_images_file_name_index` (`file_name`),
  ADD KEY `media_images_user_id_index` (`user_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pages_lang_id_index` (`lang_id`),
  ADD KEY `pages_slug_index` (`slug`),
  ADD KEY `pages_parent_id_index` (`parent_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `posts_title_slug_index` (`title_slug`),
  ADD KEY `posts_category_id_index` (`category_id`),
  ADD KEY `posts_subcategory_id_index` (`subcategory_id`),
  ADD KEY `posts_user_id_index` (`user_id`),
  ADD KEY `posts_post_type_index` (`post_type`);

--
-- Indexes for table `post_files`
--
ALTER TABLE `post_files`
  ADD PRIMARY KEY (`id`),
  ADD KEY `post_files_post_id_index` (`post_id`);

--
-- Indexes for table `post_images`
--
ALTER TABLE `post_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `post_images_post_id_index` (`post_id`);

--
-- Indexes for table `post_quiz_answers`
--
ALTER TABLE `post_quiz_answers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `post_quiz_answers_question_id_index` (`question_id`),
  ADD KEY `post_quiz_answers_post_id_index` (`post_id`);

--
-- Indexes for table `post_quiz_questions`
--
ALTER TABLE `post_quiz_questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `post_quiz_questions_post_id_index` (`post_id`);

--
-- Indexes for table `post_quiz_results`
--
ALTER TABLE `post_quiz_results`
  ADD PRIMARY KEY (`id`),
  ADD KEY `post_quiz_results_post_id_index` (`post_id`);

--
-- Indexes for table `post_tags`
--
ALTER TABLE `post_tags`
  ADD PRIMARY KEY (`id`),
  ADD KEY `post_tags_post_id_index` (`post_id`),
  ADD KEY `post_tags_tag_id_index` (`tag_id`);

--
-- Indexes for table `reactions`
--
ALTER TABLE `reactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reactions_post_id_index` (`post_id`);

--
-- Indexes for table `roles_permissions`
--
ALTER TABLE `roles_permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_permissions_role_unique` (`role`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `sorted_list_items`
--
ALTER TABLE `sorted_list_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sorted_list_items_post_id_index` (`post_id`);

--
-- Indexes for table `tags`
--
ALTER TABLE `tags`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tags_tag_slug_index` (`tag_slug`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD UNIQUE KEY `users_slug_unique` (`slug`),
  ADD KEY `users_role_index` (`role`),
  ADD KEY `users_status_index` (`status`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gallery_items`
--
ALTER TABLE `gallery_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `general_settings`
--
ALTER TABLE `general_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `media_images`
--
ALTER TABLE `media_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=78;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `post_files`
--
ALTER TABLE `post_files`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `post_images`
--
ALTER TABLE `post_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `post_quiz_answers`
--
ALTER TABLE `post_quiz_answers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `post_quiz_questions`
--
ALTER TABLE `post_quiz_questions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `post_quiz_results`
--
ALTER TABLE `post_quiz_results`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `post_tags`
--
ALTER TABLE `post_tags`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `reactions`
--
ALTER TABLE `reactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `roles_permissions`
--
ALTER TABLE `roles_permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `sorted_list_items`
--
ALTER TABLE `sorted_list_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tags`
--
ALTER TABLE `tags`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
