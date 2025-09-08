-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 21, 2025 at 07:56 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `inventory_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`, `description`, `created_at`) VALUES
(1, 'Electronics', 'Electronic devices and gadgets', '2025-08-14 14:48:22'),
(2, 'Furniture', 'Home and office furniture', '2025-08-14 14:48:22'),
(3, 'Stationery', 'Office and school stationery', '2025-08-14 14:48:22'),
(4, 'Clothing', 'Men and women clothing', '2025-08-14 14:48:22'),
(5, 'Footwear', 'Shoes, sandals, and slippers', '2025-08-14 14:48:22'),
(6, 'Groceries', 'Everyday food and household items', '2025-08-14 14:48:22'),
(7, 'Appliances', 'Home and kitchen appliances', '2025-08-14 14:48:22'),
(8, 'Toys', 'Children toys and games', '2025-08-14 14:48:22'),
(9, 'Sports', 'Sports and outdoor equipment', '2025-08-14 14:48:22'),
(10, 'Automotive', 'Vehicle parts and accessories', '2025-08-14 14:48:22');

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `id` int(11) NOT NULL,
  `sku` varchar(100) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(120) DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `reorder_level` int(11) NOT NULL DEFAULT 0,
  `added_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `category_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `supplier_id` int(11) NOT NULL,
  `date_added` date NOT NULL,
  `status` enum('Available','Out of Stock') NOT NULL,
  `reorder_level` int(11) DEFAULT 5
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `category_id`, `quantity`, `price`, `supplier_id`, `date_added`, `status`, `reorder_level`) VALUES
(1, 'A4 Paper (500 Sheets)', 1, 50, 12.50, 1, '2025-08-10', 'Available', 5),
(2, 'HP LaserJet Printer', 2, 38, 250.00, 2, '2025-08-08', 'Available', 5),
(3, 'Stapler Machine', 3, 25, 5.75, 3, '2025-08-05', 'Available', 5),
(4, 'Ballpoint Pen (Blue)', 4, 100, 0.50, 4, '2025-08-03', 'Available', 5),
(5, 'Dell Inspiron Laptop', 2, 5, 750.00, 2, '2025-08-02', 'Available', 5),
(6, 'Whiteboard Marker (Red)', 4, 40, 1.20, 4, '2025-08-01', 'Available', 5),
(7, 'Epson Projector', 2, 3, 400.00, 5, '2025-07-30', 'Available', 5),
(8, 'Office Chair (Ergonomic)', 5, 10, 120.00, 6, '2025-07-28', 'Available', 5),
(9, 'Plastic File Holder', 3, 60, 2.50, 3, '2025-07-25', 'Available', 5),
(10, 'External Hard Drive 1TB', 2, 5, 65.00, 7, '2025-07-20', 'Available', 5),
(11, 'HP Probook 6460b', 7, 2, 197.00, 7, '2025-08-15', 'Available', 5);

-- --------------------------------------------------------

--
-- Table structure for table `stock_alerts`
--

CREATE TABLE `stock_alerts` (
  `id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `threshold` int(11) NOT NULL,
  `triggered_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `acknowledged_by` int(11) DEFAULT NULL,
  `acknowledged_at` timestamp NULL DEFAULT NULL,
  `resolved` tinyint(1) DEFAULT 0,
  `note` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `stock_in`
--

CREATE TABLE `stock_in` (
  `stock_in_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `cost_price` decimal(10,2) NOT NULL,
  `received_by` int(11) DEFAULT NULL,
  `date_received` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stock_in`
--

INSERT INTO `stock_in` (`stock_in_id`, `product_id`, `quantity`, `cost_price`, `received_by`, `date_received`) VALUES
(8, 1, 50, 12.50, 1, '2025-07-31 23:00:00'),
(9, 2, 30, 8.75, 1, '2025-08-04 23:00:00'),
(10, 3, 100, 5.20, 1, '2025-08-09 23:00:00'),
(11, 2, 30, 7.75, 1, '2025-08-14 23:00:00'),
(12, 11, 1, 197.00, 1, '2025-08-15 20:07:36');

-- --------------------------------------------------------

--
-- Table structure for table `stock_out`
--

CREATE TABLE `stock_out` (
  `stock_out_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `sold_price` decimal(10,2) DEFAULT NULL,
  `customer_name` varchar(100) DEFAULT NULL,
  `sold_by` int(11) DEFAULT NULL,
  `date_sold` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stock_out`
--

INSERT INTO `stock_out` (`stock_out_id`, `product_id`, `quantity`, `sold_price`, `customer_name`, `sold_by`, `date_sold`) VALUES
(1, 11, 1, 200.00, 'John Doe', 1, '2025-08-14 23:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `supplier_id` int(11) NOT NULL,
  `supplier_name` varchar(100) NOT NULL,
  `contact_name` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`supplier_id`, `supplier_name`, `contact_name`, `phone`, `email`, `address`, `created_at`) VALUES
(1, 'TechWorld Ltd', 'Emeka Obi', '08012345678', 'contact@techworld.com', '12 Ahmadu Bello Way, Abuja', '2025-08-14 14:50:01'),
(2, 'FurniHome Nigeria', 'Sarah Adeyemi', '08023456789', 'sales@furnihome.ng', '45 Marina Street, Lagos', '2025-08-14 14:50:01'),
(3, 'OfficeMart Supplies', 'Bola Johnson', '08134567890', 'info@officemart.com', '23 Aminu Kano Crescent, Abuja', '2025-08-14 14:50:01'),
(4, 'Classic Wear Co', 'Tunde Bello', '08045678901', 'support@classicwear.ng', '78 Allen Avenue, Ikeja', '2025-08-14 14:50:01'),
(5, 'FootSteps Ltd', 'Ngozi Okeke', '08156789012', 'hello@footsteps.com', '10 Opebi Road, Lagos', '2025-08-14 14:50:01'),
(6, 'FreshMart Foods', 'Chinedu Umeh', '08067890123', 'orders@freshmart.ng', '55 Aba Road, Port Harcourt', '2025-08-14 14:50:01'),
(7, 'Appliance Hub', 'Funke Olatunji', '08178901234', 'sales@appliancehub.com', '89 Ring Road, Ibadan', '2025-08-14 14:50:01'),
(8, 'Kiddies Planet', 'Blessing Musa', '08089012345', 'info@kiddiesplanet.ng', '15 Okpara Avenue, Enugu', '2025-08-14 14:50:01'),
(9, 'SportsMax', 'Ibrahim Musa', '08190123456', 'contact@sportsmax.com', '34 Zaria Road, Kano', '2025-08-14 14:50:01'),
(10, 'AutoParts NG', 'Yakubu Ahmed', '08091234567', 'sales@autopartsng.com', '120 Ikwerre Road, Port Harcourt', '2025-08-14 14:50:01');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `transaction_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `transaction_type` enum('stock_in','stock_out') NOT NULL,
  `quantity` int(11) NOT NULL,
  `reference_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(200) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','clerk') NOT NULL DEFAULT 'clerk',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `role`, `status`, `created_at`) VALUES
(1, 'Chile Divine Chigere', 'divinechile16@gmail.com', '$2y$10$ZTkNLN2xTWd8RQ8R6i21COesHi8cN0GIeo/UeypkMunuE9CnFi662', 'clerk', 'active', '2025-08-13 21:06:46'),
(2, 'John Doe', 'johndoe@gmail.com', '$2y$10$MWJ1oIpc2d05e60TaTIuqetbbiLZ2qd55LQmjt83KL9rGOsD2cz5G', 'admin', 'active', '2025-08-15 22:33:04');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`),
  ADD UNIQUE KEY `category_name` (`category_name`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD KEY `added_by` (`added_by`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stock_alerts`
--
ALTER TABLE `stock_alerts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `item_id` (`item_id`),
  ADD KEY `acknowledged_by` (`acknowledged_by`);

--
-- Indexes for table `stock_in`
--
ALTER TABLE `stock_in`
  ADD PRIMARY KEY (`stock_in_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `received_by` (`received_by`);

--
-- Indexes for table `stock_out`
--
ALTER TABLE `stock_out`
  ADD PRIMARY KEY (`stock_out_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `sold_by` (`sold_by`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`supplier_id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`transaction_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `stock_alerts`
--
ALTER TABLE `stock_alerts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `stock_in`
--
ALTER TABLE `stock_in`
  MODIFY `stock_in_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `stock_out`
--
ALTER TABLE `stock_out`
  MODIFY `stock_out_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `supplier_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `transaction_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `items`
--
ALTER TABLE `items`
  ADD CONSTRAINT `items_ibfk_1` FOREIGN KEY (`added_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `stock_alerts`
--
ALTER TABLE `stock_alerts`
  ADD CONSTRAINT `stock_alerts_ibfk_1` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `stock_alerts_ibfk_2` FOREIGN KEY (`acknowledged_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `stock_in`
--
ALTER TABLE `stock_in`
  ADD CONSTRAINT `stock_in_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `stock_in_ibfk_2` FOREIGN KEY (`received_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `stock_out`
--
ALTER TABLE `stock_out`
  ADD CONSTRAINT `stock_out_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `stock_out_ibfk_2` FOREIGN KEY (`sold_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
