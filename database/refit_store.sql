
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";



CREATE TABLE `cart` (
  `cart_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT 1,
  `added_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`cart_id`, `user_id`, `product_id`, `quantity`, `added_date`) VALUES
(31, 4, 16, 1, '2025-07-27 13:01:07'),
(32, 4, 15, 1, '2025-07-28 13:44:17'),
(33, 4, 12, 1, '2025-07-28 13:44:18');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `total_amount` decimal(10,2) NOT NULL,
  `order_status` enum('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
  `shipping_address` text DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `order_date`, `total_amount`, `order_status`, `shipping_address`, `payment_method`) VALUES
(13, 4, '2025-07-27 08:36:00', 320.00, 'pending', 'dasd', 'credit_card'),
(14, 4, '2025-07-27 08:37:49', 32.00, 'delivered', 'ads', 'credit_card'),
(15, 4, '2025-07-27 08:50:07', 32.00, 'pending', 'asdasd', 'credit_card'),
(16, 4, '2025-07-27 08:58:20', 32.00, 'delivered', 'dasd', 'credit_card'),
(17, 5, '2025-07-27 09:02:58', 176.00, 'pending', 'asdasd', 'cash_on_delivery'),
(18, 5, '2025-07-27 09:06:04', 130.00, 'delivered', 'aksjhd', 'cash_on_delivery'),
(19, 5, '2025-07-27 09:15:27', 64.00, 'pending', 'sasd', 'debit_card'),
(20, 5, '2025-07-27 09:15:51', 32.00, 'pending', 'dasd', 'cash_on_delivery'),
(21, 5, '2025-07-27 09:52:42', 120.00, 'pending', 'asd', 'paypal'),
(22, 5, '2025-07-27 09:53:48', 65.00, 'pending', '123 Test Street, Test City, TC 12345', 'credit_card'),
(23, 5, '2025-07-27 09:54:34', 96.00, 'pending', 'd', 'paypal'),
(24, 5, '2025-07-27 10:00:35', 28.00, 'pending', 'dasd', 'credit_card'),
(25, 5, '2025-07-27 10:02:13', 65.00, 'pending', 'das', 'debit_card'),
(26, 5, '2025-07-27 10:03:39', 28.00, 'pending', 'sad', 'debit_card'),
(27, 5, '2025-07-27 10:05:00', 28.00, 'pending', 'asd', 'debit_card'),
(28, 5, '2025-07-27 10:07:47', 45.00, 'pending', 'asd', 'debit_card'),
(29, 5, '2025-07-27 10:09:28', 65.00, 'pending', 'asddas', 'paypal'),
(30, 5, '2025-07-27 10:11:56', 240.00, 'pending', 'Gwarko', 'cash_on_delivery'),
(31, 5, '2025-07-27 10:13:58', 120.00, 'pending', 'asdasd', 'paypal'),
(32, 5, '2025-07-27 10:17:30', 130.00, 'delivered', 'dasd', 'paypal'),
(33, 4, '2025-07-27 10:58:32', 200.00, 'pending', 'asdas', 'cash_on_delivery'),
(34, 4, '2025-07-27 12:58:30', 200.00, 'pending', 'dasd', 'credit_card');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `item_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`item_id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(13, 13, 3, 2, 65.00),
(14, 13, 4, 1, 28.00),
(15, 13, 2, 1, 32.00),
(19, 16, 2, 1, 32.00),
(20, 17, 5, 1, 120.00),
(21, 17, 4, 2, 28.00),
(23, 19, 2, 2, 32.00),
(24, 20, 2, 1, 32.00),
(25, 21, 5, 1, 120.00),
(26, 22, 3, 1, 65.00),
(28, 24, 4, 1, 28.00),
(33, 29, 3, 1, 65.00),
(34, 30, 5, 2, 120.00),
(37, 33, 16, 1, 200.00),
(38, 34, 16, 1, 200.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `size` varchar(20) DEFAULT NULL,
  `condition_status` enum('Excellent','Good','Fair') DEFAULT 'Good',
  `brand` varchar(100) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `stock_quantity` int(11) DEFAULT 1,
  `upload_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--



CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `user_type` enum('customer','admin') DEFAULT 'customer',
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `password`, `user_type`, `phone`, `address`, `created_at`) VALUES
(1, 'Admin User', 'admin@refit.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NULL, NULL, '2025-07-26 12:29:28'),
(2, 'Ram', 'ram@gmail.com', '$2y$10$IT.GetN.bnAd4BRrGLkVQuxLmi3gv2rRNRiZby0RrK1kPyzMk1CUy', 'admin', '9856741258', 'asdasd', '2025-07-26 12:46:15'),
(4, 'Kam kam', 'kam@gmail.com', '$2y$10$ccs0vh2GgmdlBzoyJtlDAOImvanNR1YnMz52SVtv8PwosszrAzPcK', 'customer', '9856741258', 'lol', '2025-07-26 12:59:50'),
(5, 'Jhon Doe', 'doedoe@gmail.com', '$2y$10$OOBbEfFz2A3UflMKe4YVCebcAiirrTWFC.z3lmQyhqJbFvoaUjEQO', 'customer', '98451263752', 'Kathmandu', '2025-07-27 09:02:20');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `idx_user_product` (`user_id`,`product_id`),
  ADD KEY `cart_product_fk` (`product_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `idx_user_date` (`user_id`,`order_date`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`item_id`),
  ADD KEY `idx_order_product` (`order_id`,`product_id`),
  ADD KEY `order_items_product_fk` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_product_fk` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_user_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_user_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_fk` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_fk` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE;
COMMIT;

