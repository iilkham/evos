-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3307
-- Время создания: Июн 06 2026 г., 19:06
-- Версия сервера: 10.4.32-MariaDB
-- Версия PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";



CREATE TABLE `cart_items` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `address` varchar(255) NOT NULL,
  `comment` text DEFAULT NULL,
  `delivery_type` varchar(50) NOT NULL,
  `payment_type` varchar(50) NOT NULL,
  `total_price` int(11) NOT NULL,
  `order_details` text DEFAULT NULL,
  `status` varchar(50) DEFAULT 'new',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



INSERT INTO `orders` (`id`, `user_id`, `name`, `phone`, `address`, `comment`, `delivery_type`, `payment_type`, `total_price`, `order_details`, `status`, `created_at`) VALUES
(1, 1, 'Бекзод', '+998909904391', 'Жамбул 25', 'очень много острого соуса', 'delivery', 'cash', 32000, NULL, 'completed', '2026-05-25 07:53:23'),
(2, 1, 'Ali Utb', '99 304 02 10', 'Жамбул 25', 'без соуса', 'delivery', 'cash', 64000, 'Лаваш с говядиной — 2 шт. × 32 000 сум = 64 000 сум', 'completed', '2026-05-25 07:56:51'),
(3, 1, 'Артем', '998992660210', 'Жамбул 25', 'много мяса', 'delivery', 'cash', 60000, 'Лаваш с говядиной x 1\nШаурма классическая x 1', 'completed', '2026-05-25 07:58:24'),
(4, 3, 'Ali Utb', '+998 (99) 304-02-10', 'Жамбул 25', 'соуса много', 'pickup', 'cash', 59000, 'Лаваш с говядиной x 1\nХот-дог x 1\nPepsi x 1', 'completed', '2026-05-25 08:29:12');


CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(1, 1, 1, 1, 32000),
(2, 2, 1, 2, 32000),
(3, 3, 1, 1, 32000),
(4, 3, 2, 1, 28000),
(5, 4, 1, 1, 32000),
(6, 4, 5, 1, 18000),
(7, 4, 7, 1, 9000);



CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `category` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` int(11) NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



INSERT INTO `products` (`id`, `name`, `category`, `description`, `price`, `image`, `created_at`) VALUES
(1, 'Лаваш с говядиной', 'Лаваши', 'Сочный лаваш с говядиной, овощами и фирменным соусом.', 32000, 'images/lavash.png', '2026-05-25 03:21:21'),
(2, 'Шаурма классическая', 'Шаурма', 'Классическая шаурма с мясом, свежими овощами и мягким соусом.', 28000, 'images/shaurma.png', '2026-05-25 03:21:21'),
(3, 'Бургер EVOS', 'Бургеры', 'Бургер с котлетой, сыром, салатом и фирменной булочкой.', 30000, 'images/burger.png', '2026-05-25 03:21:21'),
(4, 'Картофель фри', 'Снэки', 'Хрустящий картофель фри до золотистой корочки.', 16000, 'images/fries.png', '2026-05-25 03:21:21'),
(5, 'Хот-дог', 'Снэки', 'Горячий хот-дог с сосиской, соусами и свежей булочкой.', 18000, 'images/hotdog.png', '2026-05-25 03:21:21'),
(7, 'Pepsi', 'Напитки', 'Охлаждённый напиток к основному заказу.', 9000, 'images/pepsi.png', '2026-05-25 08:19:42');


CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `role` varchar(20) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`, `role`) VALUES
(1, 'Бекзод', 'minecrafter9666@gmail.com', '$2y$10$n.Co7sOyt.n3u6AhUytnmukNjk7r8UywA6/dQCBc4C6b8YfPQ5JF2', '2026-05-25 03:40:59', 'user'),
(3, 'Администратор', 'admin@evos.local', '$2y$10$pdskQP2DiLUNrumHmpLHfuCcghPobz4zUtJzbHePn.NZMk4J2bGpi', '2026-05-25 08:10:46', 'admin');


ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);


ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);


ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);


ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);


ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);


ALTER TABLE `cart_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;


ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;


ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;


ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;


ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;


ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;


ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);
COMMIT;

