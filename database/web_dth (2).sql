-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th10 28, 2025 lúc 05:07 AM
-- Phiên bản máy phục vụ: 9.2.0
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `web_dth`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cart`
--

CREATE TABLE `cart` (
  `cart_id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `product_id` int DEFAULT NULL,
  `quantity` int NOT NULL,
  `added_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Đang đổ dữ liệu cho bảng `cart`
--

INSERT INTO `cart` (`cart_id`, `user_id`, `product_id`, `quantity`, `added_at`) VALUES
(1, 1, 3, 2, '2025-11-26 07:46:12');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `categories`
--

CREATE TABLE `categories` (
  `category_id` int NOT NULL,
  `category_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Đang đổ dữ liệu cho bảng `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`) VALUES
(3, 'Airpods'),
(1, 'Điện Thoại'),
(4, 'Đồng Hồ'),
(2, 'Laptop'),
(5, 'Phụ Kiện');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `orders`
--

CREATE TABLE `orders` (
  `order_id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `order_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `total_amount` decimal(14,2) NOT NULL,
  `status` enum('Pending','Processing','Shipped','Delivered','Cancelled') DEFAULT 'Pending',
  `recipient_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `recipient_phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL COMMENT 'Số điện thoại của khách hàng cho đơn hàng này',
  `recipient_address` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Đang đổ dữ liệu cho bảng `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `order_date`, `total_amount`, `status`, `recipient_name`, `recipient_phone`, `recipient_address`) VALUES
(1, 2, '2025-11-26 07:46:12', 64980000.00, 'Processing', '123 Đường ABC, Quận 1, TP.HCM', '', ''),
(2, 3, '2025-11-26 08:57:51', 251930000.00, 'Processing', NULL, '33', 'Người nhận: Trần Thế Nghĩa | SĐT: 33 | Địa chỉ: qw'),
(3, 3, '2025-11-26 09:03:54', 35990000.00, 'Processing', NULL, '27277', 'Người nhận: Trần Thế Nghĩa | SĐT: 27277 | Địa chỉ: ss'),
(4, 3, '2025-11-26 09:05:11', 35990000.00, 'Processing', NULL, '827287', 'Người nhận: Trần Thế Nghĩa | SĐT: 827287 | Địa chỉ: aaa'),
(5, 3, '2025-11-26 09:13:29', 35990000.00, 'Processing', NULL, '33', 'Người nhận: Trần Thế Nghĩa | SĐT: 33 | Địa chỉ: sss');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `order_details`
--

CREATE TABLE `order_details` (
  `order_detail_id` int NOT NULL,
  `order_id` int DEFAULT NULL,
  `product_id` int DEFAULT NULL,
  `quantity` int NOT NULL,
  `price_at_order` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Đang đổ dữ liệu cho bảng `order_details`
--

INSERT INTO `order_details` (`order_detail_id`, `order_id`, `product_id`, `quantity`, `price_at_order`) VALUES
(1, 1, 1, 1, 35990000.00),
(2, 1, 2, 1, 28990000.00),
(3, 2, 1, 7, 35990000.00),
(4, 3, 1, 1, 35990000.00),
(5, 4, 1, 1, 35990000.00),
(6, 5, 1, 1, 35990000.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `products`
--

CREATE TABLE `products` (
  `product_id` int NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `category_id` int DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `description` text,
  `stock_quantity` int NOT NULL,
  `image_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Đang đổ dữ liệu cho bảng `products`
--

INSERT INTO `products` (`product_id`, `product_name`, `category_id`, `price`, `description`, `stock_quantity`, `image_url`) VALUES
(1, 'iPhone 15 Pro Max', 1, 35990000.00, 'Điện thoại cao cấp mới nhất.', 50, 'img_LamStore/iphone15.jpg'),
(2, 'Laptop Macbook Air M2', 2, 28990000.00, 'Thiết kế mỏng nhẹ, hiệu năng mạnh mẽ.', 30, 'images/macbookm2.jpg'),
(3, 'Airpods Pro 2', 3, 5990000.00, 'Tai nghe chống ồn chủ động đỉnh cao.', 100, 'images/airpodspro2.jpg'),
(4, 'Đồng Hồ Apple Watch Ultra', 4, 21500000.00, 'Đồng hồ thông minh bền bỉ cho thể thao.', 20, 'images/applewatchultra.jpg'),
(5, 'Sạc Dự Phòng Anker 10000mAh', 5, 850000.00, 'Phụ kiện sạc nhanh, dung lượng lớn.', 150, 'images/sạcduphong.jpg'),
(49, 'Laptop Macbook Air M2', 2, 28990000.00, 'Thiết kế mỏng nhẹ, hiệu năng mạnh mẽ.', 30, 'images/macbookm2.jpg'),
(50, 'Airpods Pro 2', 3, 5990000.00, 'Tai nghe chống ồn chủ động đỉnh cao.', 100, 'images/airpodspro2.jpg'),
(51, 'Đồng Hồ Apple Watch Ultra', 4, 21500000.00, 'Đồng hồ thông minh bền bỉ cho thể thao.', 20, 'images/applewatchultra.jpg'),
(52, 'Sạc Dự Phòng Anker 10000mAh', 5, 850000.00, 'Phụ kiện sạc nhanh, dung lượng lớn.', 150, 'images/sạcduphong.jpg'),
(53, 'iPad Pro M4 (13 inch)', 5, 42000000.00, 'Màn hình Ultra Retina XDR, chip M4 siêu mạnh.', 12, 'images/ipad_m4.jpg');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `user_id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `phone_number` varchar(20) DEFAULT NULL,
  `address` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `role` enum('user','admin') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`user_id`, `username`, `password_hash`, `email`, `full_name`, `phone_number`, `address`, `created_at`, `role`) VALUES
(1, 'admin_lam', '$2y$10$Q7eY/D.p9mF6z2a4V0iFzO.z2r9t4o0FzQ7eY/D.p9mF6z2', 'admin@lamstore.vn', 'Nguyễn Văn A', '0901234567', NULL, '2025-11-26 07:46:12', 'admin'),
(2, 'user_test', '$2y$10$Q7eY/D.p9mF6z2a4V0iFzO.z2r9t4o0FzQ7eY/D.p9mF6z2', 'user.test@gmail.com', 'Trần Thị B', '0918765432', NULL, '2025-11-26 07:46:12', 'user'),
(3, 'nghia', '$2y$10$ZyiUYOxKNCA4THFMq27njeB4W9AqekVdsfJROoDBm64aHTSpPo4t2', 'tranthenghia9a@gmail.com', 'Trần Thế Nghĩa', NULL, NULL, '2025-11-26 09:51:38', 'admin'),
(4, 'lâm', '$2y$10$Q1ix7LZb8o35xtFyV0IAGeWH3cKgTuODmm3bXUvdSrBo3zl8f4FZe', 'ahihi@gmail.com', 'Huỳnh Lâm', NULL, NULL, '2025-11-26 11:16:47', 'admin');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cart_id`),
  ADD UNIQUE KEY `user_product_unique` (`user_id`,`product_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Chỉ mục cho bảng `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`),
  ADD UNIQUE KEY `category_name` (`category_name`);

--
-- Chỉ mục cho bảng `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Chỉ mục cho bảng `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`order_detail_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Chỉ mục cho bảng `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `cart`
--
ALTER TABLE `cart`
  MODIFY `cart_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `order_details`
--
ALTER TABLE `order_details`
  MODIFY `order_detail_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);

--
-- Các ràng buộc cho bảng `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Các ràng buộc cho bảng `order_details`
--
ALTER TABLE `order_details`
  ADD CONSTRAINT `order_details_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`),
  ADD CONSTRAINT `order_details_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);

--
-- Các ràng buộc cho bảng `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
