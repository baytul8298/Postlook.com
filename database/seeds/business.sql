-- phpMyAdmin SQL Dump
-- version 4.9.7
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Aug 13, 2022 at 02:35 AM
-- Server version: 10.3.35-MariaDB-log-cll-lve
-- PHP Version: 7.4.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `disniecom_bd`
--

-- --------------------------------------------------------

--
-- Table structure for table `business_settings`
--

CREATE TABLE `business_settings` (
  `id` int(11) NOT NULL,
  `type` varchar(30) COLLATE utf8_unicode_ci NOT NULL,
  `value` longtext COLLATE utf8_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `business_settings`
--

INSERT INTO `business_settings` (`id`, `type`, `value`, `created_at`, `updated_at`) VALUES
(1, 'home_default_currency', '27', '2018-10-16 01:35:52', '2020-12-30 07:46:42'),
(2, 'system_default_currency', '27', '2018-10-16 01:36:58', '2020-12-30 07:46:42'),
(3, 'currency_format', '1', '2018-10-17 03:01:59', '2018-10-17 03:01:59'),
(4, 'symbol_format', '1', '2018-10-17 03:01:59', '2019-01-20 02:10:55'),
(5, 'no_of_decimals', '0', '2018-10-17 03:01:59', '2021-01-10 17:41:04'),
(6, 'product_activation', '0', '2018-10-28 01:38:37', '2019-02-04 01:11:41'),
(7, 'vendor_system_activation', '0', '2018-10-28 07:44:16', '2020-12-30 14:36:28'),
(8, 'show_vendors', '0', '2018-10-28 07:44:47', '2019-02-04 01:11:13'),
(9, 'paypal_payment', '0', '2018-10-28 07:45:16', '2019-01-31 05:09:10'),
(10, 'stripe_payment', '0', '2018-10-28 07:45:47', '2018-11-14 01:51:51'),
(11, 'cash_payment', '1', '2018-10-28 07:46:05', '2019-01-24 03:40:18'),
(12, 'payumoney_payment', '0', '2018-10-28 07:46:27', '2019-03-05 05:41:36'),
(13, 'best_selling', '1', '2018-12-24 08:13:44', '2019-02-14 05:29:13'),
(14, 'paypal_sandbox', '0', '2019-01-16 12:44:18', '2019-01-16 12:44:18'),
(15, 'sslcommerz_sandbox', '0', '2019-01-16 12:44:18', '2019-03-14 00:07:26'),
(16, 'sslcommerz_payment', '0', '2019-01-24 09:39:07', '2019-01-29 06:13:46'),
(17, 'vendor_commission', '20', '2019-01-31 06:18:04', '2019-04-13 06:49:26'),
(18, 'verification_form', '[{\"type\":\"text\",\"label\":\"Your name\"},{\"type\":\"text\",\"label\":\"Shop name\"},{\"type\":\"text\",\"label\":\"Email\"},{\"type\":\"text\",\"label\":\"License No\"},{\"type\":\"text\",\"label\":\"Full Address\"},{\"type\":\"text\",\"label\":\"Phone Number\"},{\"type\":\"file\",\"label\":\"Tax Papers\"}]', '2019-02-03 11:36:58', '2019-02-16 06:14:42'),
(19, 'google_analytics', '0', '2019-02-06 12:22:35', '2019-02-06 12:22:35'),
(20, 'facebook_login', '0', '2019-02-07 12:51:59', '2019-02-08 19:41:15'),
(21, 'google_login', '0', '2019-02-07 12:52:10', '2019-02-08 19:41:14'),
(22, 'twitter_login', '0', '2019-02-07 12:52:20', '2019-02-08 02:32:56'),
(23, 'payumoney_payment', '0', '2019-03-05 11:38:17', '2019-03-05 11:38:17'),
(24, 'payumoney_sandbox', '0', '2019-03-05 11:38:17', '2019-03-05 05:39:18'),
(36, 'facebook_chat', '1', '2019-04-15 11:45:04', '2022-05-17 22:12:58'),
(37, 'email_verification', '0', '2019-04-30 07:30:07', '2019-04-30 07:30:07'),
(38, 'wallet_system', '0', '2019-05-19 08:05:44', '2019-05-19 02:11:57'),
(39, 'coupon_system', '1', '2019-06-11 09:46:18', '2020-12-30 14:36:34'),
(40, 'current_version', '3.7', '2019-06-11 09:46:18', '2019-06-11 09:46:18'),
(41, 'instamojo_payment', '0', '2019-07-06 09:58:03', '2019-07-06 09:58:03'),
(42, 'instamojo_sandbox', '1', '2019-07-06 09:58:43', '2019-07-06 09:58:43'),
(43, 'razorpay', '0', '2019-07-06 09:58:43', '2019-07-06 09:58:43'),
(44, 'paystack', '0', '2019-07-21 13:00:38', '2019-07-21 13:00:38'),
(45, 'pickup_point', '0', '2019-10-17 11:50:39', '2019-10-17 11:50:39'),
(46, 'maintenance_mode', '0', '2019-10-17 11:51:04', '2019-10-17 11:51:04'),
(47, 'voguepay', '0', '2019-10-17 11:51:24', '2019-10-17 11:51:24'),
(48, 'voguepay_sandbox', '0', '2019-10-17 11:51:38', '2019-10-17 11:51:38'),
(50, 'category_wise_commission', '0', '2020-01-21 07:22:47', '2020-01-21 07:22:47'),
(51, 'conversation_system', '0', '2020-01-21 07:23:21', '2020-12-30 14:36:32'),
(52, 'guest_checkout_active', '1', '2020-01-22 07:36:38', '2020-01-22 07:36:38'),
(53, 'facebook_pixel', '0', '2020-01-22 11:43:58', '2020-01-22 11:43:58'),
(55, 'classified_product', '0', '2020-05-13 13:01:05', '2020-05-13 13:01:05'),
(56, 'pos_activation_for_seller', '0', '2020-06-11 09:45:02', '2020-06-11 09:45:02'),
(57, 'shipping_type', 'product_wise_shipping', '2020-07-01 13:49:56', '2020-07-01 13:49:56'),
(58, 'flat_rate_shipping_cost', '0', '2020-07-01 13:49:56', '2020-07-01 13:49:56'),
(59, 'shipping_cost_admin', '0', '2020-07-01 13:49:56', '2020-07-01 13:49:56'),
(60, 'payhere_sandbox', '0', '2020-07-30 18:23:53', '2020-07-30 18:23:53'),
(61, 'payhere', '0', '2020-07-30 18:23:53', '2020-07-30 18:23:53'),
(62, 'google_recaptcha', '0', '2020-08-17 07:13:37', '2020-08-17 07:13:37'),
(63, 'ngenius', '0', '2020-09-22 10:58:21', '2020-09-22 10:58:21'),
(64, 'header_logo', '547', '2020-11-16 07:26:36', '2022-06-12 22:02:12'),
(65, 'show_language_switcher', NULL, '2020-11-16 07:26:36', '2022-04-07 16:51:41'),
(66, 'show_currency_switcher', NULL, '2020-11-16 07:26:36', '2021-02-28 00:25:24'),
(67, 'header_stikcy', 'on', '2020-11-16 07:26:36', '2020-11-16 07:26:36'),
(68, 'footer_logo', '216', '2020-11-16 07:26:36', '2022-04-07 16:52:22'),
(69, 'about_us_description', '<div><b>DISNIE&nbsp;BANGLADESH</b></div><div>Disnie is Bangladesh’s No.1 Online Electronics &amp; Home Appliances Shopping Store Featuring 1+ Thousand Best Quality Products at Low Prices with Best Services.<br></div>', '2020-11-16 07:26:36', '2022-05-14 22:17:02'),
(70, 'contact_address', 'Disnie, Shop-91/92,95/96, 2nd Floor, Chondrima Super Market, Dhaka-1205.', '2020-11-16 07:26:36', '2022-05-14 22:12:50'),
(71, 'contact_phone', '01754-145608', '2020-11-16 07:26:36', '2022-05-14 22:12:50'),
(72, 'contact_email', 'disniebd@gmail.com', '2020-11-16 07:26:36', '2022-05-19 14:43:32'),
(73, 'widget_one_labels', '[\"Profile\",\"Flash Sale\",\"Contact Us\",\"Disnie Bangladesh\"]', '2020-11-16 07:26:36', '2022-05-14 22:13:27'),
(74, 'widget_one_links', '[\"https:\\/\\/disnie.com.bd\\/home\\/about\\/us\",\"https:\\/\\/disnie.com.bd\\/flash-deal\\/abc-fydwj\",\"https:\\/\\/disnie.com.bd\\/home\\/contact\\/us\",\"https:\\/\\/disniemarketing.com\\/\"]', '2020-11-16 07:26:36', '2022-05-20 05:16:21'),
(75, 'widget_one', 'ABOUT DISNIE', '2020-11-16 07:26:36', '2022-05-18 20:03:08'),
(76, 'frontend_copyright_text', '<font color=\"#58666e\">© 2021 </font>DISNIE BANGLADESH<font color=\"#58666e\"> | </font>DISNIE MARKETING COMPANY<font color=\"#58666e\"> </font>', '2020-11-16 07:26:36', '2022-05-18 19:45:09'),
(77, 'show_social_links', 'on', '2020-11-16 07:26:36', '2022-05-14 16:25:35'),
(78, 'facebook_link', 'https://www.facebook.com/disnie.com.bd', '2020-11-16 07:26:36', '2022-05-22 21:02:41'),
(79, 'twitter_link', 'https://twitter.com/DisnieBd', '2020-11-16 07:26:36', '2022-05-18 19:45:09'),
(80, 'instagram_link', 'https://www.instagram.com/disnie_bd/?hl=en', '2020-11-16 07:26:36', '2022-05-18 19:45:09'),
(81, 'youtube_link', 'https://www.youtube.com/c/Disniebd', '2020-11-16 07:26:36', '2022-05-18 19:45:09'),
(82, 'linkedin_link', 'https://www.linkedin.com/in/disnie-bd-824a91238?lipi=urn%3Ali%3Apage%3Ad_flagship3_profile_view_base_contact_details%3BMol7yGATT%2FuGsi1YveZymA%3D%3D', '2020-11-16 07:26:36', '2022-05-18 19:45:09'),
(83, 'payment_method_images', '3,2,274,275', '2020-11-16 07:26:36', '2022-05-20 05:25:29'),
(84, 'home_slider_images', '[\"502\",\"507\",\"513\",\"530\"]', '2020-11-16 07:26:36', '2022-06-12 19:43:15'),
(85, 'home_slider_links', '[\"https:\\/\\/www.disnie.com.bd\\/category\\/air-cooler-lqesr\",\"https:\\/\\/www.disnie.com.bd\\/category\\/oven-5cuo2\",\"https:\\/\\/www.disnie.com.bd\\/category\\/blendermixer-xfaki\",\"https:\\/\\/www.disnie.com.bd\\/category\\/Nonstick-Cookware-8ESrD\"]', '2020-11-16 07:26:36', '2022-06-12 20:44:21'),
(86, 'home_banner1_images', '[\"663\",\"664\"]', '2020-11-16 07:26:36', '2022-08-05 15:12:20'),
(87, 'home_banner1_links', '[\"https:\\/\\/www.disnie.com.bd\\/category\\/blendermixer-xfaki\",\"https:\\/\\/www.disnie.com.bd\\/brand\\/disnie\"]', '2020-11-16 07:26:36', '2022-06-12 20:50:23'),
(88, 'home_banner2_images', '[\"553\"]', '2020-11-16 07:26:36', '2022-06-13 00:18:41'),
(89, 'home_banner2_links', '[\"https:\\/\\/www.disnie.com.bd\\/category\\/cooking%20pot-gnrc5\"]', '2020-11-16 07:26:36', '2022-06-12 20:50:43'),
(90, 'home_categories', '[\"36\",\"48\",\"50\",\"46\",\"45\"]', '2020-11-16 07:26:36', '2022-06-12 21:06:43'),
(91, 'top10_categories', '[\"30\",\"31\",\"32\",\"33\",\"34\",\"35\",\"36\",\"37\",\"38\",\"47\"]', '2020-11-16 07:26:36', '2022-05-20 05:12:29'),
(92, 'top10_brands', '[\"14\",\"16\",\"17\",\"18\",\"19\",\"20\",\"21\",\"23\",\"24\",\"25\"]', '2020-11-16 07:26:36', '2022-05-20 05:11:34'),
(93, 'website_name', 'Disnie', '2020-11-16 07:26:36', '2022-05-14 21:59:37'),
(94, 'site_motto', 'Online Shopping in Bangladesh', '2020-11-16 07:26:36', '2022-05-14 21:59:37'),
(95, 'site_icon', '457', '2020-11-16 07:26:36', '2022-05-30 19:51:06'),
(96, 'base_color', '#e62e04', '2020-11-16 07:26:36', '2020-11-16 07:26:36'),
(97, 'base_hov_color', '#e62e04', '2020-11-16 07:26:36', '2021-01-14 16:32:04'),
(98, 'meta_title', 'Disnie Bangladesh', '2020-11-16 07:26:36', '2022-05-14 22:07:35'),
(99, 'meta_description', 'Number one online & offline Store of Blender, Mixer Grinder, Juicer, Nonstick Cookware, Cookware, Marble Cookware, Oven, Gas Stove, Induction Stove, Kitchen Hood, Electric Stove, Air Fryer, Water Purifier, Hand Mixer, Dish Washer, Air Cooler, Pressure Cooker,  Air-Conditioner, Refrigerator, Washing Machine, Televisions and others home appliance and electronics products in Bangladesh with Best Quality.', '2020-11-16 07:26:36', '2022-06-12 21:02:10'),
(100, 'meta_keywords', 'Disnie, Disnie BD, Disnie Bangladesh, Sumi Enterprise, Home Appliances, Kitchen Ware, Electronics, Disnie Home Appliances, Disnie House Hold Item', '2020-11-16 07:26:36', '2022-05-14 22:07:35'),
(101, 'meta_image', '457', '2020-11-16 07:26:36', '2022-06-06 17:05:46'),
(102, 'site_name', 'Disnie Bangladesh', '2020-11-16 07:26:36', '2022-05-19 01:08:55'),
(103, 'system_logo_white', '216', '2020-11-16 07:26:36', '2022-04-07 16:50:46'),
(104, 'system_logo_black', '216', '2020-11-16 07:26:36', '2022-04-07 16:50:46'),
(105, 'timezone', NULL, '2020-11-16 07:26:36', '2020-11-16 07:26:36'),
(106, 'admin_login_background', NULL, '2020-11-16 07:26:36', '2020-11-16 07:26:36'),
(107, 'payfast', '0', '2020-11-16 07:26:36', '2020-11-16 07:26:36'),
(108, 'payfast_sandbox', '1', '2020-11-16 07:26:36', '2020-11-16 07:26:36'),
(109, 'cookies_agreement_text', '<p>This Website uses cookies in order to offer you the most relevant information. Please accept cookies for optimal performance.<br></p>', '2021-01-20 19:14:19', '2021-04-13 17:07:00'),
(110, 'show_cookies_agreement', 'on', '2021-01-20 19:14:19', '2021-01-20 19:14:19');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `business_settings`
--
ALTER TABLE `business_settings`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `business_settings`
--
ALTER TABLE `business_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=111;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
