-- ============================================
-- Lifestyle Store — Complete Database Schema
-- Compatible with XAMPP / PHP 8+ / MariaDB
-- ============================================
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";
SET NAMES utf8mb4;

-- Database
CREATE DATABASE IF NOT EXISTS `store` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `store`;

-- -----------------------------------------------
-- Table: items
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS `items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `price` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `items` (`id`, `name`, `price`) VALUES
(1,  'Canon EOS',        36000),
(2,  'Nikon DSLR',       40000),
(3,  'Sony DSLR',        45000),
(4,  'Olympus DSLR',     50000),
(5,  'Titan Model #301', 13000),
(6,  'Titan Model #201',  3000),
(7,  'HMT Milan',         8000),
(8,  'Faber Luba #111',  18000),
(9,  'H&W Classic',        800),
(10, 'Luis Phil',         1000),
(11, 'John Zok',          1500),
(12, 'Jhalsani',          1300);

-- -----------------------------------------------
-- Table: users
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `contact` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Demo users (password = 'password123' for all, MD5)
INSERT INTO `users` (`id`,`name`,`email`,`password`,`contact`,`city`,`address`) VALUES
(1,'Vishwa',      'vish@gmail.com',           '708175b3fdb269c4ebe8e7751bb3fccd','9283746352','Bengaluru','JP Nagar 2nd Phase'),
(2,'Vishal',      'vishal@gmail.com',          '72eea11febe23ae3dcab2bf59794c54c','9120394750','Chennai',  'T Nagar'),
(3,'Ram',         'ram@gmail.com',             '1b7b4c38f626766bbdcfc895e2c514f6','9718273679','Delhi',    'PMO'),
(4,'Raj',         'raj@gmail.com',             '1537c1dea8479ff52bc68336e323385f','9281736475','Bengaluru','Basavangudi'),
(5,'Ravi',        'ravi@gmail.com',            'f4690de2554616f5b853d35f5a7970d4','9182712098','Chennai',  'abc'),
(6,'Vishwadutt',  'vishwadutt99@gmail.com',    '8231ac09972b51e692a5f515f8349a29','9741301718','Bengaluru','Jayanagar 3rd Block');

-- -----------------------------------------------
-- Table: user_item  (cart + legacy orders)
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS `user_item` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `status` enum('1','2') NOT NULL DEFAULT '1' COMMENT '1=In Cart, 2=Confirmed',
  `date_time` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `user_item` (`id`,`user_id`,`item_id`,`status`,`date_time`) VALUES
(1,1,2,'2','2020-06-07 21:08:35'),
(2,1,10,'2','2020-06-07 21:08:38'),
(3,3,7,'2','2020-06-07 21:09:06'),
(4,3,12,'2','2020-06-07 21:09:10'),
(5,5,5,'2','2020-06-07 21:22:01'),
(6,5,1,'2','2020-06-07 21:22:03');

-- -----------------------------------------------
-- Table: orders  (new payment system)
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `invoice_number` varchar(30) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL DEFAULT 0.00,
  `payment_method` varchar(50) NOT NULL DEFAULT 'Cash on Delivery',
  `transaction_id` varchar(64) NOT NULL,
  `payment_status` enum('Paid','Pending','Failed') NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `invoice_number` (`invoice_number`),
  UNIQUE KEY `transaction_id` (`transaction_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------
-- Table: order_items  (line items per order)
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

COMMIT;
