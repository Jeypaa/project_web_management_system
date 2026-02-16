-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 03 Des 2025 pada 04.09
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `restaurant_database`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `categories`
--

INSERT INTO `categories` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Appetizers', '2025-11-04 23:36:36', '2025-11-04 23:36:36'),
(2, 'Main Courses', '2025-11-04 23:36:36', '2025-11-04 23:36:36'),
(3, 'Desserts', '2025-11-04 23:36:36', '2025-11-04 23:36:36'),
(4, 'Beverages', '2025-11-04 23:36:36', '2025-11-04 23:36:36');

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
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
-- Struktur dari tabel `ingredients`
--

CREATE TABLE `ingredients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `unit` varchar(255) NOT NULL DEFAULT 'pcs',
  `stock_quantity` decimal(10,2) NOT NULL DEFAULT 0.00,
  `reorder_level` decimal(10,2) NOT NULL DEFAULT 10.00,
  `cost_per_unit` decimal(8,2) NOT NULL DEFAULT 0.00,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `ingredients`
--

INSERT INTO `ingredients` (`id`, `name`, `unit`, `stock_quantity`, `reorder_level`, `cost_per_unit`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Flour', 'kg', 50.00, 10.00, 2.50, NULL, '2025-11-04 23:36:36', '2025-11-04 23:36:36'),
(2, 'Eggs', 'pcs', 100.00, 20.00, 0.30, NULL, '2025-11-04 23:36:36', '2025-11-04 23:36:36'),
(3, 'Milk', 'l', 20.00, 5.00, 1.20, NULL, '2025-11-04 23:36:36', '2025-11-04 23:36:36'),
(4, 'Butter', 'kg', 10.00, 2.00, 5.50, NULL, '2025-11-04 23:36:37', '2025-11-04 23:36:37'),
(5, 'Sugar', 'kg', 25.00, 5.00, 1.80, NULL, '2025-11-04 23:36:37', '2025-11-04 23:36:37'),
(6, 'Salt', 'kg', 5.00, 1.00, 1.00, NULL, '2025-11-04 23:36:37', '2025-11-04 23:36:37'),
(7, 'Chicken Breast', 'kg', 30.00, 5.00, 8.00, NULL, '2025-11-04 23:36:37', '2025-11-04 23:36:37'),
(8, 'Beef', 'kg', 20.00, 5.00, 12.00, NULL, '2025-11-04 23:36:37', '2025-11-04 23:36:37'),
(9, 'Salmon', 'kg', 15.00, 3.00, 15.00, NULL, '2025-11-04 23:36:37', '2025-11-04 23:36:37'),
(10, 'Lettuce', 'pcs', 30.00, 10.00, 1.50, NULL, '2025-11-04 23:36:37', '2025-11-04 23:36:37'),
(11, 'Tomatoes', 'kg', 15.00, 3.00, 3.00, NULL, '2025-11-04 23:36:37', '2025-11-04 23:36:37'),
(12, 'Onions', 'kg', 20.00, 5.00, 2.00, NULL, '2025-11-04 23:36:37', '2025-11-04 23:36:37'),
(13, 'Garlic', 'kg', 5.00, 1.00, 6.00, NULL, '2025-11-04 23:36:37', '2025-11-04 23:36:37'),
(14, 'Olive Oil', 'l', 10.00, 2.00, 8.00, NULL, '2025-11-04 23:36:37', '2025-11-04 23:36:37'),
(15, 'Pasta', 'kg', 20.00, 5.00, 3.00, NULL, '2025-11-04 23:36:37', '2025-11-04 23:36:37'),
(16, 'Rice', 'kg', 25.00, 5.00, 2.50, NULL, '2025-11-04 23:36:37', '2025-11-04 23:36:37'),
(17, 'Potatoes', 'kg', 30.00, 10.00, 1.50, NULL, '2025-11-04 23:36:37', '2025-11-04 23:36:37'),
(18, 'Cheese', 'kg', 10.00, 2.00, 10.00, NULL, '2025-11-04 23:36:37', '2025-11-04 23:36:37'),
(19, 'Bread', 'pcs', 20.00, 5.00, 2.00, NULL, '2025-11-04 23:36:37', '2025-11-04 23:36:37'),
(20, 'Coffee Beans', 'kg', 5.00, 1.00, 20.00, NULL, '2025-11-04 23:36:37', '2025-11-04 23:36:37'),
(21, 'Cabbage', 'pcs', 20.00, 5.00, 2.00, NULL, '2025-11-04 23:36:37', '2025-11-04 23:36:37'),
(22, 'Carrots', 'kg', 15.00, 3.00, 2.50, NULL, '2025-11-04 23:36:37', '2025-11-04 23:36:37'),
(23, 'Rice Paper', 'pcs', 100.00, 20.00, 0.10, NULL, '2025-11-04 23:36:37', '2025-11-04 23:36:37'),
(24, 'Lemon', 'pcs', 50.00, 10.00, 0.50, NULL, '2025-11-04 23:36:37', '2025-11-04 23:36:37'),
(25, 'Water', 'l', 100.00, 20.00, 0.01, NULL, '2025-11-04 23:36:37', '2025-11-04 23:36:37');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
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
-- Struktur dari tabel `job_batches`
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
-- Struktur dari tabel `menu_items`
--

CREATE TABLE `menu_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(8,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_available` tinyint(1) NOT NULL DEFAULT 1,
  `stock_quantity` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `menu_items`
--

INSERT INTO `menu_items` (`id`, `category_id`, `name`, `description`, `price`, `image`, `is_available`, `stock_quantity`, `created_at`, `updated_at`) VALUES
(1, 1, 'Spring Rolls', 'Crispy vegetable spring rolls with sweet chili sauce', 6.99, '1764549311.jpg', 1, 14, '2025-11-04 23:36:37', '2025-12-01 01:44:54'),
(2, 1, 'Garlic Bread', 'Toasted bread with garlic butter and herbs', 4.99, NULL, 1, 28, '2025-11-04 23:36:37', '2025-11-12 01:59:18'),
(3, 1, 'Caesar Salad', 'Romaine lettuce, croutons, parmesan cheese, and Caesar dressing', 8.99, NULL, 1, 15, '2025-11-04 23:36:37', '2025-11-04 23:36:37'),
(4, 2, 'Grilled Salmon', 'Fresh Atlantic salmon grilled to perfection with lemon butter sauce', 18.99, NULL, 1, 9, '2025-11-04 23:36:37', '2025-11-07 20:30:50'),
(5, 2, 'Chicken Parmesan', 'Breaded chicken breast topped with marinara sauce and mozzarella cheese', 16.99, NULL, 1, 12, '2025-11-04 23:36:37', '2025-11-04 23:36:37'),
(6, 2, 'Beef Steak', 'Premium beef steak cooked to your preference with roasted vegetables', 24.99, NULL, 1, 9, '2025-11-04 23:36:37', '2025-12-01 01:44:54'),
(7, 2, 'Vegetable Pasta', 'Pasta with seasonal vegetables in a creamy sauce', 14.99, NULL, 1, 15, '2025-11-04 23:36:37', '2025-11-04 23:36:37'),
(8, 3, 'Chocolate Cake', 'Rich chocolate cake with chocolate ganache', 6.99, NULL, 1, 8, '2025-11-04 23:36:37', '2025-11-23 08:14:17'),
(9, 3, 'Ice Cream Sundae', 'Vanilla ice cream with chocolate sauce, nuts, and whipped cream', 5.99, NULL, 1, 19, '2025-11-04 23:36:37', '2025-11-23 08:14:17'),
(10, 3, 'Fruit Tart', 'Fresh seasonal fruits on a pastry cream base', 7.99, NULL, 1, 7, '2025-11-04 23:36:37', '2025-11-23 08:14:17'),
(11, 4, 'Coffee', 'Freshly brewed coffee', 2.99, NULL, 1, 49, '2025-11-04 23:36:37', '2025-11-09 20:03:51'),
(12, 4, 'Tea', 'Selection of premium teas', 2.49, NULL, 1, 39, '2025-11-04 23:36:37', '2025-11-09 20:03:51'),
(13, 4, 'Fresh Juice', 'Freshly squeezed orange or apple juice', 3.99, NULL, 1, 30, '2025-11-04 23:36:37', '2025-11-04 23:36:37'),
(14, 4, 'Soft Drink', 'Coca-Cola, Sprite, or other soft drinks', 2.49, NULL, 1, 60, '2025-11-04 23:36:37', '2025-11-04 23:36:37');

-- --------------------------------------------------------

--
-- Struktur dari tabel `menu_item_ingredient`
--

CREATE TABLE `menu_item_ingredient` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `menu_item_id` bigint(20) UNSIGNED NOT NULL,
  `ingredient_id` bigint(20) UNSIGNED NOT NULL,
  `quantity_needed` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_10_28_102350_create_categories_table', 1),
(5, '2025_10_28_102350_create_tables_table', 1),
(6, '2025_10_28_102351_create_menu_items_table', 1),
(7, '2025_10_28_102351_create_orders_table', 1),
(8, '2025_10_28_102352_create_order_items_table', 1),
(9, '2025_10_28_102441_create_reservations_table', 1),
(10, '2025_10_28_151659_create_ingredients_table', 1),
(11, '2025_10_28_151700_create_menu_item_ingredient_table', 1),
(12, '2025_10_29_005550_create_sessions_table', 1),
(13, '2025_10_29_060707_add_draft_status_to_orders_table', 1),
(14, '2025_10_30_085726_add_ready_quantity_to_order_items_table', 1),
(15, '2025_11_05_060952_add_worker_id_to_users_table', 1),
(16, '2025_11_08_031210_add_ready_count_to_orders_table', 2),
(17, '2025_11_09_145902_create_roles_table', 3),
(18, '2025_11_09_150054_create_role_user_table', 3),
(19, '2025_11_09_160030_update_role_enum_in_users_table', 4),
(20, '2025_11_23_142713_add_status_to_order_items_table', 5);

-- --------------------------------------------------------

--
-- Struktur dari tabel `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `table_id` bigint(20) UNSIGNED DEFAULT NULL,
  `customer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `total_amount` decimal(8,2) NOT NULL,
  `status` enum('draft','pending','confirmed','preparing','ready','completed','cancelled') NOT NULL DEFAULT 'pending',
  `ready_count` int(11) NOT NULL DEFAULT -1,
  `payment_status` enum('pending','paid','unpaid') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `orders`
--

INSERT INTO `orders` (`id`, `table_id`, `customer_id`, `total_amount`, `status`, `ready_count`, `payment_status`, `created_at`, `updated_at`) VALUES
(1, NULL, 5, 57.96, 'completed', 1, 'paid', '2025-11-07 20:30:50', '2025-11-11 07:30:34'),
(2, 8, 5, 63.96, 'completed', 2, 'paid', '2025-11-07 20:43:24', '2025-11-08 19:22:01'),
(3, 7, 5, 11.98, 'completed', 1, 'paid', '2025-11-09 09:22:32', '2025-11-09 09:25:41'),
(4, NULL, 5, 5.48, 'completed', -1, 'pending', '2025-11-09 20:03:51', '2025-11-11 07:35:24'),
(5, 10, 5, 11.98, 'confirmed', -1, 'pending', '2025-11-12 01:59:18', '2025-11-12 02:02:49'),
(6, 6, 5, 20.97, 'completed', -1, 'paid', '2025-11-23 08:14:17', '2025-12-01 01:52:58'),
(7, 9, NULL, 31.98, 'completed', 2, 'pending', '2025-12-01 01:44:54', '2025-12-01 01:48:39');

-- --------------------------------------------------------

--
-- Struktur dari tabel `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `menu_item_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `ready_quantity` int(11) NOT NULL DEFAULT 0,
  `price` decimal(8,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'not ready'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `menu_item_id`, `quantity`, `ready_quantity`, `price`, `created_at`, `updated_at`, `status`) VALUES
(1, 1, 1, 2, 0, 6.99, '2025-11-07 20:30:50', '2025-11-07 20:30:50', 'not ready'),
(2, 1, 4, 1, 0, 18.99, '2025-11-07 20:30:50', '2025-11-07 20:30:50', 'not ready'),
(3, 1, 6, 1, 0, 24.99, '2025-11-07 20:30:50', '2025-11-07 20:30:50', 'not ready'),
(4, 2, 1, 1, 0, 6.99, '2025-11-07 20:43:24', '2025-11-07 20:43:24', 'not ready'),
(5, 2, 6, 2, 0, 24.99, '2025-11-07 20:43:24', '2025-11-07 20:43:24', 'not ready'),
(6, 2, 8, 1, 0, 6.99, '2025-11-07 20:43:24', '2025-11-07 20:43:24', 'not ready'),
(7, 3, 1, 1, 0, 6.99, '2025-11-09 09:22:32', '2025-11-09 09:22:32', 'not ready'),
(8, 3, 2, 1, 0, 4.99, '2025-11-09 09:22:32', '2025-11-09 09:22:32', 'not ready'),
(9, 4, 11, 1, 0, 2.99, '2025-11-09 20:03:51', '2025-11-09 20:03:51', 'not ready'),
(10, 4, 12, 1, 0, 2.49, '2025-11-09 20:03:51', '2025-11-09 20:03:51', 'not ready'),
(11, 5, 1, 1, 0, 6.99, '2025-11-12 01:59:18', '2025-12-01 01:53:09', 'confirmed'),
(12, 5, 2, 1, 0, 4.99, '2025-11-12 01:59:18', '2025-11-23 08:12:45', 'completed'),
(13, 6, 8, 1, 0, 6.99, '2025-11-23 08:14:17', '2025-11-24 00:21:20', 'confirmed'),
(14, 6, 9, 1, 0, 5.99, '2025-11-23 08:14:17', '2025-11-24 00:21:34', 'confirmed'),
(15, 6, 10, 1, 0, 7.99, '2025-11-23 08:14:17', '2025-11-24 00:21:28', 'confirmed'),
(16, 7, 1, 1, 0, 6.99, '2025-12-01 01:44:54', '2025-12-01 01:44:54', 'not ready'),
(17, 7, 6, 1, 0, 24.99, '2025-12-01 01:44:54', '2025-12-01 01:44:54', 'not ready');

-- --------------------------------------------------------

--
-- Struktur dari tabel `reservations`
--

CREATE TABLE `reservations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `table_id` bigint(20) UNSIGNED NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_email` varchar(255) NOT NULL,
  `customer_phone` varchar(255) NOT NULL,
  `reservation_date` date NOT NULL,
  `reservation_time` time NOT NULL,
  `party_size` int(11) NOT NULL,
  `status` enum('confirmed','pending','cancelled') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `roles`
--

INSERT INTO `roles` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'admin', '2025-11-09 08:02:16', '2025-11-09 08:02:16'),
(2, 'kitchen', '2025-11-09 08:02:16', '2025-11-09 08:02:16'),
(3, 'waiter', '2025-11-09 08:02:16', '2025-11-09 08:02:16');

-- --------------------------------------------------------

--
-- Struktur dari tabel `role_user`
--

CREATE TABLE `role_user` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `role_user`
--

INSERT INTO `role_user` (`id`, `user_id`, `role_id`, `created_at`, `updated_at`) VALUES
(1, 6, 3, NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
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
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('1a7rxB3kLlRaub5dGVMHL2Spw7DDOAsVb2c6tdLn', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiQjE0TnlZbFhRbkNVSDVwamhSc0pZajlHSmNsanJWM2NNYWpEZDlGZiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9raXRjaGVuL2Rhc2hib2FyZCI7czo1OiJyb3V0ZSI7czoxNzoia2l0Y2hlbi5kYXNoYm9hcmQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToyO30=', 1764579217);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tables`
--

CREATE TABLE `tables` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `table_number` varchar(255) NOT NULL,
  `capacity` int(11) NOT NULL,
  `status` enum('available','unavailable','reserved') NOT NULL DEFAULT 'available',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `tables`
--

INSERT INTO `tables` (`id`, `table_number`, `capacity`, `status`, `created_at`, `updated_at`) VALUES
(1, 'T1', 7, 'available', '2025-11-04 23:36:36', '2025-11-04 23:36:36'),
(2, 'T2', 6, 'available', '2025-11-04 23:36:36', '2025-11-04 23:36:36'),
(3, 'T3', 8, 'available', '2025-11-04 23:36:36', '2025-11-04 23:36:36'),
(4, 'T4', 8, 'available', '2025-11-04 23:36:36', '2025-11-04 23:36:36'),
(5, 'T5', 8, 'available', '2025-11-04 23:36:36', '2025-11-04 23:36:36'),
(6, 'T6', 3, 'reserved', '2025-11-04 23:36:36', '2025-11-23 08:14:17'),
(7, 'T7', 3, 'reserved', '2025-11-04 23:36:36', '2025-11-09 09:22:32'),
(8, 'T8', 2, 'reserved', '2025-11-04 23:36:36', '2025-11-07 20:43:24'),
(9, 'T9', 4, 'reserved', '2025-11-04 23:36:36', '2025-12-01 01:44:54'),
(10, 'T10', 3, 'reserved', '2025-11-04 23:36:36', '2025-11-12 01:59:18');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `worker_id` varchar(255) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','kitchen','cashier','owner','customer','waiter') NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `worker_id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'ADM001', 'Admin User', 'admin@restaurant.com', NULL, '$2y$12$o.aY3XXT8CjhgZqeXF3tEeE4N6dU7oafaduKbR6wmBJCiVneey6kK', 'admin', 'LgPStrj371IJweDGSGiJ9R7EUQVChpT50pQ88zx03OUUsaP0YvygB4alWFrM', '2025-11-04 23:36:35', '2025-11-07 04:39:28'),
(2, 'KIT001', 'Kitchen User', 'kitchen@restaurant.com', NULL, '$2y$12$o.aY3XXT8CjhgZqeXF3tEeE4N6dU7oafaduKbR6wmBJCiVneey6kK', 'kitchen', NULL, '2025-11-04 23:36:36', '2025-11-04 23:36:36'),
(3, 'CAS001', 'Cashier User', 'cashier@restaurant.com', NULL, '$2y$12$o.aY3XXT8CjhgZqeXF3tEeE4N6dU7oafaduKbR6wmBJCiVneey6kK', 'cashier', NULL, '2025-11-04 23:36:36', '2025-11-04 23:36:36'),
(4, 'OWN001', 'Owner User', 'owner@restaurant.com', NULL, '$2y$12$o.aY3XXT8CjhgZqeXF3tEeE4N6dU7oafaduKbR6wmBJCiVneey6kK', 'owner', NULL, '2025-11-04 23:36:36', '2025-11-04 23:36:36'),
(5, NULL, 'Zeva', 'zevajisatrionugroho@gmail.com', NULL, '$2y$12$o.aY3XXT8CjhgZqeXF3tEeE4N6dU7oafaduKbR6wmBJCiVneey6kK', 'customer', NULL, '2025-11-07 20:29:27', '2025-11-07 20:29:27'),
(6, 'WAI001', 'Waiter ', 'waiter@restaurant.com', NULL, '$2y$12$o.aY3XXT8CjhgZqeXF3tEeE4N6dU7oafaduKbR6wmBJCiVneey6kK', 'waiter', NULL, '2025-11-09 08:02:29', '2025-11-09 09:03:03');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `ingredients`
--
ALTER TABLE `ingredients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ingredients_name_unique` (`name`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `menu_items`
--
ALTER TABLE `menu_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `menu_items_category_id_foreign` (`category_id`);

--
-- Indeks untuk tabel `menu_item_ingredient`
--
ALTER TABLE `menu_item_ingredient`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `menu_item_ingredient_menu_item_id_ingredient_id_unique` (`menu_item_id`,`ingredient_id`),
  ADD KEY `menu_item_ingredient_ingredient_id_foreign` (`ingredient_id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `orders_table_id_foreign` (`table_id`),
  ADD KEY `orders_customer_id_foreign` (`customer_id`);

--
-- Indeks untuk tabel `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_menu_item_id_foreign` (`menu_item_id`);

--
-- Indeks untuk tabel `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reservations_table_id_foreign` (`table_id`);

--
-- Indeks untuk tabel `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_unique` (`name`);

--
-- Indeks untuk tabel `role_user`
--
ALTER TABLE `role_user`
  ADD PRIMARY KEY (`id`),
  ADD KEY `role_user_user_id_foreign` (`user_id`),
  ADD KEY `role_user_role_id_foreign` (`role_id`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `tables`
--
ALTER TABLE `tables`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tables_table_number_unique` (`table_number`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_worker_id_unique` (`worker_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `ingredients`
--
ALTER TABLE `ingredients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `menu_items`
--
ALTER TABLE `menu_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `menu_item_ingredient`
--
ALTER TABLE `menu_item_ingredient`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `role_user`
--
ALTER TABLE `role_user`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `tables`
--
ALTER TABLE `tables`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `menu_items`
--
ALTER TABLE `menu_items`
  ADD CONSTRAINT `menu_items_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Ketidakleluasaan untuk tabel `menu_item_ingredient`
--
ALTER TABLE `menu_item_ingredient`
  ADD CONSTRAINT `menu_item_ingredient_ingredient_id_foreign` FOREIGN KEY (`ingredient_id`) REFERENCES `ingredients` (`id`),
  ADD CONSTRAINT `menu_item_ingredient_menu_item_id_foreign` FOREIGN KEY (`menu_item_id`) REFERENCES `menu_items` (`id`);

--
-- Ketidakleluasaan untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `orders_table_id_foreign` FOREIGN KEY (`table_id`) REFERENCES `tables` (`id`);

--
-- Ketidakleluasaan untuk tabel `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_menu_item_id_foreign` FOREIGN KEY (`menu_item_id`) REFERENCES `menu_items` (`id`),
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`);

--
-- Ketidakleluasaan untuk tabel `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `reservations_table_id_foreign` FOREIGN KEY (`table_id`) REFERENCES `tables` (`id`);

--
-- Ketidakleluasaan untuk tabel `role_user`
--
ALTER TABLE `role_user`
  ADD CONSTRAINT `role_user_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
