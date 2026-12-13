-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 13, 2026 at 03:44 PM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.4.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `urbanpizza_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `aplikimet`
--

CREATE TABLE `aplikimet` (
  `id` int(11) NOT NULL,
  `emri` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telefoni` varchar(20) NOT NULL,
  `pozita` varchar(50) NOT NULL,
  `qyteti` varchar(50) NOT NULL,
  `mesazhi` text DEFAULT NULL,
  `data_dorezimit` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(1, 'Pizza'),
(2, 'Burgers'),
(3, 'Sandwich'),
(4, 'Sauces'),
(5, 'Fast n Tasty'),
(6, 'Pasta & Risotto'),
(7, 'Salads'),
(8, 'Dessert'),
(9, 'Drinks');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `address` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `name`, `email`, `phone`, `address`) VALUES
(1, 'Klient Test', 'test@test.com', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `order_date` timestamp NULL DEFAULT current_timestamp(),
  `total` decimal(10,2) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `customer_id`, `order_date`, `total`, `status`) VALUES
(2, 1, '2026-12-13 13:42:39', 16.98, 'Pending'),
(3, 1, '2026-12-13 13:44:26', 11.00, 'Pending'),
(4, 1, '2026-12-13 14:03:09', 6.50, 'Pending'),
(5, 1, '2026-12-13 14:12:09', 7.00, 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(8,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(1, 2, 1, 1, 5.99),
(2, 2, 1, 1, 6.50),
(3, 2, 1, 1, 4.49),
(4, 3, 1, 1, 6.50),
(5, 3, 1, 1, 3.00),
(6, 3, 1, 1, 1.50),
(7, 4, 1, 1, 6.50),
(8, 5, 1, 1, 7.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(8,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `image`, `category_id`) VALUES
(1, 'Margherita', 'Pizza me djathë mozzarella dhe salcë domatesh', 5.00, 'margarita.png', 1),
(2, 'Quattro Foemaggio', 'Pizza me katër lloje djathi', 7.50, 'Quattro Foemaggio.png', 1),
(3, 'Tuna', 'Pizza me ton, djathë mozzarella dhe salcë domatesh', 7.00, 'Tuna.png', 1),
(4, 'Quattro Stagioni', 'Pizza me përbërës të ndryshëm dhe mozzarella', 7.00, 'Quattro Stagioni.png', 1),
(5, 'Chicken Broccoli', 'Pizza me mish pule, brokoli dhe mozzarella', 7.00, 'Chicken broccoli.png', 1),
(6, 'Broccoli', 'Pizza me brokoli, mozzarella dhe salcë domatesh', 6.00, 'broccoli.png', 1),
(7, 'Pepperoni', 'Pizza me pepperoni, mozzarella dhe salcë domatesh', 6.50, 'peperoni.png', 1),
(8, 'Rucola', 'Pizza me rukola, mozzarella dhe salcë domatesh', 7.00, 'rucola.png', 1),
(9, 'Funghi', 'Pizza me kërpudha, mozzarella dhe salcë domatesh', 6.50, 'funghi.png', 1),
(10, 'Proshuto', 'Pizza me proshutë, mozzarella dhe salcë domatesh', 7.00, 'proshuto.png', 1),
(11, 'Mediterane', 'Pizza me perime mesdhetare dhe mozzarella', 7.00, 'mediterane.png', 1),
(12, 'Urban Attack Burger', 'Pleskavicë pule, djath amerikan, qepë të fërguara, domate, sos, sallatë e gjelbërt, pomfrit', 4.49, 'urban attack burger.png', 2),
(13, 'Urban Burger me Patate', 'Burger me patate', 4.49, 'Urban burger me patate.png', 2),
(14, 'Urban Burger me French Fries', 'Burger me pomfrit', 4.49, 'Urban burger me french fries.png', 2),
(15, 'Cheeseburger', 'Burger me djathë', 4.49, 'Cheese.jpg', 2),
(16, 'Chicken Crunch', 'Pulë vieneze, sallatë e gjelbërt, domate, tranguj, majonez, djath kaçkavall', 3.99, 'chicken-crunch.jpg', 3),
(17, 'Club Sandwich', 'Bukë tosti, gjeldeti, përshutë viçi, djath kaçkavall, majonez, sallatë e gjelbërt, domate', 4.49, 'club-sandwich.jpg', 3),
(18, 'Sandwich tuna-melt', '', 4.49, 'tuna-melt.jpg', 3),
(19, 'Chiken Quesadilla', 'Bukë tosti, gjeldeti, përshutë viçi, djath kaçkavall, majonez, sallatë e gjelbërt, domate', 4.49, 'Chicken Quesadilla.png', 3),
(20, 'Sandwich proshute', '', 3.00, 'sandwich proshute.png', 3),
(21, 'Sandwich mix', '', 3.00, 'sandwich mix.png', 3),
(22, 'Sandwich chicken', '', 3.00, 'sandwich-chicken.jpg', 3),
(23, 'Sandwich Suxhuk', '', 3.00, 'sandwich-suxhuk.jpg', 3),
(24, 'Sandwich vegetarian', '', 3.00, 'sandwich-vegetarian.jpg', 3),
(25, 'Mini caprese', 'Mozarella, domate, rukolla, salcë pesto', 2.19, 'mini-caprese.jpg', 3),
(26, 'Mini parma', 'Përshutë e tymosur, parmezan, rukolla, krem djath', 2.19, 'mini-parma.jpg', 3),
(27, 'Mini chicken', 'Pulë vieneze, mozarrella, salcë pesto, rukolla, domate, majonez', 2.19, 'mini-chicken.jpg', 3),
(28, 'Mini thon', 'Tuna, kaperi, domate, rukolla, majonez', 2.19, 'mini-thon.jpg', 3),
(29, 'Mini turkey', '', 2.19, 'mini-turkey.jpg', 3),
(35, 'Spitfire sauce', '', 0.70, 'spitfire-sauce.jpg', 4),
(36, 'Penne bolognese', 'Makarona, sos domatesh, mish i bluar viçi bolonez', 5.99, 'penne bolognese.png', 6),
(37, 'Lasagna', 'Sos domatesh, mish i bluar viçi bolonez, djath', 5.99, 'lasagna.png', 6),
(38, 'Beef linguini', 'Linguini, mish viçi, këpurdha', 5.99, 'beef.jpg', 6),
(39, 'Risoto mushroom', 'Oriz, këpurdha', 5.99, 'risoto-mushroom.jpg', 6),
(40, 'Risoto beef', 'Oriz, mish viçi, këpurdha', 5.99, 'risotto beef.png', 6),
(41, 'Risoto primavera', 'Oriz, këpurdha, brokoli, karrota', 5.99, 'rissoto-primavera.jpg', 6),
(42, 'Risoto chicken-veggie', '', 5.99, 'risoto veggie.png', 6),
(43, 'Burrito', '', 5.99, 'burrito.jpg', 6),
(49, 'Red velvet', '', 3.50, 'red.jpg', 8),
(50, 'Jaffa Choco Cake', '', 2.50, 'Jaffa-Choco-Cake.png', NULL),
(51, 'Cream sauce', '', 0.70, 'cream-sauce.jpg', 4),
(52, 'Mexican', '', 0.70, 'mexican.jpg', 4),
(53, 'Mayo', '', 0.70, 'mayo.jpg', 4),
(54, 'Tartar', '', 0.70, 'tartar.jpg', 4),
(55, 'Hot honey', '', 0.70, 'hot-honey.jpg', 4),
(57, 'Sallat tuna', '', 5.49, 'sallat-tuna.jpg', 7),
(58, 'Sallat caprese', '', 5.49, 'sallat caprese.png', 7),
(59, 'Sallat chicken', '', 5.49, 'sallat-chicken.jpg', 7),
(60, 'Sallat mediterane', '', 5.49, 'sallat-mediteriane.jpg', 7),
(61, 'Sallat beef', '', 5.49, 'sallat-beef.jpg', 7),
(62, 'Coca Cola', '', 1.50, 'coca cola.png', 9),
(63, 'Fanta', '', 1.50, 'fanta.png', 9),
(64, 'Tonic', '', 1.50, 'schweppes.jpg', 9),
(65, 'Schweppes', '', 1.50, 'lemon.png', 9),
(66, 'Ujë', '', 1.50, 'uje.png', 9),
(67, 'Red bull', '', 3.00, 'red-bull.jpg', 9),
(68, 'Cola zero', '', 1.50, 'zero.png', 9),
(69, 'Tiramisu', 'Desert tradicional italian me kafe', 3.50, 'tiramisu.jpg', 8),
(70, 'Carrot Cake', 'Tortë me karota', 3.50, 'carrot-cake.jpg', 8),
(71, 'American Cheesecake', 'Tortë me djathë krem', 3.00, 'american-cheesecake.jpg', 8),
(72, 'Banana Pudding', 'Puding me banane', 2.50, 'banana pudding.png', 8),
(74, 'Souffle', 'Desert me çokollatë', 3.50, 'souffle.png', 8);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `aplikimet`
--
ALTER TABLE `aplikimet`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `aplikimet`
--
ALTER TABLE `aplikimet`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
