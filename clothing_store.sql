-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Дек 24 2025 г., 02:39
-- Версия сервера: 8.0.30
-- Версия PHP: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `clothing_store`
--

-- --------------------------------------------------------

--
-- Структура таблицы `carts`
--

CREATE TABLE `carts` (
  `cart_id` varchar(255) NOT NULL,
  `customer_id` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `carts`
--

INSERT INTO `carts` (`cart_id`, `customer_id`, `created_at`, `updated_at`) VALUES
('cart_693eac6390b509.69132515_1', 1, '2025-12-14 12:24:03', '2025-12-14 13:08:32'),
('cart_693ecbfdc720e3.85113844_2', 2, '2025-12-14 14:38:53', '2025-12-15 13:30:33'),
('cart_69400a670b3a38.90328365_3', 3, '2025-12-15 13:17:27', '2025-12-22 10:09:50'),
('guest_1ebek9b8e16phcnce67c9els6j9kjum9', NULL, '2025-12-14 14:46:30', '2025-12-14 14:46:47'),
('guest_20ed0ojd2o5cee1onuu5k5l30t2ivlgc', NULL, '2025-12-15 12:40:02', '2025-12-15 12:40:02'),
('guest_4l6541qv6opjbo99tvb6m3b3csfutp17', NULL, '2025-12-15 12:44:44', '2025-12-15 12:44:44'),
('guest_56mjsm5lv7cjvhieodkjbptcntmu3i57', NULL, '2025-12-14 14:36:18', '2025-12-14 14:37:58'),
('guest_7b730ob89anis0kio6cll378pjqk7ued', NULL, '2025-12-15 12:30:45', '2025-12-15 12:31:43'),
('guest_7k42midnehtbbrq8q13jv28puqbggqt5', NULL, '2025-12-14 14:43:20', '2025-12-14 14:43:25'),
('guest_7t963gm760ngi4rvgp8fmrmrvka42tor', NULL, '2025-12-22 10:07:43', '2025-12-22 10:07:43'),
('guest_86t94ldmch39ihu236h2rdk4b993esim', NULL, '2025-12-15 12:40:02', '2025-12-15 12:44:16'),
('guest_8f4dh0e24up556obksn967b3i2u6np5n', NULL, '2025-12-14 12:20:50', '2025-12-14 12:22:34'),
('guest_8guuer0t5pk2tquuf7buqauc7nk3r9gn', NULL, '2025-12-14 14:55:46', '2025-12-14 14:55:51'),
('guest_8pqbnm2vnbelal8altfs60bmpraq8fr0', NULL, '2025-12-15 13:15:28', '2025-12-15 13:15:28'),
('guest_9scfosg9avavnq09r9pnn4jh5gc7r5qq', NULL, '2025-12-14 14:45:14', '2025-12-14 14:45:26'),
('guest_a26k2o3gk6uv2bppnpj70qtsgrss7n5e', NULL, '2025-12-15 12:39:02', '2025-12-15 12:39:34'),
('guest_ccglqvonap43fg9tovirggskolj5jh45', NULL, '2025-12-15 14:01:15', '2025-12-15 14:01:15'),
('guest_cvdbfj2r02l9v3j2vk29gehu8leekd8v', NULL, '2025-12-15 12:45:17', '2025-12-15 12:45:24'),
('guest_ein3mg7ak31bfa2kctkf9j6dg5n4slpf', NULL, '2025-12-15 13:42:51', '2025-12-15 13:42:51'),
('guest_fk33bl263hvc9slsdm60ug9h1kuk5ueg', NULL, '2025-12-15 12:39:02', '2025-12-15 12:39:02'),
('guest_ir5q5ggau049qqbct36ek03a72o0q4i4', NULL, '2025-12-20 17:03:24', '2025-12-20 17:03:24'),
('guest_j8mmdtlel1ne5sdob85iv2dmlilj65lo', NULL, '2025-12-15 14:01:15', '2025-12-15 14:01:15'),
('guest_l66c3hahtt1ouvqqcni6tpn1p161111g', NULL, '2025-12-15 12:44:45', '2025-12-15 12:44:45'),
('guest_map5ogk0ditgqgf6oo3tbnntqvvtqk5n', NULL, '2025-12-15 13:28:05', '2025-12-15 13:28:05'),
('guest_neur09m2547ujs4auh1ahdqrd1pdjjtg', NULL, '2025-12-14 14:58:27', '2025-12-14 14:58:27'),
('guest_np7ldvudsvsn72imqi56vtnmo282vidm', NULL, '2025-12-14 14:54:13', '2025-12-14 14:54:42'),
('guest_p41khnat3ahl7eggeg5d9q87d0fupjqs', NULL, '2025-12-14 14:36:18', '2025-12-14 14:36:18'),
('guest_q7vobtfcu5befrv6bqmo5pn69th4ebjg', NULL, '2025-12-15 12:40:02', '2025-12-15 12:40:02'),
('guest_qnh307ek2bc0qq9o9ghuv9k0ho4blu2u', NULL, '2025-12-20 17:03:24', '2025-12-20 17:03:24'),
('guest_r7psktdpepnit7o18kujo6qnl1njdrus', NULL, '2025-12-15 13:14:39', '2025-12-15 13:14:39'),
('guest_reeuabod37fcvg0b1dog0gplk35vj2qg', NULL, '2025-12-14 14:43:58', '2025-12-14 14:43:58'),
('guest_tcm52juevsspbdf1lp8sct9s40fc0ud2', NULL, '2025-12-15 12:45:17', '2025-12-15 12:45:17'),
('guest_vdi5mp19jef5o6dquvh6kiuu2f782ili', NULL, '2025-12-15 13:14:00', '2025-12-15 13:14:00');

-- --------------------------------------------------------

--
-- Структура таблицы `cart_items`
--

CREATE TABLE `cart_items` (
  `cart_item_id` int NOT NULL,
  `cart_id` varchar(255) NOT NULL,
  `product_id` int NOT NULL,
  `size_id` int NOT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  `added_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `cart_items`
--

INSERT INTO `cart_items` (`cart_item_id`, `cart_id`, `product_id`, `size_id`, `quantity`, `added_at`) VALUES
(1, 'guest_8f4dh0e24up556obksn967b3i2u6np5n', 1, 1, 2, '2025-12-14 12:20:50'),
(2, 'guest_8f4dh0e24up556obksn967b3i2u6np5n', 2, 5, 8, '2025-12-14 12:22:34'),
(14, 'guest_7k42midnehtbbrq8q13jv28puqbggqt5', 11, 41, 1, '2025-12-14 14:43:25'),
(16, 'guest_9scfosg9avavnq09r9pnn4jh5gc7r5qq', 10, 39, 1, '2025-12-14 14:45:21'),
(17, 'guest_9scfosg9avavnq09r9pnn4jh5gc7r5qq', 12, 42, 1, '2025-12-14 14:45:22'),
(18, 'guest_9scfosg9avavnq09r9pnn4jh5gc7r5qq', 9, 33, 1, '2025-12-14 14:45:26'),
(22, 'guest_1ebek9b8e16phcnce67c9els6j9kjum9', 10, 39, 1, '2025-12-14 14:46:47'),
(23, 'guest_np7ldvudsvsn72imqi56vtnmo282vidm', 7, 27, 1, '2025-12-14 14:54:42'),
(24, 'guest_8guuer0t5pk2tquuf7buqauc7nk3r9gn', 7, 27, 1, '2025-12-14 14:55:51'),
(26, 'guest_7b730ob89anis0kio6cll378pjqk7ued', 7, 27, 11, '2025-12-15 12:30:57'),
(27, 'guest_7b730ob89anis0kio6cll378pjqk7ued', 11, 41, 51, '2025-12-15 12:30:59'),
(28, 'guest_a26k2o3gk6uv2bppnpj70qtsgrss7n5e', 7, 27, 1, '2025-12-15 12:39:33'),
(29, 'guest_a26k2o3gk6uv2bppnpj70qtsgrss7n5e', 11, 41, 1, '2025-12-15 12:39:34'),
(31, 'guest_86t94ldmch39ihu236h2rdk4b993esim', 7, 27, 11, '2025-12-15 12:44:10'),
(33, 'guest_cvdbfj2r02l9v3j2vk29gehu8leekd8v', 11, 41, 1, '2025-12-15 12:45:23'),
(34, 'guest_cvdbfj2r02l9v3j2vk29gehu8leekd8v', 10, 39, 1, '2025-12-15 12:45:24'),
(41, 'cart_693ecbfdc720e3.85113844_2', 7, 28, 1, '2025-12-15 13:28:35'),
(42, 'cart_693ecbfdc720e3.85113844_2', 7, 26, 11, '2025-12-15 13:29:30');

-- --------------------------------------------------------

--
-- Структура таблицы `categories`
--

CREATE TABLE `categories` (
  `category_id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `parent_id` int DEFAULT NULL,
  `description` text,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `categories`
--

INSERT INTO `categories` (`category_id`, `name`, `slug`, `parent_id`, `description`, `image`, `created_at`, `updated_at`) VALUES
(1, 'Футболки', 't-shirts', NULL, 'Мужские и женские футболки', 'images/categories/tshirts.jpg', '2025-12-13 16:35:37', '2025-12-13 16:35:37'),
(2, 'Штаны', 'pants', NULL, 'Различные модели брюк и штанов', 'images/categories/pants.jpg', '2025-12-13 16:35:37', '2025-12-13 16:35:37'),
(3, 'Аксессуары', 'accessories', NULL, 'Головные уборы, ремни и другое', 'images/categories/accessories.jpg', '2025-12-13 16:35:37', '2025-12-13 16:35:37'),
(4, 'Толстовки', 'hoodies', NULL, 'Худи и толстовки', 'images/categories/hoodies.jpg', '2025-12-13 16:35:37', '2025-12-13 16:35:37');

-- --------------------------------------------------------

--
-- Структура таблицы `customers`
--

CREATE TABLE `customers` (
  `customer_id` int NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `customers`
--

INSERT INTO `customers` (`customer_id`, `first_name`, `last_name`, `email`, `phone`, `password_hash`, `created_at`, `updated_at`) VALUES
(1, 'Иван', 'Иванов', 'ivan@test.com', NULL, '$2y$10$yt028SVEEmqLpfY6REzSUOfmMyD50w9eW1T8BNgIqMxO37sxy9A7K', '2025-12-14 12:07:49', '2025-12-14 12:07:49'),
(2, 'Алина', 'Сидорова', 'a@m.com', '78634516678', '$2y$10$eemOm14/jotvHrmeXEcNa./.gUEBiIflTvuXh7Wd6wp5kXazwVKKu', '2025-12-14 14:38:51', '2025-12-14 14:38:51'),
(3, 'alia', 'tvar', 'al@m.com', '', '$2y$10$dTG2OEGse85S.STzoYhXVeobm8Sav6fXYg4WhxAAOFhpQK0AT0bpW', '2025-12-15 13:17:27', '2025-12-15 13:17:27');

-- --------------------------------------------------------

--
-- Структура таблицы `customer_addresses`
--

CREATE TABLE `customer_addresses` (
  `address_id` int NOT NULL,
  `customer_id` int NOT NULL,
  `country` varchar(100) NOT NULL,
  `city` varchar(100) NOT NULL,
  `street` varchar(255) NOT NULL,
  `house_number` varchar(20) NOT NULL,
  `apartment` varchar(20) DEFAULT NULL,
  `postal_code` varchar(20) DEFAULT NULL,
  `is_default` tinyint(1) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `customer_addresses`
--

INSERT INTO `customer_addresses` (`address_id`, `customer_id`, `country`, `city`, `street`, `house_number`, `apartment`, `postal_code`, `is_default`) VALUES
(1, 1, 'Россия', 'Москва', 'Ленина', '10', '25', '123456', 1),
(3, 2, 'Россия', 'Ижевск', 'Ижевская', '21', '', '', 1),
(4, 3, 'Россия', 'Ижевск', 'fver', '32', '', '', 0),
(5, 3, 'Россия', 'jhhbjb', 'bhjb', '67', '', '', 1);

-- --------------------------------------------------------

--
-- Структура таблицы `orders`
--

CREATE TABLE `orders` (
  `order_id` int NOT NULL,
  `customer_id` int DEFAULT NULL,
  `cart_id` varchar(255) NOT NULL,
  `status` enum('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
  `total_amount` decimal(10,2) NOT NULL,
  `shipping_address_id` int DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `payment_status` enum('pending','paid','failed','refunded') DEFAULT 'pending',
  `notes` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `orders`
--

INSERT INTO `orders` (`order_id`, `customer_id`, `cart_id`, `status`, `total_amount`, `shipping_address_id`, `payment_method`, `payment_status`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, 'cart_693eac6390b509.69132515_1', 'pending', '19.99', 1, 'cash', 'pending', NULL, '2025-12-14 13:08:32', '2025-12-14 13:08:32'),
(2, 2, 'cart_693ecbfdc720e3.85113844_2', 'pending', '144.97', 3, 'card', 'pending', NULL, '2025-12-14 14:40:55', '2025-12-14 14:40:55'),
(3, 2, 'cart_693ecbfdc720e3.85113844_2', 'pending', '599.90', 3, 'cash', 'pending', NULL, '2025-12-15 13:15:08', '2025-12-15 13:15:08'),
(4, 3, 'cart_69400a670b3a38.90328365_3', 'pending', '199.96', 4, 'cash', 'pending', NULL, '2025-12-15 13:18:05', '2025-12-15 13:18:05'),
(5, 3, 'cart_69400a670b3a38.90328365_3', 'pending', '519.86', 4, 'cash', 'pending', NULL, '2025-12-15 13:55:26', '2025-12-15 13:55:26'),
(6, 3, 'cart_69400a670b3a38.90328365_3', 'pending', '239.93', 4, 'cash', 'pending', NULL, '2025-12-22 10:09:02', '2025-12-22 10:09:02'),
(7, 3, 'cart_69400a670b3a38.90328365_3', 'pending', '24.99', 5, 'cash', 'pending', NULL, '2025-12-22 10:09:49', '2025-12-22 10:09:49');

-- --------------------------------------------------------

--
-- Структура таблицы `order_items`
--

CREATE TABLE `order_items` (
  `order_item_id` int NOT NULL,
  `order_id` int NOT NULL,
  `product_id` int NOT NULL,
  `size_id` int NOT NULL,
  `quantity` int NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `discount_price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `order_items`
--

INSERT INTO `order_items` (`order_item_id`, `order_id`, `product_id`, `size_id`, `quantity`, `price`, `discount_price`) VALUES
(1, 1, 1, 1, 1, '19.99', NULL),
(2, 2, 10, 39, 1, '69.99', '59.99'),
(3, 2, 10, 40, 1, '69.99', '59.99'),
(4, 2, 13, 43, 1, '24.99', NULL),
(5, 3, 10, 39, 10, '69.99', '59.99'),
(6, 4, 7, 27, 4, '59.99', '49.99'),
(7, 5, 7, 27, 5, '59.99', '49.99'),
(8, 5, 9, 36, 9, '29.99', NULL),
(9, 6, 7, 27, 2, '59.99', '49.99'),
(10, 6, 4, 13, 5, '34.99', '27.99'),
(11, 7, 13, 43, 1, '24.99', NULL);

-- --------------------------------------------------------

--
-- Структура таблицы `products`
--

CREATE TABLE `products` (
  `product_id` int NOT NULL,
  `category_id` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text,
  `price` decimal(10,2) NOT NULL,
  `discount_price` decimal(10,2) DEFAULT NULL,
  `sku` varchar(50) DEFAULT NULL,
  `quantity` int NOT NULL DEFAULT '0',
  `size_guide` text,
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `products`
--

INSERT INTO `products` (`product_id`, `category_id`, `name`, `slug`, `description`, `price`, `discount_price`, `sku`, `quantity`, `size_guide`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'Футболка Basic White', 'tshirt-basic-white', 'Классическая белая футболка', '19.99', NULL, 'TS001', 49, NULL, 1, '2025-12-13 16:35:37', '2025-12-14 13:08:32'),
(2, 1, 'Футболка Black Oversize', 'tshirt-black-oversize', 'Черная оверсайз футболка', '24.99', '19.99', 'TS002', 40, NULL, 1, '2025-12-13 16:35:37', '2025-12-13 16:35:37'),
(3, 1, 'Футболка Graphic Street', 'tshirt-graphic-street', 'Футболка с уличным принтом', '29.99', NULL, 'TS003', 30, NULL, 1, '2025-12-13 16:35:37', '2025-12-13 16:35:37'),
(4, 1, 'Футболка Sport Dry-Fit', 'tshirt-sport-dryfit', 'Спортивная футболка дышащая', '34.99', '27.99', 'TS004', 30, NULL, 1, '2025-12-13 16:35:37', '2025-12-22 10:09:02'),
(5, 1, 'Футболка Beige Classic', 'tshirt-beige-classic', 'Бежевая футболка стандартного кроя', '21.99', NULL, 'TS005', 45, NULL, 1, '2025-12-13 16:35:37', '2025-12-13 16:35:37'),
(6, 2, 'Штаны Cargo Khaki', 'pants-cargo-khaki', 'Карго штаны цвета хаки', '49.99', NULL, 'PN001', 25, NULL, 1, '2025-12-13 16:35:57', '2025-12-13 16:35:57'),
(7, 2, 'Джинсы Slim Fit', 'jeans-slimfit-blue', 'Синие джинсы сллим-фит', '59.99', '49.99', 'PN002', 19, NULL, 1, '2025-12-13 16:35:57', '2025-12-22 10:09:02'),
(8, 2, 'Штаны Jogger Black', 'pants-jogger-black', 'Черные джоггеры', '39.99', NULL, 'PN003', 40, NULL, 1, '2025-12-13 16:35:57', '2025-12-13 16:35:57'),
(9, 2, 'Спортивные штаны Grey', 'pants-sport-grey', 'Серые спортивные штаны', '29.99', NULL, 'PN004', 41, NULL, 1, '2025-12-13 16:35:57', '2025-12-15 13:55:26'),
(10, 2, 'Классические брюки Navy', 'pants-classic-navy', 'Темно-синие классические брюки', '69.99', '59.99', 'PN005', 8, NULL, 1, '2025-12-13 16:35:57', '2025-12-15 13:15:08'),
(11, 3, 'Кепка Black Cap', 'cap-black-basic', 'Классическая черная кепка', '14.99', NULL, 'AC001', 60, NULL, 1, '2025-12-13 16:35:57', '2025-12-13 16:35:57'),
(12, 3, 'Рюкзак Urban Grey', 'backpack-urban-grey', 'Городской рюкзак серый', '39.99', '29.99', 'AC002', 20, NULL, 1, '2025-12-13 16:35:57', '2025-12-13 16:35:57'),
(13, 3, 'Ремень Leather Brown', 'belt-leather-brown', 'Кожаный ремень коричневый', '24.99', NULL, 'AC003', 48, NULL, 1, '2025-12-13 16:35:57', '2025-12-22 10:09:49'),
(14, 3, 'Шапка Winter Knit', 'hat-winter-knit', 'Теплая зимняя шапка', '19.99', NULL, 'AC004', 40, NULL, 1, '2025-12-13 16:35:57', '2025-12-13 16:35:57'),
(15, 3, 'Очки Sunglasses Retro', 'sunglasses-retro', 'Ретро солнцезащитные очки', '29.99', NULL, 'AC005', 30, NULL, 1, '2025-12-13 16:35:57', '2025-12-13 16:35:57'),
(16, 4, 'Худи Oversize Black', 'hoodie-oversize-black', 'Черное худи оверсайз', '49.99', NULL, 'HD001', 35, NULL, 1, '2025-12-13 16:36:17', '2025-12-13 16:36:17'),
(17, 4, 'Толстовка Zip Grey', 'hoodie-zip-grey', 'Серая толстовка на молнии', '54.99', '44.99', 'HD002', 30, NULL, 1, '2025-12-13 16:36:17', '2025-12-13 16:36:17'),
(18, 4, 'Худи White Minimal', 'hoodie-white-minimal', 'Белое минималистичное худи', '47.99', NULL, 'HD003', 40, NULL, 1, '2025-12-13 16:36:17', '2025-12-13 16:36:17'),
(19, 4, 'Толстовка Heavy Black', 'hoodie-heavy-black', 'Плотная толстовка черного цвета', '59.99', NULL, 'HD004', 25, NULL, 1, '2025-12-13 16:36:17', '2025-12-13 16:36:17'),
(20, 4, 'Худи Green Forest', 'hoodie-green-forest', 'Худи цвета лесной зелени', '52.99', '46.99', 'HD005', 28, NULL, 1, '2025-12-13 16:36:17', '2025-12-13 16:36:17');

-- --------------------------------------------------------

--
-- Структура таблицы `product_images`
--

CREATE TABLE `product_images` (
  `image_id` int NOT NULL,
  `product_id` int NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `is_main` tinyint(1) DEFAULT '0',
  `sort_order` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `product_sizes`
--

CREATE TABLE `product_sizes` (
  `size_id` int NOT NULL,
  `product_id` int NOT NULL,
  `size_name` varchar(20) NOT NULL,
  `quantity` int NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `product_sizes`
--

INSERT INTO `product_sizes` (`size_id`, `product_id`, `size_name`, `quantity`) VALUES
(1, 1, 'S', 9),
(2, 1, 'M', 15),
(3, 1, 'L', 15),
(4, 1, 'XL', 10),
(5, 2, 'S', 8),
(6, 2, 'M', 12),
(7, 2, 'L', 14),
(8, 2, 'XL', 10),
(9, 3, 'S', 6),
(10, 3, 'M', 12),
(11, 3, 'L', 12),
(12, 3, 'XL', 8),
(13, 4, 'S', 7),
(14, 4, 'M', 18),
(15, 4, 'L', 15),
(16, 4, 'XL', 10),
(17, 5, 'S', 10),
(18, 5, 'M', 14),
(19, 5, 'L', 14),
(20, 5, 'XL', 12),
(21, 6, 'S', 8),
(22, 6, 'M', 12),
(23, 6, 'L', 12),
(24, 6, 'XL', 8),
(25, 7, 'S', 10),
(26, 7, 'M', 14),
(27, 7, 'L', 3),
(28, 7, 'XL', 10),
(29, 8, 'S', 9),
(30, 8, 'M', 12),
(31, 8, 'L', 12),
(32, 8, 'XL', 9),
(33, 9, 'S', 12),
(34, 9, 'M', 15),
(35, 9, 'L', 15),
(36, 9, 'XL', 1),
(37, 10, 'S', 8),
(38, 10, 'M', 10),
(39, 10, 'L', 1),
(40, 10, 'XL', 7),
(41, 11, 'ONE SIZE', 60),
(42, 12, 'ONE SIZE', 25),
(43, 13, 'ONE SIZE', 48),
(44, 14, 'ONE SIZE', 40),
(45, 15, 'ONE SIZE', 30),
(46, 16, 'S', 10),
(47, 16, 'M', 14),
(48, 16, 'L', 14),
(49, 16, 'XL', 10),
(50, 17, 'S', 8),
(51, 17, 'M', 12),
(52, 17, 'L', 12),
(53, 17, 'XL', 8),
(54, 18, 'S', 10),
(55, 18, 'M', 15),
(56, 18, 'L', 15),
(57, 18, 'XL', 12),
(58, 19, 'S', 6),
(59, 19, 'M', 10),
(60, 19, 'L', 12),
(61, 19, 'XL', 8),
(62, 20, 'S', 9),
(63, 20, 'M', 12),
(64, 20, 'L', 12),
(65, 20, 'XL', 9);

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Индексы таблицы `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`cart_item_id`),
  ADD KEY `cart_id` (`cart_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `size_id` (`size_id`);

--
-- Индексы таблицы `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `parent_id` (`parent_id`);

--
-- Индексы таблицы `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`customer_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Индексы таблицы `customer_addresses`
--
ALTER TABLE `customer_addresses`
  ADD PRIMARY KEY (`address_id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Индексы таблицы `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `shipping_address_id` (`shipping_address_id`),
  ADD KEY `cart_id` (`cart_id`);

--
-- Индексы таблицы `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `size_id` (`size_id`);

--
-- Индексы таблицы `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD KEY `category_id` (`category_id`);

--
-- Индексы таблицы `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`image_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Индексы таблицы `product_sizes`
--
ALTER TABLE `product_sizes`
  ADD PRIMARY KEY (`size_id`),
  ADD KEY `product_id` (`product_id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `cart_item_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT для таблицы `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `customers`
--
ALTER TABLE `customers`
  MODIFY `customer_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `customer_addresses`
--
ALTER TABLE `customer_addresses`
  MODIFY `address_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT для таблицы `order_items`
--
ALTER TABLE `order_items`
  MODIFY `order_item_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT для таблицы `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT для таблицы `product_images`
--
ALTER TABLE `product_images`
  MODIFY `image_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `product_sizes`
--
ALTER TABLE `product_sizes`
  MODIFY `size_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`) ON DELETE SET NULL;

--
-- Ограничения внешнего ключа таблицы `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_ibfk_1` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`cart_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`),
  ADD CONSTRAINT `cart_items_ibfk_3` FOREIGN KEY (`size_id`) REFERENCES `product_sizes` (`size_id`);

--
-- Ограничения внешнего ключа таблицы `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`category_id`) ON DELETE SET NULL;

--
-- Ограничения внешнего ключа таблицы `customer_addresses`
--
ALTER TABLE `customer_addresses`
  ADD CONSTRAINT `customer_addresses_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`shipping_address_id`) REFERENCES `customer_addresses` (`address_id`),
  ADD CONSTRAINT `orders_ibfk_3` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`cart_id`);

--
-- Ограничения внешнего ключа таблицы `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`),
  ADD CONSTRAINT `order_items_ibfk_3` FOREIGN KEY (`size_id`) REFERENCES `product_sizes` (`size_id`);

--
-- Ограничения внешнего ключа таблицы `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`);

--
-- Ограничения внешнего ключа таблицы `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `product_sizes`
--
ALTER TABLE `product_sizes`
  ADD CONSTRAINT `product_sizes_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
