-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 06, 2024 at 06:18 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mahabidya`
--

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` bigint UNSIGNED NOT NULL,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tag` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `ref_link` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `meta_keyword` mediumtext COLLATE utf8mb4_unicode_ci,
  `status` tinyint NOT NULL DEFAULT '0',
  `created_by` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `category`, `name`, `slug`, `tag`, `description`, `ref_link`, `image`, `meta_title`, `meta_keyword`, `status`, `created_by`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Singham Again box office collection day 2 (updated live): The Ajay Devgn-led multi-starrer action drama is on course for a big Saturday at the ticket window.', 'singham-again-box-office-collection-day-2-updated-live-the-ajay-devgn-led-multi-starrer-action-drama-is-on-course-for-a-big-saturday-at-the-ticket-window', 'Singham Again box office collection day 2', '<p style=\"-webkit-tap-highlight-color: rgba(0, 0, 0, 0); padding: 0px 0px 8px; margin-right: 0px; margin-bottom: 0px; margin-left: 0px; list-style-type: none; outline: none; overflow-wrap: break-word; color: rgb(66, 66, 66); font-size: 18px; line-height: 26px; font-family: Lato, sans-serif;\">is going from strength to strength on its opening weekend. Rohit Shetty\'s latest Cop Universe film had a bumper start, earning&nbsp;<span class=\"webrupee\" style=\"-webkit-tap-highlight-color: rgba(0, 0, 0, 0); padding: 0px; margin: 0px; list-style-type: none; outline: none; overflow-wrap: break-word; font-family: Arial, Helvetica, sans-serif;\">₹</span>43.50 crore on Friday. Saturday has proven to be just as good for the multi-starrer action film as it has shown great promise right from the morning shows. We update the day 2 box office collections of the film live all through the day. (<strong style=\"-webkit-tap-highlight-color: rgba(0, 0, 0, 0); padding: 0px; margin: 0px; list-style-type: none; outline: none; overflow-wrap: break-word;\">Also read:&nbsp;</strong><a class=\"manualbacklink\" target=\"_blank\" href=\"https://www.hindustantimes.com/entertainment/bollywood/singham-again-box-office-collection-day-1-updated-live-ajay-devgn-rohit-shettys-movie-gets-a-bumper-opening-101730461385183.html\" style=\"-webkit-tap-highlight-color: rgba(0, 0, 0, 0); padding: 0px; margin: 0px; list-style-type: none; outline: none; text-decoration: none; overflow-wrap: break-word; color: rgb(0, 177, 205); cursor: pointer;\"><strong style=\"-webkit-tap-highlight-color: rgba(0, 0, 0, 0); padding: 0px; margin: 0px; list-style-type: none; outline: none; overflow-wrap: break-word;\">Singham Again box office collection day 1: Ajay Devgn\'s film off to a roaring start with&nbsp;<span class=\"webrupee\" style=\"-webkit-tap-highlight-color: rgba(0, 0, 0, 0); padding: 0px; margin: 0px; list-style-type: none; outline: none; overflow-wrap: break-word; font-family: Arial, Helvetica, sans-serif;\">₹</span>43 crore</strong></a><strong style=\"-webkit-tap-highlight-color: rgba(0, 0, 0, 0); padding: 0px; margin: 0px; list-style-type: none; outline: none; overflow-wrap: break-word;\">)</strong></p><figure class=\"\" style=\"-webkit-tap-highlight-color: rgba(0, 0, 0, 0); padding: 0px; margin-top: 5px; margin-bottom: 15px; list-style-type: none; outline: none; overflow-wrap: break-word; position: relative; font-family: Lato, sans-serif; font-size: medium;\"><span style=\"-webkit-tap-highlight-color: rgba(0, 0, 0, 0); padding: 0px 0px 411.212px; margin: 0px; list-style-type: none; outline: none; overflow-wrap: break-word; overflow: hidden; position: relative; display: block;\"><picture style=\"-webkit-tap-highlight-color: rgba(0, 0, 0, 0); padding: 0px; margin: 0px; list-style-type: none; outline: none; overflow-wrap: break-word;\"><source media=\"(max-width:767px)\" srcset=\"https://www.hindustantimes.com/ht-img/img/2024/11/02/400x225/singham_again_1728289067774_1730532053297.png\" alt=\"Singham Again box office collection day 2 (updated live): The Ajay Devgn-Rohit Shetty is tracking well for a blockbuster Saturday\" title=\"Singham Again box office collection day 2 (updated live): The Ajay Devgn-Rohit Shetty is tracking well for a blockbuster Saturday\" style=\"-webkit-tap-highlight-color: rgba(0, 0, 0, 0); padding: 0px; margin: 0px; list-style-type: none; outline: none; overflow-wrap: break-word;\"></picture></span></figure>', NULL, '1730540065.jpg', 'Singham Again box office collection day 2', 'Singham Again box office collection day 2', 0, 2, '2024-11-02 04:04:25', '2024-11-02 04:04:25'),
(2, NULL, 'Bloody Beggar Review', 'bloody-beggar-review', 'Bloody Beggar Review', '<p><span style=\"font-size: 14.4px;\">The latest Kavin starrer&nbsp; Bloody Beggar, directed by Sivabalan Muthukumar and produced by director Nelson, is a wacky black comedy that fails to utilize its unique premise due to all these contrasting themes and treatments one gets to see in it. The film sort of dangles between being a black comedy to being a sentimental revenge tale, and that swinging sort of irritates you as a viewer. The quirkiness in the writing keeps us interested in the film to an extent, but after a point, it feels like a stretched-out version of a simple concept.</span></p>', NULL, '1730540143.jpg', 'bloody sugar', 'bloody sugar', 0, 2, '2024-11-02 04:05:43', '2024-11-02 04:05:43');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` bigint UNSIGNED NOT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `blog_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `website` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `comment`, `blog_id`, `name`, `email`, `website`, `created_at`, `updated_at`) VALUES
(1, 'nice movie', '1', 'Khursid', 'user@gmail.com', NULL, '2024-11-02 04:19:00', '2024-11-02 04:19:00');

-- --------------------------------------------------------

--
-- Table structure for table `enquirys`
--

CREATE TABLE `enquirys` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `website` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `gallerys`
--

CREATE TABLE `gallerys` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `project` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `details` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2014_10_12_100000_create_password_resets_table', 1),
(4, '2019_08_19_000000_create_failed_jobs_table', 1),
(5, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(6, '2023_11_30_101100_create_blogs_table', 1),
(7, '2023_11_30_101519_create_comments_table', 1),
(8, '2023_11_30_101754_create_enquirys_table', 1),
(9, '2023_11_30_101907_create_subscribers_table', 1),
(10, '2023_12_13_093102_create_gallerys_table', 1),
(11, '2024_10_29_103216_create_videos_table', 1),
(12, '2024_11_02_071919_create_viewers_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subscribers`
--

CREATE TABLE `subscribers` (
  `id` bigint UNSIGNED NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role_as` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role_as`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'a@gmail.com', NULL, '$2y$12$o5/kPEUZGy90SPZAqHb.rO.XhaKV99e1xfFoHcxNGVy5YnhM9G7xW', '1', NULL, '2024-10-29 05:33:01', '2024-10-29 05:33:01'),
(2, 'User', 'user@gmail.com', NULL, '$2y$12$UydOz8Ujvc/FCayZqhOmhO0qV0hc8PV.Hsu4ByHLBRyIPbMqWOZia', '0', NULL, '2024-10-29 05:34:34', '2024-10-29 05:34:34');

-- --------------------------------------------------------

--
-- Table structure for table `videos`
--

CREATE TABLE `videos` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `duration` int NOT NULL,
  `views` int NOT NULL DEFAULT '0',
  `genre` json NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `thumbnail` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `video` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `videos`
--

INSERT INTO `videos` (`id`, `title`, `duration`, `views`, `genre`, `description`, `thumbnail`, `video`, `created_at`, `updated_at`) VALUES
(1, 'ewf', 4, 2, '[\"romantic\"]', 'wqe', 'thumbnails/zsJWZ47OR6OJtNoFt55BxQ5wMcZvk0wrKIvcL1Oe.jpg', 'videos/mIYVUkctsYvkIDQoP77uurqqBHaRvOZPh2lY0lP7.mp4', '2024-10-29 05:49:21', '2024-11-05 00:21:01'),
(2, 'dfg', 4, 1, '[\"drama\", \"action\", \"romcom\"]', 'fgg', 'thumbnails/DwcCIx2TGUz2AaS9ZMzlnqpKXtpEVWKF8TjeZLhM.jpg', 'videos/DettFO00gmI3bl4SkXVi0ksnYOuvyYdeqheNt2jK.mp4', '2024-10-29 05:51:14', '2024-11-05 01:08:52'),
(6, 'new', 4, 0, '[\"romantic\"]', '<p>wecv</p>', 'thumbnails/dkF9HlHCKjMskj0lKraPGYqdfWyHy97IGkq270UX.jpg', 'videos/gAIV9AxCh6ERKlZhwed42haRjCkJXtuORhzpOjKV.mp4', '2024-10-30 05:39:12', '2024-11-02 01:25:58');

-- --------------------------------------------------------

--
-- Table structure for table `viewers`
--

CREATE TABLE `viewers` (
  `id` bigint UNSIGNED NOT NULL,
  `first_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `viewers`
--

INSERT INTO `viewers` (`id`, `first_name`, `last_name`, `email`, `password`, `created_at`, `updated_at`) VALUES
(1, 'Khursid', 'Khan', 'a@gmail.com', '$2y$12$AEe1m9CBh2M3JH7z9EoPjOTwXvqvZRfYSCabqYhUK/OXziI0Hf3DW', '2024-11-02 01:59:05', '2024-11-02 01:59:05'),
(2, 'Khursid', 'Khan', 'b@gmail.com', '$2y$12$yXpsXbm5NSNCzt0zTX.ryeGOsPfyg.wkP3VqMV4YZxc3NkizSBi5.', '2024-11-02 02:36:17', '2024-11-02 02:36:17');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `blogs_slug_unique` (`slug`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `enquirys`
--
ALTER TABLE `enquirys`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `gallerys`
--
ALTER TABLE `gallerys`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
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
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `subscribers`
--
ALTER TABLE `subscribers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `subscribers_email_unique` (`email`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `videos`
--
ALTER TABLE `videos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `viewers`
--
ALTER TABLE `viewers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `viewers_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `enquirys`
--
ALTER TABLE `enquirys`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gallerys`
--
ALTER TABLE `gallerys`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `subscribers`
--
ALTER TABLE `subscribers`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `videos`
--
ALTER TABLE `videos`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `viewers`
--
ALTER TABLE `viewers`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
