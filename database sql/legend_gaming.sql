-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 20, 2026 at 10:56 AM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `legend_gaming`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `admin_id` int(10) UNSIGNED NOT NULL,
  `role_id` int(10) UNSIGNED NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive','blocked') NOT NULL DEFAULT 'active',
  `last_login` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `cart_item_id` int(10) UNSIGNED NOT NULL,
  `customer_id` int(10) UNSIGNED NOT NULL,
  `variant_id` int(10) UNSIGNED NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(10) UNSIGNED NOT NULL,
  `parent_category_id` int(10) UNSIGNED DEFAULT NULL,
  `category_name` varchar(100) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `description` text DEFAULT NULL,
  `category_image` varchar(255) DEFAULT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `parent_category_id`, `category_name`, `slug`, `description`, `category_image`, `sort_order`, `status`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Gaming Mouse', 'gaming-mouse', 'High-performance gaming mice.', NULL, 1, 'active', '2026-12-19 20:27:12', '2026-12-19 20:27:12'),
(2, NULL, 'Gaming Keyboard', 'gaming-keyboard', 'Mechanical and RGB gaming keyboards.', NULL, 2, 'active', '2026-12-19 20:27:12', '2026-12-19 20:27:12'),
(3, NULL, 'Gaming Headset', 'gaming-headset', 'Immersive gaming audio accessories.', NULL, 3, 'active', '2026-12-19 20:27:12', '2026-12-19 20:27:12'),
(4, NULL, 'Gaming Monitor', 'gaming-monitor', 'High refresh rate gaming monitors.', NULL, 4, 'inactive', '2026-12-19 20:27:12', '2026-12-20 13:34:28'),
(5, NULL, 'Gaming Controller', 'gaming-controller', 'Gaming controllers for PC and consoles.', NULL, 4, 'active', '2026-12-19 20:27:12', '2026-12-20 13:34:28'),
(6, NULL, 'Gaming Accessories', 'gaming-accessories', 'Essential accessories for gaming setups.', NULL, 5, 'active', '2026-12-19 20:27:12', '2026-12-20 13:34:28'),
(12, NULL, 'Gaming Display', 'gaming-display', NULL, NULL, 6, 'active', '2026-12-20 13:34:28', '2026-12-20 13:34:28'),
(13, NULL, 'Gaming Furniture', 'gaming-furniture', NULL, NULL, 7, 'active', '2026-12-20 13:34:28', '2026-12-20 13:34:28');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `customer_id` int(10) UNSIGNED NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive','blocked') NOT NULL DEFAULT 'active',
  `last_login` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customer_addresses`
--

CREATE TABLE `customer_addresses` (
  `address_id` int(10) UNSIGNED NOT NULL,
  `customer_id` int(10) UNSIGNED NOT NULL,
  `address_label` varchar(30) NOT NULL DEFAULT 'Home',
  `recipient_name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address_line1` varchar(255) NOT NULL,
  `address_line2` varchar(255) DEFAULT NULL,
  `city` varchar(100) NOT NULL,
  `state` varchar(100) NOT NULL,
  `postcode` varchar(10) NOT NULL,
  `country` varchar(100) NOT NULL DEFAULT 'Malaysia',
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(10) UNSIGNED NOT NULL,
  `order_number` varchar(40) NOT NULL,
  `customer_id` int(10) UNSIGNED NOT NULL,
  `recipient_name` varchar(100) NOT NULL,
  `recipient_phone` varchar(20) NOT NULL,
  `shipping_address` text NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `shipping_fee` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_amount` decimal(10,2) NOT NULL,
  `order_status` enum('pending','confirmed','processing','shipped','delivered','cancelled') NOT NULL DEFAULT 'pending',
  `customer_note` varchar(500) DEFAULT NULL,
  `admin_note` varchar(500) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `cancelled_at` datetime DEFAULT NULL,
  `delivered_at` datetime DEFAULT NULL
) ;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `order_item_id` int(10) UNSIGNED NOT NULL,
  `order_id` int(10) UNSIGNED NOT NULL,
  `variant_id` int(10) UNSIGNED NOT NULL,
  `product_name` varchar(150) NOT NULL,
  `variant_name` varchar(100) NOT NULL,
  `sku` varchar(60) NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(10) UNSIGNED NOT NULL,
  `order_id` int(10) UNSIGNED NOT NULL,
  `payment_reference` varchar(100) NOT NULL,
  `payment_method` enum('online_banking','card','e_wallet') NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_status` enum('pending','paid','failed','refunded') NOT NULL DEFAULT 'pending',
  `paid_at` datetime DEFAULT NULL,
  `refunded_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL,
  `product_name` varchar(150) NOT NULL,
  `slug` varchar(180) NOT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `model` varchar(100) DEFAULT NULL,
  `short_description` varchar(500) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `specifications` text DEFAULT NULL,
  `warranty_months` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('active','inactive','draft') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `category_id`, `product_name`, `slug`, `brand`, `model`, `short_description`, `description`, `specifications`, `warranty_months`, `is_featured`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Phantom X Gaming Mouse', 'phantom-x-gaming-mouse', 'LEGEND', 'PX-100', 'Precision wireless gaming mouse.', 'A lightweight gaming mouse designed for precision and comfort.', '16000 DPI, RGB lighting, Wireless connection', 12, 1, 'inactive', '2026-12-19 20:28:32', '2026-12-20 13:34:28'),
(2, 2, 'Titan RGB Mechanical Keyboard', 'titan-rgb-mechanical-keyboard', 'LEGEND', 'TK-200', 'Mechanical keyboard with RGB lighting.', 'A responsive mechanical keyboard designed for gaming and everyday use.', 'Mechanical switches, RGB lighting, USB connection', 12, 1, 'inactive', '2026-12-19 20:28:32', '2026-12-20 13:34:28'),
(3, 3, 'Shadow Pro Gaming Headset', 'shadow-pro-gaming-headset', 'LEGEND', 'SH-300', 'Comfortable gaming headset with microphone.', 'An immersive gaming headset with adjustable microphone.', '50mm drivers, Adjustable microphone, Wired connection', 12, 1, 'inactive', '2026-12-19 20:28:32', '2026-12-20 13:34:28'),
(4, 4, 'Vision X Gaming Monitor', 'vision-x-gaming-monitor', 'LEGEND', 'VM-400', 'Smooth high refresh rate gaming monitor.', 'A gaming monitor designed for smooth and responsive visuals.', '27-inch, Full HD, 165Hz, HDMI, DisplayPort', 24, 0, 'inactive', '2026-12-19 20:28:32', '2026-12-20 13:34:28'),
(5, 5, 'Nova Wireless Controller', 'nova-wireless-controller', 'LEGEND', 'NC-500', 'Wireless controller for PC gaming.', 'An ergonomic wireless controller with vibration feedback.', 'Bluetooth, Rechargeable battery, PC compatible', 12, 0, 'inactive', '2026-12-19 20:28:32', '2026-12-20 13:34:28'),
(6, 6, 'Eclipse RGB Mouse Pad', 'eclipse-rgb-mouse-pad', 'LEGEND', 'EM-600', 'Large RGB gaming mouse pad.', 'A smooth gaming surface with customizable RGB lighting.', '800 x 300 mm, RGB lighting, Anti-slip base', 6, 0, 'inactive', '2026-12-19 20:28:32', '2026-12-20 13:34:28'),
(7, 1, 'Phantom X Wireless Mouse', 'phantom-x-wireless-mouse', NULL, NULL, NULL, NULL, NULL, 0, 0, 'active', '2026-12-20 13:34:28', '2026-12-20 13:34:28'),
(8, 1, 'Shadow Pro Gaming Mouse', 'shadow-pro-gaming-mouse', NULL, NULL, NULL, NULL, NULL, 0, 0, 'active', '2026-12-20 13:34:28', '2026-12-20 13:34:28'),
(9, 1, 'Aero Lightweight Mouse', 'aero-lightweight-mouse', NULL, NULL, NULL, NULL, NULL, 0, 0, 'active', '2026-12-20 13:34:28', '2026-12-20 13:34:28'),
(10, 2, 'Titan Mechanical Keyboard', 'titan-mechanical-keyboard', NULL, NULL, NULL, NULL, NULL, 0, 0, 'active', '2026-12-20 13:34:28', '2026-12-20 13:34:28'),
(11, 2, 'Nova 60 Compact Keyboard', 'nova-60-compact-keyboard', NULL, NULL, NULL, NULL, NULL, 0, 0, 'active', '2026-12-20 13:34:28', '2026-12-20 13:34:28'),
(12, 2, 'Eclipse Wireless Keyboard', 'eclipse-wireless-keyboard', NULL, NULL, NULL, NULL, NULL, 0, 0, 'active', '2026-12-20 13:34:28', '2026-12-20 13:34:28'),
(13, 3, 'Sonic Pro Gaming Headset', 'sonic-pro-gaming-headset', NULL, NULL, NULL, NULL, NULL, 0, 0, 'active', '2026-12-20 13:34:28', '2026-12-20 13:34:28'),
(14, 3, 'Pulse Wireless Headset', 'pulse-wireless-headset', NULL, NULL, NULL, NULL, NULL, 0, 0, 'active', '2026-12-20 13:34:28', '2026-12-20 13:34:28'),
(15, 3, 'Echo Gaming Earbuds', 'echo-gaming-earbuds', NULL, NULL, NULL, NULL, NULL, 0, 0, 'active', '2026-12-20 13:34:28', '2026-12-20 13:34:28'),
(16, 5, 'Force Wireless Controller', 'force-wireless-controller', NULL, NULL, NULL, NULL, NULL, 0, 0, 'active', '2026-12-20 13:34:28', '2026-12-20 13:34:28'),
(17, 5, 'Striker RGB Controller', 'striker-rgb-controller', NULL, NULL, NULL, NULL, NULL, 0, 0, 'active', '2026-12-20 13:34:28', '2026-12-20 13:34:28'),
(18, 5, 'Vortex Elite Controller', 'vortex-elite-controller', NULL, NULL, NULL, NULL, NULL, 0, 0, 'active', '2026-12-20 13:34:28', '2026-12-20 13:34:28'),
(19, 6, 'RGB Extended Mouse Pad', 'rgb-extended-mouse-pad', NULL, NULL, NULL, NULL, NULL, 0, 0, 'active', '2026-12-20 13:34:28', '2026-12-20 13:34:28'),
(20, 6, 'RGB Headset Stand', 'rgb-headset-stand', NULL, NULL, NULL, NULL, NULL, 0, 0, 'active', '2026-12-20 13:34:28', '2026-12-20 13:34:28'),
(21, 6, 'StreamCast USB Microphone', 'streamcast-usb-microphone', NULL, NULL, NULL, NULL, NULL, 0, 0, 'active', '2026-12-20 13:34:28', '2026-12-20 13:34:28'),
(22, 6, 'Thunder RGB Speakers', 'thunder-rgb-speakers', NULL, NULL, NULL, NULL, NULL, 0, 0, 'active', '2026-12-20 13:34:28', '2026-12-20 13:34:28'),
(23, 12, 'Vision 27 Gaming Monitor', 'vision-27-gaming-monitor', NULL, NULL, NULL, NULL, NULL, 0, 0, 'active', '2026-12-20 13:34:28', '2026-12-20 13:34:28'),
(24, 13, 'Racer Gaming Chair', 'racer-gaming-chair', NULL, NULL, NULL, NULL, NULL, 0, 0, 'active', '2026-12-20 13:34:28', '2026-12-20 13:34:28'),
(25, 13, 'Dominator Gaming Desk', 'dominator-gaming-desk', NULL, NULL, NULL, NULL, NULL, 0, 0, 'active', '2026-12-20 13:34:28', '2026-12-20 13:34:28'),
(26, 6, 'Frost RGB Cooling Pad', 'frost-rgb-cooling-pad', NULL, NULL, NULL, NULL, NULL, 0, 0, 'active', '2026-12-20 13:34:28', '2026-12-20 13:34:28');

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `image_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `alt_text` varchar(150) DEFAULT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT 0,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`image_id`, `product_id`, `image_path`, `alt_text`, `is_primary`, `sort_order`, `created_at`) VALUES
(1, 7, 'images/phantom-x-wireless-mouse.jpg', 'Phantom X Wireless Mouse', 1, 0, '2026-12-20 13:34:28'),
(2, 8, 'images/shadow-pro-gaming-mouse.jpg', 'Shadow Pro Gaming Mouse', 1, 0, '2026-12-20 13:34:28'),
(3, 9, 'images/aero-lightweight-mouse.jpg', 'Aero Lightweight Mouse', 1, 0, '2026-12-20 13:34:28'),
(4, 10, 'images/titan-mechanical-keyboard.jpg', 'Titan Mechanical Keyboard', 1, 0, '2026-12-20 13:34:28'),
(5, 11, 'images/nova-60-compact-keyboard.jpg', 'Nova 60 Compact Keyboard', 1, 0, '2026-12-20 13:34:28'),
(6, 12, 'images/eclipse-wireless-keyboard.jpg', 'Eclipse Wireless Keyboard', 1, 0, '2026-12-20 13:34:28'),
(7, 13, 'images/sonic-pro-gaming-headset.jpg', 'Sonic Pro Gaming Headset', 1, 0, '2026-12-20 13:34:28'),
(8, 14, 'images/pulse-wireless-headset.jpg', 'Pulse Wireless Headset', 1, 0, '2026-12-20 13:34:28'),
(9, 15, 'images/echo-gaming-earbuds.jpg', 'Echo Gaming Earbuds', 1, 0, '2026-12-20 13:34:28'),
(10, 16, 'images/force-wireless-controller.jpg', 'Force Wireless Controller', 1, 0, '2026-12-20 13:34:28'),
(11, 17, 'images/striker-rgb-controller.jpg', 'Striker RGB Controller', 1, 0, '2026-12-20 13:34:28'),
(12, 18, 'images/vortex-elite-controller.jpg', 'Vortex Elite Controller', 1, 0, '2026-12-20 13:34:28'),
(13, 19, 'images/rgb-extended-mouse-pad.jpg', 'RGB Extended Mouse Pad', 1, 0, '2026-12-20 13:34:28'),
(14, 20, 'images/rgb-headset-stand.jpg', 'RGB Headset Stand', 1, 0, '2026-12-20 13:34:28'),
(15, 21, 'images/streamcast-usb-microphone.jpg', 'StreamCast USB Microphone', 1, 0, '2026-12-20 13:34:28'),
(16, 22, 'images/thunder-rgb-speakers.jpg', 'Thunder RGB Speakers', 1, 0, '2026-12-20 13:34:28'),
(17, 23, 'images/vision-27-gaming-monitor.jpg', 'Vision 27 Gaming Monitor', 1, 0, '2026-12-20 13:34:28'),
(18, 24, 'images/racer-gaming-chair.jpg', 'Racer Gaming Chair', 1, 0, '2026-12-20 13:34:28'),
(19, 25, 'images/dominator-gaming-desk.jpg', 'Dominator Gaming Desk', 1, 0, '2026-12-20 13:34:28'),
(20, 26, 'images/frost-rgb-cooling-pad.jpg', 'Frost RGB Cooling Pad', 1, 0, '2026-12-20 13:34:28');

-- --------------------------------------------------------

--
-- Table structure for table `product_variants`
--

CREATE TABLE `product_variants` (
  `variant_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `sku` varchar(60) NOT NULL,
  `variant_name` varchar(100) NOT NULL DEFAULT 'Default',
  `color` varchar(50) DEFAULT NULL,
  `variant_image` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `sale_price` decimal(10,2) DEFAULT NULL,
  `stock_quantity` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `low_stock_threshold` int(10) UNSIGNED NOT NULL DEFAULT 5,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ;

--
-- Dumping data for table `product_variants`
--

INSERT INTO `product_variants` (`variant_id`, `product_id`, `sku`, `variant_name`, `color`, `variant_image`, `price`, `sale_price`, `stock_quantity`, `low_stock_threshold`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'LG-PX-BLK', 'Black', 'Black', NULL, 159.00, NULL, 25, 5, 'active', '2026-12-19 20:28:47', '2026-12-19 20:28:47'),
(2, 1, 'LG-PX-WHT', 'White', 'White', NULL, 159.00, 139.00, 18, 5, 'active', '2026-12-19 20:28:47', '2026-12-19 20:28:47'),
(3, 1, 'LG-PX-PNK', 'Pink', 'Pink', NULL, 169.00, NULL, 3, 5, 'active', '2026-12-19 20:28:47', '2026-12-19 20:28:47'),
(4, 2, 'LG-TK-BLK', 'Black', 'Black', NULL, 249.00, NULL, 20, 5, 'active', '2026-12-19 20:28:47', '2026-12-19 20:28:47'),
(5, 2, 'LG-TK-WHT', 'White', 'White', NULL, 249.00, 229.00, 12, 5, 'active', '2026-12-19 20:28:47', '2026-12-19 20:28:47'),
(6, 3, 'LG-SH-BLK', 'Default', 'Black', NULL, 199.00, NULL, 15, 5, 'active', '2026-12-19 20:28:47', '2026-12-19 20:28:47'),
(7, 4, 'LG-VM-27', '27-inch', 'Black', NULL, 699.00, 649.00, 4, 5, 'active', '2026-12-19 20:28:47', '2026-12-19 20:28:47'),
(8, 5, 'LG-NC-WHT', 'Default', 'White', NULL, 189.00, NULL, 0, 5, 'active', '2026-12-19 20:28:47', '2026-12-19 20:28:47'),
(9, 6, 'LG-EM-XL', 'Extra Large', 'Black', NULL, 79.00, NULL, 30, 5, 'active', '2026-12-19 20:28:47', '2026-12-19 20:28:47'),
(10, 7, 'LG-CAT-001', 'Default', NULL, NULL, 159.00, NULL, 20, 5, 'active', '2026-12-20 13:34:28', '2026-12-20 13:46:06'),
(11, 8, 'LG-CAT-002', 'Default', NULL, NULL, 299.00, NULL, 20, 5, 'active', '2026-12-20 13:34:28', '2026-12-20 13:34:28'),
(12, 9, 'LG-CAT-003', 'Default', NULL, NULL, 189.00, NULL, 20, 5, 'active', '2026-12-20 13:34:28', '2026-12-20 13:34:28'),
(13, 10, 'LG-CAT-004', 'Default', NULL, NULL, 459.00, NULL, 20, 5, 'active', '2026-12-20 13:34:28', '2026-12-20 13:34:28'),
(14, 11, 'LG-CAT-005', 'Default', NULL, NULL, 199.00, NULL, 20, 5, 'active', '2026-12-20 13:34:28', '2026-12-20 13:34:28'),
(15, 12, 'LG-CAT-006', 'Default', NULL, NULL, 329.00, NULL, 20, 5, 'active', '2026-12-20 13:34:28', '2026-12-20 13:34:28'),
(16, 13, 'LG-CAT-007', 'Default', NULL, NULL, 399.00, NULL, 20, 5, 'active', '2026-12-20 13:34:28', '2026-12-20 13:34:28'),
(17, 14, 'LG-CAT-008', 'Default', NULL, NULL, 589.00, NULL, 20, 5, 'active', '2026-12-20 13:34:28', '2026-12-20 13:34:28'),
(18, 15, 'LG-CAT-009', 'Default', NULL, NULL, 108.00, NULL, 20, 5, 'active', '2026-12-20 13:34:28', '2026-12-20 13:34:28'),
(19, 16, 'LG-CAT-010', 'Default', NULL, NULL, 269.00, NULL, 20, 5, 'active', '2026-12-20 13:34:28', '2026-12-20 13:34:28'),
(20, 17, 'LG-CAT-011', 'Default', NULL, NULL, 239.00, NULL, 20, 5, 'active', '2026-12-20 13:34:28', '2026-12-20 13:34:28'),
(21, 18, 'LG-CAT-012', 'Default', NULL, NULL, 429.00, NULL, 20, 5, 'active', '2026-12-20 13:34:28', '2026-12-20 13:34:28'),
(22, 19, 'LG-CAT-013', 'Default', NULL, NULL, 79.00, NULL, 20, 5, 'active', '2026-12-20 13:34:28', '2026-12-20 13:34:28'),
(23, 20, 'LG-CAT-014', 'Default', NULL, NULL, 69.00, NULL, 20, 5, 'active', '2026-12-20 13:34:28', '2026-12-20 13:34:28'),
(24, 21, 'LG-CAT-015', 'Default', NULL, NULL, 149.00, NULL, 20, 5, 'active', '2026-12-20 13:34:28', '2026-12-20 13:34:28'),
(25, 22, 'LG-CAT-016', 'Default', NULL, NULL, 129.00, NULL, 20, 5, 'active', '2026-12-20 13:34:28', '2026-12-20 13:34:28'),
(26, 23, 'LG-CAT-017', 'Default', NULL, NULL, 1299.00, NULL, 20, 5, 'active', '2026-12-20 13:34:28', '2026-12-20 13:34:28'),
(27, 24, 'LG-CAT-018', 'Default', NULL, NULL, 499.00, NULL, 20, 5, 'active', '2026-12-20 13:34:28', '2026-12-20 13:34:28'),
(28, 25, 'LG-CAT-019', 'Default', NULL, NULL, 599.00, NULL, 20, 5, 'active', '2026-12-20 13:34:28', '2026-12-20 13:34:28'),
(29, 26, 'LG-CAT-020', 'Default', NULL, NULL, 109.00, NULL, 20, 5, 'active', '2026-12-20 13:34:28', '2026-12-20 13:34:28');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `role_id` int(10) UNSIGNED NOT NULL,
  `role_name` varchar(30) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`role_id`, `role_name`, `description`, `created_at`) VALUES
(1, 'super_admin', 'Full system access', '2026-12-19 20:26:27'),
(2, 'admin', 'Store management access', '2026-12-19 20:26:27'),
(3, 'staff', 'Daily operational access', '2026-12-19 20:26:27');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `fk_admins_role` (`role_id`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`cart_item_id`),
  ADD UNIQUE KEY `uq_cart_customer_variant` (`customer_id`,`variant_id`),
  ADD KEY `fk_cart_variant` (`variant_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`),
  ADD UNIQUE KEY `category_name` (`category_name`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `fk_categories_parent` (`parent_category_id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`customer_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `customer_addresses`
--
ALTER TABLE `customer_addresses`
  ADD PRIMARY KEY (`address_id`),
  ADD KEY `fk_addresses_customer` (`customer_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD UNIQUE KEY `order_number` (`order_number`),
  ADD KEY `idx_orders_status` (`order_status`),
  ADD KEY `idx_orders_created` (`created_at`),
  ADD KEY `fk_orders_customer` (`customer_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `fk_order_items_order` (`order_id`),
  ADD KEY `fk_order_items_variant` (`variant_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD UNIQUE KEY `payment_reference` (`payment_reference`),
  ADD KEY `idx_payments_status` (`payment_status`),
  ADD KEY `fk_payments_order` (`order_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `idx_products_name` (`product_name`),
  ADD KEY `idx_products_status` (`status`),
  ADD KEY `fk_products_category` (`category_id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`image_id`),
  ADD KEY `fk_images_product` (`product_id`);

--
-- Indexes for table `product_variants`
--
ALTER TABLE `product_variants`
  ADD PRIMARY KEY (`variant_id`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD KEY `fk_variants_product` (`product_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`role_id`),
  ADD UNIQUE KEY `role_name` (`role_name`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `admin_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `cart_item_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `customer_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `customer_addresses`
--
ALTER TABLE `customer_addresses`
  MODIFY `address_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `order_item_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `image_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `product_variants`
--
ALTER TABLE `product_variants`
  MODIFY `variant_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `role_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admins`
--
ALTER TABLE `admins`
  ADD CONSTRAINT `fk_admins_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`role_id`) ON UPDATE CASCADE;

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `fk_cart_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_cart_variant` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`variant_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `fk_categories_parent` FOREIGN KEY (`parent_category_id`) REFERENCES `categories` (`category_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `customer_addresses`
--
ALTER TABLE `customer_addresses`
  ADD CONSTRAINT `fk_addresses_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`) ON UPDATE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_order_items_variant` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`variant_id`) ON UPDATE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `fk_payments_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON UPDATE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`) ON UPDATE CASCADE;

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `fk_images_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `product_variants`
--
ALTER TABLE `product_variants`
  ADD CONSTRAINT `fk_variants_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
